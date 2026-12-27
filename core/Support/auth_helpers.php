<?php

declare(strict_types=1);

/**
 * Authentication global helper functions.
 *
 * @file
 * @package TistaPHP\Support
 * @since 0.1.0
 * @directive public-api
 * @directive security-sensitive
 */

use TistaPHP\Auth\Auth;

if (!function_exists('tistaAuth')) {
    function tistaAuth(): Auth
    {
        if (!isset($GLOBALS['TISTA_AUTH'])) {
            $GLOBALS['TISTA_AUTH'] = new Auth(
                tistaDatabase(),
                $GLOBALS['TISTA_CONFIG']['auth'] ?? []
            );
        }
        return $GLOBALS['TISTA_AUTH'];
    }
}

if (!function_exists('authUser')) {
    function authUser(): ?array
    {
        return tistaAuth()->user();
    }
}

if (!function_exists('has_login')) {
    function has_login(): bool
    {
        return tistaAuth()->hasLogin();
    }
}

if (!function_exists('attempt')) {
    function attempt(string $username, string $password): bool
    {
        return tistaAuth()->attempt($username, $password);
    }
}

if (!function_exists('logout')) {
    function logout(): void
    {
        tistaAuth()->logout();
    }
}

if (!function_exists('has_role')) {
    function has_role(string $role): bool
    {
        return tistaAuth()->hasRole($role);
    }
}

if (!function_exists('authId')) {
    function authId(): int|string|null
    {
        return tistaAuth()->id();
    }
}

if (!function_exists('authRole')) {
    function authRole(): ?string
    {
        return tistaAuth()->role();
    }
}
