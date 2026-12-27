<?php

declare(strict_types=1);

/**
 * Database configuration.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 *
 * @directive validate-identifiers
 */

return [
    'default' => env('DB_CONNECTION') ?: 'mysql',
    'connections' => [
        'mysql' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST') ?: '127.0.0.1',
            'port' => (int) (env('DB_PORT') ?: 3306),
            'database' => env('DB_DATABASE') ?: 'tista',
            'username' => env('DB_USERNAME') ?: 'root',
            'password' => env('DB_PASSWORD') ?: '',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ],
        'sqlite' => [
            'driver' => 'sqlite',
            'database' => env('DB_DATABASE') ?: dirname(__DIR__) . '/database/database.sqlite',
        ],
    ],
];
