<?php

declare(strict_types=1);

/**
 * Function-oriented PDO database helpers.
 *
 * @file
 * @package TistaPHP\Database
 * @since 0.1.0
 * @directive public-api
 * @directive no-raw-sql-values
 * @directive validate-identifiers
 */

use TistaPHP\Database\Database;
use TistaPHP\Database\DatabaseException;
use TistaPHP\Database\DB;
use TistaPHP\Database\ParameterBinder;
use TistaPHP\Database\QueryBuilder;

if (!function_exists('tistaDatabase')) {
    function tistaDatabase(): Database
    {
        if (!isset($GLOBALS['TISTA_DATABASE'])) {
            $config = $GLOBALS['TISTA_CONFIG']['database'] ?? [];
            $GLOBALS['TISTA_DATABASE'] = new Database($config);
        }
        if (!is_object($GLOBALS['TISTA_DATABASE'])) {
            throw new DatabaseException('Invalid database manager.');
        }
        return $GLOBALS['TISTA_DATABASE'];
    }
}

if (!function_exists('tistaIdentifier')) {
    function tistaIdentifier(string $identifier): string
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $identifier)) {
            throw new InvalidArgumentException('Invalid SQL identifier.');
        }
        return '`' . $identifier . '`';
    }
}

if (!function_exists('insert')) {
    function insert(string $table, array $data): int|string
    {
        if ($data === []) {
            throw new InvalidArgumentException('Insert data cannot be empty.');
        }
        $pdo = tistaDatabase()->connection();
        $columns = array_keys($data);
        $quoted = array_map('tistaIdentifier', array_map('strval', $columns));
        $sql = 'INSERT INTO ' . tistaIdentifier($table) . ' (' . implode(', ', $quoted) .
            ') VALUES (' . implode(', ', array_fill(0, count($data), '?')) . ')';
        $statement = $pdo->prepare($sql);
        ParameterBinder::execute($statement, array_values($data));
        $id = $pdo->lastInsertId();
        return $id === '' ? 0 : (ctype_digit($id) ? (int) $id : $id);
    }
}

if (!function_exists('update')) {
    function update(string $table, array $data, array $where): int
    {
        if ($data === []) {
            throw new InvalidArgumentException('Update data cannot be empty.');
        }
        if ($where === []) {
            throw new InvalidArgumentException('Update requires explicit where conditions.');
        }
        $pdo = tistaDatabase()->connection();
        $set = [];
        $params = [];
        foreach ($data as $column => $value) {
            $set[] = tistaIdentifier((string) $column) . ' = ?';
            $params[] = $value;
        }
        [$whereSql, $whereParams] = tistaWhere($where);
        $sql = 'UPDATE ' . tistaIdentifier($table) . ' SET ' . implode(', ', $set) .
            ' WHERE ' . $whereSql;
        $statement = $pdo->prepare($sql);
        ParameterBinder::execute($statement, array_merge($params, $whereParams));
        return $statement->rowCount();
    }
}

if (!function_exists('tistaWhere')) {
    function tistaWhere(array $where): array
    {
        $parts = [];
        $params = [];
        foreach ($where as $column => $value) {
            $parts[] = tistaIdentifier((string) $column) . ' = ?';
            $params[] = $value;
        }
        return [implode(' AND ', $parts), $params];
    }
}

if (!function_exists('delete')) {
    function delete(string $table, int|string|array $where): int
    {
        $pdo = tistaDatabase()->connection();
        if (is_array($where)) {
            if ($where === []) {
                throw new InvalidArgumentException('Delete requires explicit conditions.');
            }
            [$whereSql, $params] = tistaWhere($where);
        } else {
            $whereSql = tistaIdentifier('id') . ' = ?';
            $params = [$where];
        }
        $statement = $pdo->prepare('DELETE FROM ' . tistaIdentifier($table) . ' WHERE ' . $whereSql);
        ParameterBinder::execute($statement, $params);
        return $statement->rowCount();
    }
}

if (!function_exists('getRow')) {
    function getRow(string $table, array $where, array $options = []): ?array
    {
        $pdo = tistaDatabase()->connection();
        [$whereSql, $params] = tistaWhere($where);
        $order = '';
        if (isset($options['orderBy']) && is_string($options['orderBy'])) {
            if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*(?:\s+(?:ASC|DESC))?$/i', $options['orderBy'])) {
                throw new InvalidArgumentException('Invalid orderBy option.');
            }
            $order = ' ORDER BY ' . tistaIdentifier((string) strtok($options['orderBy'], " \t")) .
                (str_contains(strtoupper($options['orderBy']), 'DESC') ? ' DESC' : ' ASC');
        }
        $sql = 'SELECT * FROM ' . tistaIdentifier($table);
        if ($where !== []) {
            $sql .= ' WHERE ' . $whereSql;
        }
        $sql .= $order . ' LIMIT 1';
        $statement = $pdo->prepare($sql);
        ParameterBinder::execute($statement, $params);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }
}

if (!function_exists('getAll')) {
    function getAll(string $table, array $where = [], array $options = []): array
    {
        $pdo = tistaDatabase()->connection();
        $params = [];
        $sql = 'SELECT * FROM ' . tistaIdentifier($table);
        if ($where !== []) {
            [$whereSql, $params] = tistaWhere($where);
            $sql .= ' WHERE ' . $whereSql;
        }
        if (isset($options['orderBy']) && is_string($options['orderBy'])) {
            if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*(?:\s+(?:ASC|DESC))?$/i', $options['orderBy'])) {
                throw new InvalidArgumentException('Invalid orderBy option.');
            }
            $parts = preg_split('/\s+/', trim($options['orderBy'])) ?: [];
            $sql .= ' ORDER BY ' . tistaIdentifier($parts[0]) .
                ' ' . strtoupper($parts[1] ?? 'ASC');
        }
        if (isset($options['limit'])) {
            $limit = filter_var($options['limit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
            if ($limit === false) {
                throw new InvalidArgumentException('Invalid limit option.');
            }
            $sql .= ' LIMIT ' . $limit;
        }
        $statement = $pdo->prepare($sql);
        ParameterBinder::execute($statement, $params);
        return $statement->fetchAll();
    }
}

if (!function_exists('getValue')) {
    function getValue(string $table, string $column, array $where): mixed
    {
        $row = getRow($table, $where);
        return $row === null ? null : ($row[$column] ?? null);
    }
}

if (!function_exists('countRows')) {
    function countRows(string $table, array $where = []): int
    {
        $pdo = tistaDatabase()->connection();
        $params = [];
        $sql = 'SELECT COUNT(*) AS c FROM ' . tistaIdentifier($table);
        if ($where !== []) {
            [$whereSql, $params] = tistaWhere($where);
            $sql .= ' WHERE ' . $whereSql;
        }
        $statement = $pdo->prepare($sql);
        ParameterBinder::execute($statement, $params);
        return (int) $statement->fetchColumn();
    }
}

if (!function_exists('exists')) {
    function exists(string $table, array $where): bool
    {
        return getRow($table, $where) !== null;
    }
}

if (!function_exists('dbquery')) {
    function dbquery(string $sql, array $params = []): PDOStatement
    {
        $statement = tistaDatabase()->connection()->prepare($sql);
        ParameterBinder::execute($statement, $params);
        return $statement;
    }
}

if (!function_exists('dbtransaction')) {
    function dbtransaction(callable $callback): mixed
    {
        return \TistaPHP\Database\DB::transaction($callback);
    }
}
