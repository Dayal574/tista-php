<?php

declare(strict_types=1);

use TistaPHP\Database\Blueprint;
use TistaPHP\Database\Migration;

/**
 * Migration: create_posts_table
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 * @directive side-effect:database-write
 */
return new class extends Migration {
    public function up(): void
    {
        $this->schema->create('posts', static function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->schema->dropIfExists('posts');
    }
};
