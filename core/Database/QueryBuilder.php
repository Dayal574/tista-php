<?php

declare(strict_types=1);

namespace TistaPHP\Database;

use InvalidArgumentException;
use PDO;

/**
 * Fluent SQL builder. Raw expressions are trusted application code only.
 *
 * @file
 * @package TistaPHP\Database
 * @since 0.1.0
 * @directive internal-only
 * @directive no-raw-sql-values
 * @directive validate-identifiers
 */
final class QueryBuilder
{
    /** @var list<array{boolean:string, sql:string}> */
    private array $wheres = [];
    /** @var list<mixed> */
    private array $whereBindings = [];
    /** @var list<string> */
    private array $selects = ['*'];
    /** @var list<mixed> */
    private array $selectBindings = [];
    /** @var list<string> */
    private array $joins = [];
    /** @var list<mixed> */
    private array $joinBindings = [];
    /** @var list<string> */
    private array $groups = [];
    /** @var list<array{boolean:string,sql:string}> */
    private array $havings = [];
    /** @var list<mixed> */
    private array $havingBindings = [];
    /** @var list<string> */
    private array $orders = [];
    private bool $isDistinct = false;
    private ?int $rowLimit = null;
    private ?int $rowOffset = null;

    public function __construct(
        private readonly Database $database,
        private readonly string $table
    ) {
        $this->tableSql($table);
    }

    private function quote(string $identifier): string
    {
        if ($identifier === '*') {
            return '*';
        }
        $parts = explode('.', $identifier);
        foreach ($parts as $part) {
            if ($part !== '*' && !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $part)) {
                throw new InvalidArgumentException('Invalid SQL identifier.');
            }
        }
        $quote = $this->database->driver() === 'mysql'
            ? '`'
            : '"';
        return implode('.', array_map(
            static fn (string $part): string => $part === '*' ? '*' : $quote . $part . $quote,
            $parts
        ));
    }

    private function tableSql(string $table): string
    {
        if (!preg_match(
            '/^([A-Za-z_][A-Za-z0-9_.]*)(?:\s+(?:as\s+)?([A-Za-z_][A-Za-z0-9_]*))?$/iD',
            trim($table),
            $matches
        )) {
            throw new InvalidArgumentException('Invalid SQL table name or alias.');
        }
        return $this->quote($matches[1]) .
            (isset($matches[2]) && $matches[2] !== '' ? ' AS ' . $this->quote($matches[2]) : '');
    }

    private function writeTableSql(): string
    {
        if (preg_match(
            '/^[A-Za-z_][A-Za-z0-9_.]*\s+(?:as\s+)?[A-Za-z_][A-Za-z0-9_]*$/iD',
            trim($this->table)
        )) {
            throw new InvalidArgumentException('Table aliases cannot be used for write operations.');
        }
        return $this->tableSql($this->table);
    }

    private function columnSql(string $column): string
    {
        if (preg_match(
            '/^([A-Za-z_][A-Za-z0-9_.]*|\*)(?:\s+(?:as\s+)([A-Za-z_][A-Za-z0-9_]*))?$/iD',
            trim($column),
            $matches
        )) {
            return $this->quote($matches[1]) .
                (isset($matches[2]) && $matches[2] !== '' ? ' AS ' . $this->quote($matches[2]) : '');
        }
        throw new InvalidArgumentException('Invalid selected column or alias.');
    }

    /** @param string|QueryExpression ...$columns */
    public function select(string|QueryExpression ...$columns): self
    {
        if ($columns === []) {
            throw new InvalidArgumentException('Select requires at least one column.');
        }
        foreach ($columns as $column) {
            if (is_string($column)) {
                $this->columnSql($column);
            }
        }
        $this->selects = [];
        $this->selectBindings = [];
        return $this->addSelect(...$columns);
    }

    /** @param string|QueryExpression ...$columns */
    public function addSelect(string|QueryExpression ...$columns): self
    {
        foreach ($columns as $column) {
            if ($column instanceof QueryExpression) {
                $this->selects[] = $column->sql();
                array_push($this->selectBindings, ...$column->bindings());
            } else {
                $this->selects[] = $this->columnSql($column);
            }
        }
        return $this;
    }

    public function distinct(): self
    {
        $this->isDistinct = true;
        return $this;
    }

    public function where(
        string|callable $column,
        mixed $operator = null,
        mixed $value = null
    ): self {
        return $this->addCondition($column, $operator, $value, 'AND', func_num_args());
    }

    public function orWhere(
        string|callable $column,
        mixed $operator = null,
        mixed $value = null
    ): self {
        return $this->addCondition($column, $operator, $value, 'OR', func_num_args());
    }

    private function addCondition(
        string|callable $column,
        mixed $operator,
        mixed $value,
        string $boolean,
        int $argumentCount
    ): self {
        if (is_callable($column)) {
            $nested = new self($this->database, $this->table);
            $column($nested);
            [$sql, $bindings] = $nested->compileWhere();
            if ($sql !== '') {
                $this->wheres[] = ['boolean' => $boolean, 'sql' => '(' . $sql . ')'];
                array_push($this->whereBindings, ...$bindings);
            }
            return $this;
        }
        if ($argumentCount === 2) {
            $value = $operator;
            $operator = '=';
        }
        $operator = strtoupper((string) $operator);
        if (!in_array($operator, ['=', '!=', '<>', '<', '<=', '>', '>=', 'LIKE', 'NOT LIKE'], true)) {
            throw new InvalidArgumentException('Unsupported comparison operator.');
        }
        $columnSql = $this->quote($column);
        if ($value === null) {
            if (!in_array($operator, ['=', '!=', '<>', 'IS', 'IS NOT'], true)) {
                throw new InvalidArgumentException('NULL only supports equality comparisons.');
            }
            $sql = $columnSql . (in_array($operator, ['!=', '<>', 'IS NOT'], true) ? ' IS NOT NULL' : ' IS NULL');
        } else {
            $sql = $columnSql . ' ' . $operator . ' ?';
            $this->whereBindings[] = $value;
        }
        $this->wheres[] = ['boolean' => $boolean, 'sql' => $sql];
        return $this;
    }

    public function whereIn(string $column, array $values): self
    {
        return $this->whereList($column, $values, false, 'AND');
    }

    public function whereNotIn(string $column, array $values): self
    {
        return $this->whereList($column, $values, true, 'AND');
    }

    private function whereList(string $column, array $values, bool $not, string $boolean): self
    {
        $columnSql = $this->quote($column);
        if ($values === []) {
            $this->wheres[] = ['boolean' => $boolean, 'sql' => $not ? '1 = 1' : '1 = 0'];
            return $this;
        }
        $this->wheres[] = [
            'boolean' => $boolean,
            'sql' => $columnSql . ($not ? ' NOT IN (' : ' IN (') .
                implode(', ', array_fill(0, count($values), '?')) . ')',
        ];
        array_push($this->whereBindings, ...array_values($values));
        return $this;
    }

    public function whereNull(string $column): self
    {
        $this->wheres[] = ['boolean' => 'AND', 'sql' => $this->quote($column) . ' IS NULL'];
        return $this;
    }

    public function whereNotNull(string $column): self
    {
        $this->wheres[] = ['boolean' => 'AND', 'sql' => $this->quote($column) . ' IS NOT NULL'];
        return $this;
    }

    public function whereBetween(string $column, mixed $min, mixed $max): self
    {
        return $this->between($column, $min, $max, false);
    }

    public function whereNotBetween(string $column, mixed $min, mixed $max): self
    {
        return $this->between($column, $min, $max, true);
    }

    private function between(string $column, mixed $min, mixed $max, bool $not): self
    {
        $this->wheres[] = [
            'boolean' => 'AND',
            'sql' => $this->quote($column) . ($not ? ' NOT BETWEEN ? AND ?' : ' BETWEEN ? AND ?'),
        ];
        $this->whereBindings[] = $min;
        $this->whereBindings[] = $max;
        return $this;
    }

    public function whereDate(string $column, string $operator, mixed $value): self
    {
        $operator = strtoupper($operator);
        if (!in_array($operator, ['=', '!=', '<>', '<', '<=', '>', '>='], true)) {
            throw new InvalidArgumentException('Unsupported date comparison operator.');
        }
        $this->wheres[] = [
            'boolean' => 'AND',
            'sql' => 'DATE(' . $this->quote($column) . ') ' . $operator . ' ?',
        ];
        $this->whereBindings[] = $value;
        return $this;
    }

    public function join(string $table, string $first, string $operator, string $second): self
    {
        return $this->addJoin('INNER', $table, $first, $operator, $second);
    }

    public function leftJoin(string $table, string $first, string $operator, string $second): self
    {
        return $this->addJoin('LEFT', $table, $first, $operator, $second);
    }

    public function rightJoin(string $table, string $first, string $operator, string $second): self
    {
        return $this->addJoin('RIGHT', $table, $first, $operator, $second);
    }

    public function crossJoin(string $table): self
    {
        $this->joins[] = ' CROSS JOIN ' . $this->tableSql($table);
        return $this;
    }

    private function addJoin(string $type, string $table, string $first, string $operator, string $second): self
    {
        $operator = strtoupper($operator);
        if (!in_array($operator, ['=', '!=', '<>', '<', '<=', '>', '>='], true)) {
            throw new InvalidArgumentException('Unsupported join operator.');
        }
        $this->joins[] = ' ' . $type . ' JOIN ' . $this->tableSql($table) .
            ' ON ' . $this->quote($first) . ' ' . $operator . ' ' . $this->quote($second);
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $direction = strtoupper($direction);
        if (!in_array($direction, ['ASC', 'DESC'], true)) {
            throw new InvalidArgumentException('Invalid sort direction.');
        }
        $this->orders[] = $this->quote($column) . ' ' . $direction;
        return $this;
    }

    public function latest(string $column = 'created_at'): self
    {
        return $this->orderBy($column, 'DESC');
    }

    public function oldest(string $column = 'created_at'): self
    {
        return $this->orderBy($column, 'ASC');
    }

    public function groupBy(string ...$columns): self
    {
        foreach ($columns as $column) {
            $this->groups[] = $this->quote($column);
        }
        return $this;
    }

    public function having(string $column, string $operator, mixed $value): self
    {
        return $this->addHaving($column, $operator, $value, 'AND');
    }

    public function orHaving(string $column, string $operator, mixed $value): self
    {
        return $this->addHaving($column, $operator, $value, 'OR');
    }

    private function addHaving(string $column, string $operator, mixed $value, string $boolean): self
    {
        $operator = strtoupper($operator);
        if (!in_array($operator, ['=', '!=', '<>', '<', '<=', '>', '>=', 'LIKE'], true)) {
            throw new InvalidArgumentException('Unsupported having operator.');
        }
        $this->havings[] = ['boolean' => $boolean, 'sql' => $this->quote($column) . ' ' . $operator . ' ?'];
        $this->havingBindings[] = $value;
        return $this;
    }

    public function limit(int $limit): self
    {
        if ($limit < 0) {
            throw new InvalidArgumentException('Limit cannot be negative.');
        }
        $this->rowLimit = $limit;
        return $this;
    }

    public function offset(int $offset): self
    {
        if ($offset < 0) {
            throw new InvalidArgumentException('Offset cannot be negative.');
        }
        $this->rowOffset = $offset;
        return $this;
    }

    public function take(int $limit): self
    {
        return $this->limit($limit);
    }

    public function skip(int $offset): self
    {
        return $this->offset($offset);
    }

    /** @return array{string,list<mixed>} */
    private function compileWhere(): array
    {
        $parts = [];
        foreach ($this->wheres as $index => $where) {
            $parts[] = ($index === 0 ? '' : ' ' . $where['boolean'] . ' ') . $where['sql'];
        }
        return [implode('', $parts), $this->whereBindings];
    }

    /** @return array{string,list<mixed>} */
    private function compileSelect(?array $selects = null, ?int $limit = null): array
    {
        $selects ??= $this->selects;
        $sql = 'SELECT ' . ($this->isDistinct ? 'DISTINCT ' : '') . implode(', ', $selects) .
            ' FROM ' . $this->tableSql($this->table) . implode('', $this->joins);
        [$whereSql] = $this->compileWhere();
        if ($whereSql !== '') {
            $sql .= ' WHERE ' . $whereSql;
        }
        if ($this->groups !== []) {
            $sql .= ' GROUP BY ' . implode(', ', $this->groups);
        }
        if ($this->havings !== []) {
            $havingParts = [];
            foreach ($this->havings as $index => $having) {
                $havingParts[] = ($index === 0 ? '' : ' ' . $having['boolean'] . ' ') . $having['sql'];
            }
            $sql .= ' HAVING ' . implode('', $havingParts);
        }
        if ($this->orders !== []) {
            $sql .= ' ORDER BY ' . implode(', ', $this->orders);
        }
        $effectiveLimit = $limit === null
            ? $this->rowLimit
            : ($this->rowLimit === null ? $limit : min($limit, $this->rowLimit));
        if ($effectiveLimit !== null) {
            $sql .= ' LIMIT ' . $effectiveLimit;
        }
        if ($this->rowOffset !== null) {
            if ($effectiveLimit === null && $this->database->driver() === 'mysql') {
                $sql .= ' LIMIT 18446744073709551615';
            }
            $sql .= ' OFFSET ' . $this->rowOffset;
        }
        return [
            $sql,
            array_merge(
                $this->selectBindings,
                $this->joinBindings,
                $this->whereBindings,
                $this->havingBindings
            ),
        ];
    }

    private function executeSelect(?array $selects = null, ?int $limit = null): \PDOStatement
    {
        [$sql, $bindings] = $this->compileSelect($selects, $limit);
        $statement = $this->database->connection()->prepare($sql);
        ParameterBinder::execute($statement, $bindings);
        return $statement;
    }

    /** @return list<array<string, mixed>> */
    public function get(): array
    {
        return $this->executeSelect()->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<string, mixed>|null */
    public function first(): ?array
    {
        $row = $this->executeSelect(limit: 1)->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    /** @return array<string, mixed>|null */
    public function find(int|string $id): ?array
    {
        $clone = clone $this;
        return $clone->where('id', $id)->first();
    }

    public function value(string $column): mixed
    {
        $statement = $this->executeSelect([$this->columnSql($column)], 1);
        $row = $statement->fetch(PDO::FETCH_NUM);
        return $row === false ? null : $row[0];
    }

    /** @return list<mixed>|array<string,mixed> */
    public function pluck(string $column, ?string $key = null): array
    {
        $columns = [$this->columnSql($column)];
        if ($key !== null) {
            $columns[] = $this->columnSql($key);
        }
        $rows = $this->executeSelect($columns)->fetchAll(PDO::FETCH_NUM);
        $values = [];
        foreach ($rows as $row) {
            if ($key === null) {
                $values[] = $row[0];
            } else {
                $values[$row[1]] = $row[0];
            }
        }
        return $values;
    }

    private function aggregate(string $function, string $column): mixed
    {
        if (!in_array($function, ['COUNT', 'MIN', 'MAX', 'SUM', 'AVG'], true)) {
            throw new InvalidArgumentException('Unsupported aggregate.');
        }
        $expression = $function . '(' . ($column === '*' ? '*' : $this->quote($column)) . ')';
        $row = $this->executeSelect([$expression . ' AS ' . $this->quote('aggregate')], 1)
            ->fetch(PDO::FETCH_ASSOC);
        $value = $row['aggregate'] ?? null;
        if ($value === null) {
            return $function === 'COUNT' ? 0 : null;
        }
        if (in_array($function, ['MIN', 'MAX'], true)) {
            return $value;
        }
        if (!is_numeric($value)) {
            throw new \UnexpectedValueException('Database returned a non-numeric aggregate.');
        }
        $numeric = (string) $value;
        if (strpbrk($numeric, '.eE') !== false) {
            return (float) $numeric;
        }
        $integer = filter_var($numeric, FILTER_VALIDATE_INT);
        return $integer === false ? (float) $numeric : $integer;
    }

    public function count(string $column = '*'): int
    {
        return (int) $this->aggregate('COUNT', $column);
    }

    public function min(string $column): mixed
    {
        return $this->aggregate('MIN', $column);
    }

    public function max(string $column): mixed
    {
        return $this->aggregate('MAX', $column);
    }

    public function sum(string $column): int|float|null
    {
        return $this->aggregate('SUM', $column);
    }

    public function avg(string $column): int|float|null
    {
        return $this->aggregate('AVG', $column);
    }

    public function exists(): bool
    {
        return $this->executeSelect(['1'], 1)->fetchColumn() !== false;
    }

    public function doesntExist(): bool
    {
        return !$this->exists();
    }

    /** @param array<string,mixed> $data */
    public function insert(array $data): int|string
    {
        if ($data === []) {
            throw new InvalidArgumentException('Insert data cannot be empty.');
        }
        $columns = array_keys($data);
        $sql = 'INSERT INTO ' . $this->writeTableSql() .
            ' (' . implode(', ', array_map(fn ($column): string => $this->quote((string) $column), $columns)) .
            ') VALUES (' . implode(', ', array_fill(0, count($columns), '?')) . ')';
        $pdo = $this->database->connection();
        $statement = $pdo->prepare($sql);
        ParameterBinder::execute($statement, array_values($data));
        $id = $pdo->lastInsertId();
        if ($id === '') {
            return 0;
        }
        if (ctype_digit($id)) {
            $integer = filter_var($id, FILTER_VALIDATE_INT);
            return $integer === false ? $id : $integer;
        }
        return $id;
    }

    /** @param array<string,mixed> $data */
    public function insertGetId(array $data): int|string
    {
        return $this->insert($data);
    }

    /** @param array<string,mixed> $data */
    public function update(array $data, bool $allowAllRows = false): int
    {
        if ($data === []) {
            throw new InvalidArgumentException('Update data cannot be empty.');
        }
        if ($this->wheres === [] && !$allowAllRows) {
            throw new InvalidArgumentException('Update requires where conditions or allowAllRows=true.');
        }
        $set = [];
        $bindings = [];
        foreach ($data as $column => $value) {
            $set[] = $this->quote((string) $column) . ' = ?';
            $bindings[] = $value;
        }
        [$whereSql, $whereBindings] = $this->compileWhere();
        $sql = 'UPDATE ' . $this->writeTableSql() . ' SET ' . implode(', ', $set);
        if ($whereSql !== '') {
            $sql .= ' WHERE ' . $whereSql;
        }
        $statement = $this->database->connection()->prepare($sql);
        ParameterBinder::execute($statement, array_merge($bindings, $whereBindings));
        return $statement->rowCount();
    }

    public function delete(bool $allowAllRows = false): int
    {
        if ($this->wheres === [] && !$allowAllRows) {
            throw new InvalidArgumentException('Delete requires where conditions or allowAllRows=true.');
        }
        [$whereSql, $bindings] = $this->compileWhere();
        $sql = 'DELETE FROM ' . $this->writeTableSql();
        if ($whereSql !== '') {
            $sql .= ' WHERE ' . $whereSql;
        }
        $statement = $this->database->connection()->prepare($sql);
        ParameterBinder::execute($statement, $bindings);
        return $statement->rowCount();
    }

    public function increment(string $column, int|float $amount = 1): int
    {
        return $this->updateExpression($column, '+', $amount);
    }

    public function decrement(string $column, int|float $amount = 1): int
    {
        return $this->updateExpression($column, '-', $amount);
    }

    private function updateExpression(string $column, string $operator, int|float $amount): int
    {
        if ($this->wheres === []) {
            throw new InvalidArgumentException('Increment/decrement requires where conditions.');
        }
        [$whereSql, $bindings] = $this->compileWhere();
        $quoted = $this->quote($column);
        $statement = $this->database->connection()->prepare(
            'UPDATE ' . $this->writeTableSql() . ' SET ' .
            $quoted . ' = ' . $quoted . ' ' . $operator . ' ? WHERE ' . $whereSql
        );
        ParameterBinder::execute($statement, array_merge([$amount], $bindings));
        return $statement->rowCount();
    }
}
