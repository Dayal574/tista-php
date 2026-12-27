<?php

declare(strict_types=1);

namespace TistaPHP\Database;

use InvalidArgumentException;

/**
 * Collects table and column definitions for Schema.
 *
 * @file
 * @package TistaPHP\Database
 * @since 0.1.0
 * @directive public-api
 */
final class Blueprint
{
    /** @var list<ColumnDefinition|array{type:'id',name:string}> */
    private array $columns = [];
    /** @var array<string,true> */
    private array $columnNames = [];
    private bool $hasPrimaryId = false;

    public function id(string $name = 'id'): self
    {
        if ($this->hasPrimaryId) {
            throw new InvalidArgumentException('A table can define only one auto-increment primary ID.');
        }
        $this->assertColumnName($name);
        $this->addName($name);
        $this->columns[] = ['type' => 'id', 'name' => $name];
        $this->hasPrimaryId = true;
        return $this;
    }

    public function string(string $name, int $length = 255): ColumnDefinition
    {
        if ($length < 1 || $length > 65535) {
            throw new InvalidArgumentException('String column length must be between 1 and 65535.');
        }
        return $this->add($name, 'string', $length);
    }

    public function text(string $name): ColumnDefinition
    {
        return $this->add($name, 'text');
    }

    public function integer(string $name): ColumnDefinition
    {
        return $this->add($name, 'integer');
    }

    public function bigInteger(string $name): ColumnDefinition
    {
        return $this->add($name, 'bigInteger');
    }

    public function boolean(string $name): ColumnDefinition
    {
        return $this->add($name, 'boolean');
    }

    public function timestamp(string $name): ColumnDefinition
    {
        return $this->add($name, 'timestamp');
    }

    public function timestamps(): self
    {
        $this->timestamp('created_at')->nullable();
        $this->timestamp('updated_at')->nullable();
        return $this;
    }

    /** @return list<ColumnDefinition|array{type:'id',name:string}> */
    public function columns(): array
    {
        return $this->columns;
    }

    private function add(string $name, string $type, ?int $length = null): ColumnDefinition
    {
        $this->assertColumnName($name);
        $this->addName($name);
        $column = new ColumnDefinition($name, $type, $length);
        $this->columns[] = $column;
        return $column;
    }

    private function assertColumnName(string $name): void
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $name)) {
            throw new InvalidArgumentException('Invalid column name.');
        }
    }

    private function addName(string $name): void
    {
        if (isset($this->columnNames[$name])) {
            throw new InvalidArgumentException('Duplicate column name: ' . $name);
        }
        $this->columnNames[$name] = true;
    }
}
