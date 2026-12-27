<?php

declare(strict_types=1);

namespace TistaPHP\Database;

use PDO;

/**
 * Base class for driver-independent application migrations.
 *
 * @file
 * @package TistaPHP\Database
 * @since 0.1.0
 * @directive public-api
 */
abstract class Migration
{
    protected Schema $schema;

    final public function setConnection(PDO $pdo): void
    {
        $this->schema = new Schema($pdo);
    }

}
