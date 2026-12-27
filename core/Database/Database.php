<?php

declare(strict_types=1);

namespace TistaPHP\Database;

use PDO;
use PDOException;

/**
 * Lazy PDO connection manager.
 *
 * @file
 * @package TistaPHP\Database
 * @since 0.1.0
 * @directive internal-only
 * @directive no-raw-sql-values
 */
final class Database
{
    private ?PDO $pdo = null;

    /** @param array<string, mixed> $config */
    public function __construct(private readonly array $config)
    {
    }

    public function connection(?string $name = null): PDO
    {
        if ($this->pdo !== null) {
            return $this->pdo;
        }

        $connections = $this->config['connections'] ?? [];
        $name ??= (string) ($this->config['default'] ?? 'mysql');
        $connection = $connections[$name] ?? null;
        if (!is_array($connection)) {
            throw new DatabaseException('Unknown database connection.');
        }

        try {
            $driver = (string) ($connection['driver'] ?? $name);
            if ($driver === 'sqlite') {
                $dsn = 'sqlite:' . (string) ($connection['database'] ?? ':memory:');
                $this->pdo = new PDO($dsn, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } elseif ($driver === 'mysql') {
                $dsn = sprintf(
                    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                    $connection['host'] ?? '127.0.0.1',
                    (int) ($connection['port'] ?? 3306),
                    $connection['database'] ?? '',
                    $connection['charset'] ?? 'utf8mb4'
                );
                $this->pdo = new PDO(
                    $dsn,
                    (string) ($connection['username'] ?? ''),
                    (string) ($connection['password'] ?? ''),
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } else {
                throw new DatabaseException('Unsupported database driver.');
            }
        } catch (PDOException $exception) {
            throw new DatabaseException(
                'Database connection failed.',
                (int) $exception->getCode(),
                $exception
            );
        }

        return $this->pdo;
    }

    public function driver(): string
    {
        $name = (string) ($this->config['default'] ?? 'mysql');
        $connection = $this->config['connections'][$name] ?? [];
        return is_array($connection)
            ? (string) ($connection['driver'] ?? $name)
            : $name;
    }

    public function setConnection(PDO $pdo): void
    {
        $this->pdo = $pdo;
    }
}
