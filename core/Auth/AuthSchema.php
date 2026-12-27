<?php

declare(strict_types=1);

namespace TistaPHP\Auth;

/**
 * Default authentication schema conventions.
 *
 * @file
 * @package TistaPHP\Auth
 * @since 0.1.0
 * @directive internal-only
 */
final class AuthSchema
{
    public const USERS_TABLE = 'users';

    /** @return array<string, string> */
    public static function defaultColumns(): array
    {
        return [
            'id' => 'id',
            'name' => 'name',
            'username' => 'username',
            'password' => 'password',
            'email' => 'email',
            'role' => 'role',
            'status' => 'status',
        ];
    }
}
