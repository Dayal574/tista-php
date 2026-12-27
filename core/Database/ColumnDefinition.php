<?php

declare(strict_types=1);

namespace TistaPHP\Database;

use InvalidArgumentException;

/**
 * Fluent modifiers for one schema column.
 *
 * @file
 * @package TistaPHP\Database
 * @since 0.1.0
 * @directive public-api
 */
final class ColumnDefinition
{
    private bool $isNullable = false;
    private bool $isUnique = false;
    private bool $hasDefault = false;
    private mixed $defaultValue = null;

    public function __construct(
        private readonly string $name,
        private readonly string $type,
        private readonly ?int $length = null
    ) {
    }

    public function nullable(): self
    {
        $this->isNullable = true;
        return $this;
    }

    public function unique(): self
    {
        $this->isUnique = true;
        return $this;
    }

    public function default(string|int|float|bool|null $value): self
    {
        if (is_float($value) && !is_finite($value)) {
            throw new InvalidArgumentException('Column defaults must be finite numbers.');
        }
        $this->hasDefault = true;
        $this->defaultValue = $value;
        return $this;
    }

    /** @return array{name:string,type:string,length:?int,nullable:bool,unique:bool,hasDefault:bool,default:mixed} */
    public function definition(): array
    {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'length' => $this->length,
            'nullable' => $this->isNullable,
            'unique' => $this->isUnique,
            'hasDefault' => $this->hasDefault,
            'default' => $this->defaultValue,
        ];
    }
}
