<?php

declare(strict_types=1);

use TistaPHP\Database\Blueprint;
use TistaPHP\Database\Migration;

/**
 * Create the default users table used by Tista PHP authentication.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 * @directive side-effect:database-write
 */
return new class extends Migration {
    public function up(): void
    {
        $this->schema->create('users', static function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('username', 191)->unique();
            $table->string('email', 191)->unique();
            $table->string('password');
            $table->string('role', 50)->default('user');
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->schema->dropIfExists('users');
    }
};
