<?php

declare(strict_types=1);

namespace TistaPHP\Database;

use InvalidArgumentException;

/**
 * Explicit trusted-SQL expression container.
 *
 * @file
 * @package TistaPHP\Database
 * @since 0.1.0
 * @directive internal-only
 * @directive no-raw-sql-values
 */
final class QueryExpression
{
    /**
     * @param array<int, mixed> $bindings
     */
    public function __construct(
        private readonly string $sql,
        private readonly array $bindings = []
    ) {
        if (trim($sql) === '') {
            throw new InvalidArgumentException('Raw SQL expressions cannot be empty.');
        }
        if (!array_is_list($bindings)) {
            throw new InvalidArgumentException('Raw SQL expression bindings must be a positional list.');
        }
    }

    public function sql(): string
    {
        return $this->sql;
    }

    /** @return array<int, mixed> */
    public function bindings(): array
    {
        return $this->bindings;
    }
}
