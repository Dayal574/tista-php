<?php

declare(strict_types=1);

namespace TistaPHP\Database\Seeders;

use TistaPHP\Database\Seeder;

/**
 * Example user seeder; add data explicitly before running it.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 * @directive side-effect:database-write
 * @directive security-sensitive
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Example only. Replace the values and uncomment to create a user:
        // $this->createUser([
        //     'name' => 'Example User',
        //     'username' => 'example-user',
        //     'email' => 'user@example.com',
        //     'password' => 'replace-with-a-strong-password',
        //     'role' => 'user',
        // ]);
    }
}
