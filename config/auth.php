<?php

declare(strict_types=1);

/**
 * Authentication mapping configuration.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 *
 * @directive security-sensitive
 */

return [
    'table' => 'users',
    'columns' => [
        'id' => 'id',
        'name' => 'name',
        'username' => 'username',
        'password' => 'password',
        'email' => 'email',
        'role' => 'role',
        'status' => 'status',
    ],
    'rate_limit' => [
        'attempts' => 5,
        'window_seconds' => 60,
    ],
];
