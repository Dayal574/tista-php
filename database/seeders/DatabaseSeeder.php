<?php

declare(strict_types=1);

namespace TistaPHP\Database\Seeders;

use TistaPHP\Database\Seeder;

/**
 * Default database seeder entry point.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 * @directive side-effect:database-write
 * @directive no-raw-sql-values
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        require_once __DIR__ . '/UserSeeder.php';
        $this->call(UserSeeder::class);
    }
}
