<?php

declare(strict_types=1);

namespace TistaPHP\Database;

use InvalidArgumentException;
use PDO;
use RuntimeException;

/**
 * Executes portable table definitions using the active PDO driver.
 *
 * @file
 * @package TistaPHP\Database
 * @since 0.1.0
 * @directive public-api
 */
final class Schema
{
    private readonly string $driver;

    public function __construct(private readonly PDO $pdo)
    {
        $this->driver = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        if (!in_array($this->driver, ['mysql', 'sqlite'], true)) {
            throw new RuntimeException('Schema operations support only MySQL and SQLite.');
        }
    }

    /** @param callable(Blueprint):void $definition */
    public function create(string $table, callable $definition): void
    {
        $quotedTable = $this->quote($table);
        $blueprint = new Blueprint();
        $definition($blueprint);
        $columns = $blueprint->columns();
        if ($columns === []) {
            throw new InvalidArgumentException('A table must define at least one column.');
        }

        $definitions = [];
        foreach ($columns as $column) {
            if (is_array($column)) {
                $definitions[] = $this->quote($column['name']) . (
                    $this->driver === 'mysql'
                        ? ' BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY'
                        : ' INTEGER PRIMARY KEY AUTOINCREMENT'
                );
                continue;
            }
            $definitions[] = $this->compileColumn($column->definition());
        }
        $sql = 'CREATE TABLE ' . $quotedTable . ' (' . implode(', ', $definitions) . ')';
        if ($this->driver === 'mysql') {
            $sql .= ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
        }
        $this->pdo->exec($sql);
    }

    public function drop(string $table): void
    {
        $this->pdo->exec('DROP TABLE ' . $this->quote($table));
    }

    public function dropIfExists(string $table): void
    {
        $this->pdo->exec('DROP TABLE IF EXISTS ' . $this->quote($table));
    }

    /** @param array{name:string,type:string,length:?int,nullable:bool,unique:bool,hasDefault:bool,default:mixed} $column */
    private function compileColumn(array $column): string
    {
        if ($column['hasDefault'] && $column['default'] === null && !$column['nullable']) {
            throw new InvalidArgumentException('A NULL column default requires a nullable column.');
        }
        $type = match ($column['type']) {
            'string' => 'VARCHAR(' . $column['length'] . ')',
            'text' => 'TEXT',
            'integer' => $this->driver === 'mysql' ? 'INT' : 'INTEGER',
            'bigInteger' => 'BIGINT',
            'boolean' => $this->driver === 'mysql' ? 'TINYINT(1)' : 'INTEGER',
            'timestamp' => $this->driver === 'mysql' ? 'TIMESTAMP' : 'DATETIME',
            default => throw new InvalidArgumentException('Unsupported schema column type.'),
        };
        $sql = $this->quote($column['name']) . ' ' . $type;
        $sql .= $column['nullable'] ? ' NULL' : ' NOT NULL';
        if ($column['hasDefault']) {
            $sql .= ' DEFAULT ' . $this->defaultSql($column['default']);
        }
        if ($column['unique']) {
            $sql .= ' UNIQUE';
        }
        return $sql;
    }

    private function defaultSql(mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        if (is_int($value)) {
            return (string) $value;
        }
        if (is_float($value)) {
            return sprintf('%.17g', $value);
        }
        $quoted = $this->pdo->quote($value);
        if (!is_string($quoted)) {
            throw new RuntimeException('Unable to quote schema default value.');
        }
        return $quoted;
    }

    private function quote(string $identifier): string
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $identifier)) {
            throw new InvalidArgumentException('Invalid table or column name.');
        }
        $quote = $this->driver === 'mysql' ? '`' : '"';
        return $quote . $identifier . $quote;
    }
}
