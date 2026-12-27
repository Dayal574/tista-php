<?php

declare(strict_types=1);

/**
 * Application configuration.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 *
 * @directive public-api
 */

return [
    'name' => env('APP_NAME') ?: 'Tista PHP',
    'url' => env('APP_URL') ?: 'http://127.0.0.1:8000',
    'env' => env('APP_ENV') ?: 'local',
    'debug' => filter_var(env('APP_DEBUG') ?: false, FILTER_VALIDATE_BOOLEAN),
    'timezone' => env('APP_TIMEZONE') ?: 'UTC',
    'asset_url' => env('ASSET_URL') ?: null,
];
