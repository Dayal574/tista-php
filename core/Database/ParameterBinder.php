<?php

declare(strict_types=1);

namespace TistaPHP\Database;

use InvalidArgumentException;
use PDO;
use PDOStatement;

/**
 * Binds PHP values with their corresponding PDO scalar types.
 *
 * @file
 * @package TistaPHP\Database
 * @since 0.1.0
 * @directive internal-only
 * @directive no-raw-sql-values
 */
final class ParameterBinder
{
    /** @param array<int|string,mixed> $bindings */
    public static function execute(PDOStatement $statement, array $bindings): bool
    {
        foreach ($bindings as $key => $value) {
            $parameter = is_int($key) ? $key + 1 : (str_starts_with($key, ':') ? $key : ':' . $key);
            if ($value === null) {
                $type = PDO::PARAM_NULL;
            } elseif (is_bool($value)) {
                $type = PDO::PARAM_BOOL;
            } elseif (is_int($value)) {
                $type = PDO::PARAM_INT;
            } elseif (is_resource($value)) {
                $type = PDO::PARAM_LOB;
            } elseif (is_scalar($value) || $value instanceof \Stringable) {
                $type = PDO::PARAM_STR;
                $value = (string) $value;
            } else {
                throw new InvalidArgumentException('Prepared statement bindings must be scalar, Stringable, null, or a stream resource.');
            }
            $statement->bindValue($parameter, $value, $type);
        }
        return $statement->execute();
    }
}
