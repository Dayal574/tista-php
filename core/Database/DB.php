<?php

declare(strict_types=1);

namespace TistaPHP\Database;

use PDO;

/**
 * Global DB facade registration.
 *
 * @file
 * @package TistaPHP\Database
 * @since 0.1.0
 * @directive public-api
 * @directive no-raw-sql-values
 */
final class DB
{
    private static ?Database $database = null;

    public static function setDatabase(Database $database): void
    {
        self::$database = $database;
    }

    public static function table(string $table): QueryBuilder
    {
        if (self::$database === null) {
            throw new DatabaseException('Database facade is not initialized.');
        }
        return new QueryBuilder(self::$database, $table);
    }

    public static function connection(?string $name = null): PDO
    {
        if (self::$database === null) {
            throw new DatabaseException('Database facade is not initialized.');
        }
        return self::$database->connection($name);
    }

    public static function beginTransaction(): bool
    {
        return self::connection()->beginTransaction();
    }

    public static function commit(): bool
    {
        return self::connection()->commit();
    }

    public static function rollBack(): bool
    {
        return self::connection()->rollBack();
    }

    public static function transaction(callable $callback): mixed
    {
        $pdo = self::connection();
        $pdo->beginTransaction();
        try {
            $result = $callback($pdo);
            $pdo->commit();
            return $result;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function raw(string $sql, array $bindings = []): QueryExpression
    {
        return new QueryExpression($sql, $bindings);
    }
}
