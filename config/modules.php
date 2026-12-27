<?php

declare(strict_types=1);

/**
 * Optional module installation metadata configuration.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 *
 * @directive internal-only
 */

return [
    'admin' => [
        'installed' => is_file(dirname(__DIR__) . '/storage/modules/admin.json'),
    ],
];
