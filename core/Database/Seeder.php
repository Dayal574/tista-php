<?php

declare(strict_types=1);

namespace TistaPHP\Database;

use PDO;
use RuntimeException;

/**
 * Common safe helpers for application seeders.
 *
 * @file
 * @package TistaPHP\Database
 * @since 0.1.0
 * @directive public-api
 * @directive security-sensitive
 */
abstract class Seeder
{
    public function __construct(protected readonly PDO $pdo)
    {
    }

    abstract public function run(): void;

    /** @param class-string<Seeder> $seederClass */
    protected function call(string $seederClass): void
    {
        if (!class_exists($seederClass) || !is_subclass_of($seederClass, self::class)) {
            throw new RuntimeException('Seeder class must extend TistaPHP\Database\Seeder.');
        }

        $seeder = new $seederClass($this->pdo);
        $seeder->run();
    }

    /** @param array<string,mixed> $user */
    protected function createUser(array $user): void
    {
        $name = $user['name'] ?? null;
        $username = $user['username'] ?? null;
        $email = $user['email'] ?? null;
        $password = $user['password'] ?? null;
        $role = $user['role'] ?? 'user';

        if (!is_string($name) || trim($name) === '' || strlen(trim($name)) > 255 ||
            !is_string($username) || !preg_match('/^[A-Za-z0-9_.-]{3,64}$/D', $username) ||
            !is_string($email) || strlen($email) > 191 || filter_var($email, FILTER_VALIDATE_EMAIL) === false ||
            !is_string($password) || strlen($password) < 12 ||
            !is_string($role) || !preg_match('/^[A-Za-z][A-Za-z0-9_-]{0,49}$/D', $role)) {
            throw new RuntimeException(
                'A user seed requires a valid name, username, email, password (at least 12 characters), and role.'
            );
        }

        $check = $this->pdo->prepare('SELECT 1 FROM users WHERE username = ? OR email = ? LIMIT 1');
        $check->execute([$username, $email]);
        if ($check->fetchColumn() !== false) {
            throw new RuntimeException('A user with this username or email already exists; no user was added.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        if (!is_string($hash)) {
            throw new RuntimeException('Unable to hash the seed user password.');
        }
        $insert = $this->pdo->prepare(
            'INSERT INTO users (name, username, email, password, role, status) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $insert->execute([trim($name), $username, $email, $hash, $role, 1]);
    }
}
