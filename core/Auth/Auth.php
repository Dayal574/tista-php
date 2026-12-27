<?php

declare(strict_types=1);

namespace TistaPHP\Auth;

use PDOException;
use TistaPHP\Database\Database;
use TistaPHP\Database\ParameterBinder;

/**
 * Session-backed authentication with configurable schema and file rate limiting.
 *
 * @file
 * @package TistaPHP\Auth
 * @since 0.1.0
 * @directive internal-only
 * @directive security-sensitive
 */
final class Auth
{
    /** @param array<string,mixed> $config */
    public function __construct(
        private readonly Database $database,
        private readonly array $config
    ) {
    }

    /** @return array<string,mixed>|null */
    public function user(): ?array
    {
        $id = $this->id();
        if ($id === null) {
            return null;
        }
        $columns = $this->columns(['id', 'name', 'username', 'password', 'role', 'status']);
        $statement = $this->query(
            'SELECT * FROM ' . $this->quote((string) ($this->config['table'] ?? 'users')) .
            ' WHERE ' . $this->quote($columns['id']) . ' = ? LIMIT 1',
            [$id]
        );
        $row = $statement->fetch();
        if (!is_array($row) || (int) ($row[$columns['status']] ?? 0) !== 1) {
            $this->logout();
            return null;
        }
        foreach (array_unique([
            $columns['password'],
            'password',
            'password_hash',
            'remember_token',
            'token',
            'secret',
        ]) as $sensitiveColumn) {
            unset($row[$sensitiveColumn]);
        }
        return $row;
    }

    public function id(): int|string|null
    {
        $value = $_SESSION['_tista_auth_id'] ?? null;
        return is_int($value) || is_string($value) ? $value : null;
    }

    public function role(): ?string
    {
        $user = $this->user();
        if ($user === null) {
            return null;
        }
        $roleColumn = $this->columns(['role'])['role'];
        $role = $user[$roleColumn] ?? null;
        return is_string($role) ? $role : null;
    }

    public function hasLogin(): bool
    {
        return $this->user() !== null;
    }

    public function attempt(string $username, string $password): bool
    {
        $columns = $this->columns(['id', 'username', 'password', 'role', 'status']);
        if (!$this->consumeRateLimit($username)) {
            return false;
        }

        $statement = $this->query(
            'SELECT * FROM ' . $this->quote((string) ($this->config['table'] ?? 'users')) .
            ' WHERE ' . $this->quote($columns['username']) . ' = ? LIMIT 1',
            [$username]
        );
        $row = $statement->fetch();
        if (!is_array($row) ||
            (int) ($row[$columns['status']] ?? 0) !== 1 ||
            !isset($row[$columns['password']]) ||
            !password_verify($password, (string) $row[$columns['password']])) {
            return false;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new AuthException('An active session is required for authentication.');
        }
        if (!session_regenerate_id(true)) {
            throw new AuthException('Unable to rotate the session after authentication.');
        }
        $_SESSION['_tista_auth_id'] = $row[$columns['id']];
        $_SESSION['_tista_auth_role'] = (string) ($row[$columns['role']] ?? '');
        $this->clearRateLimit($username);
        return true;
    }

    public function logout(): void
    {
        unset($_SESSION['_tista_auth_id'], $_SESSION['_tista_auth_role']);
        if (session_status() === PHP_SESSION_ACTIVE) {
            if (!session_regenerate_id(true)) {
                throw new AuthException('Unable to rotate the session during logout.');
            }
        }
    }

    public function hasRole(string $role): bool
    {
        if ($role === '') {
            return false;
        }
        return hash_equals($this->role() ?? '', $role);
    }

    /** @param list<string> $required @return array<string,string> */
    private function columns(array $required): array
    {
        $table = (string) ($this->config['table'] ?? 'users');
        $mapping = $this->config['columns'] ?? [];
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $table) || !is_array($mapping)) {
            throw new AuthException('Invalid authentication table or column configuration.');
        }
        $result = [];
        foreach ($required as $key) {
            $column = $mapping[$key] ?? null;
            if (!is_string($column) || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $column)) {
                throw new AuthException('Missing or invalid authentication column mapping: ' . $key);
            }
            $result[$key] = $column;
        }
        return $result;
    }

    private function quote(string $identifier): string
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $identifier)) {
            throw new AuthException('Invalid authentication SQL identifier.');
        }
        return $this->database->driver() === 'mysql'
            ? '`' . $identifier . '`'
            : '"' . $identifier . '"';
    }

    private function query(string $sql, array $bindings): \PDOStatement
    {
        try {
            $statement = $this->database->connection()->prepare($sql);
            ParameterBinder::execute($statement, $bindings);
            return $statement;
        } catch (PDOException $exception) {
            throw new AuthException(
                'Authentication schema or database operation failed.',
                (int) $exception->getCode(),
                $exception
            );
        }
    }

    private function rateLimitPath(string $username): string
    {
        $base = defined('BASEDIR') ? BASEDIR : dirname(__DIR__, 2);
        $directory = $base . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR .
            'cache' . DIRECTORY_SEPARATOR . 'auth-rate';
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new AuthException('Unable to initialize authentication rate limiter.');
        }
        $address = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        return $directory . DIRECTORY_SEPARATOR . hash('sha256', $address . "\0" . $username) . '.json';
    }

    private function consumeRateLimit(string $username): bool
    {
        $settings = $this->config['rate_limit'] ?? [];
        $maximum = (int) (is_array($settings) ? ($settings['attempts'] ?? 5) : 5);
        $window = (int) (is_array($settings) ? ($settings['window_seconds'] ?? 60) : 60);
        if ($maximum < 1 || $window < 1 || $maximum > 100 || $window > 86400) {
            throw new AuthException('Invalid authentication rate-limit configuration.');
        }
        $path = $this->rateLimitPath($username);
        $handle = @fopen($path, 'c+');
        if ($handle === false) {
            throw new AuthException('Unable to access authentication rate limiter.');
        }
        try {
            if (!flock($handle, LOCK_EX)) {
                throw new AuthException('Unable to lock authentication rate limiter.');
            }
            $raw = stream_get_contents($handle);
            $state = $raw === '' ? [] : json_decode($raw, true);
            if (!is_array($state)) {
                throw new AuthException('Authentication rate-limit state is invalid.');
            }
            $now = time();
            $start = (int) ($state['start'] ?? $now);
            $count = (int) ($state['count'] ?? 0);
            if ($now - $start >= $window || $start > $now) {
                $start = $now;
                $count = 0;
            }
            if ($count >= $maximum) {
                return false;
            }
            ++$count;
            rewind($handle);
            if (!ftruncate($handle, 0) || fwrite($handle, json_encode([
                'start' => $start,
                'count' => $count,
            ], JSON_THROW_ON_ERROR)) === false) {
                throw new AuthException('Unable to persist authentication rate-limit state.');
            }
            fflush($handle);
            return true;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    private function clearRateLimit(string $username): void
    {
        $path = $this->rateLimitPath($username);
        if (is_file($path) && !unlink($path)) {
            throw new AuthException('Unable to reset authentication rate-limit state.');
        }
    }
}
