<?php

declare(strict_types=1);

namespace App\Console;

use InvalidArgumentException;
use PDO;
use RuntimeException;
use TistaPHP\Database\DatabaseException;
use TistaPHP\Database\DB;
use TistaPHP\Database\Migration;
use TistaPHP\Database\Seeder;
use TistaPHP\Database\Schema;

/**
 * Tista PHP command-line application.
 *
 * @file
 * @package App\Console
 * @since 0.1.0
 * @directive internal-only
 * @directive no-overwrite
 * @directive filesystem-public-root-only
 */
final class Artisan
{
    public function __construct(private readonly string $root)
    {
    }

    public function run(array $argv): int
    {
        $command = $argv[1] ?? null;
        if ($command === null || $command === '--help' || $command === '-h') {
            $this->help();
            return 0;
        }
        $arguments = array_slice($argv, 2);
        try {
            if (in_array(
                $command,
                ['migrate', 'migrate:status', 'migrate:rollback', 'db:seed', 'install:admin'],
                true
            )) {
                $this->bootstrapFramework();
            }
            return match ($command) {
                'serve' => $this->serve($arguments),
                'create:page' => $this->createPage($arguments),
                'create:controller' => $this->createController($arguments),
                'create:model' => $this->createModel($arguments),
                'create:migration' => $this->createMigration($arguments),
                'create:seeder' => $this->createSeeder($arguments),
                'migrate' => $this->migrate($arguments),
                'migrate:status' => $this->migrationStatus($arguments),
                'migrate:rollback' => $this->migrationRollback($arguments),
                'db:seed' => $this->seed($arguments),
                'install:admin' => $this->installAdmin($arguments),
                'optimize:clear' => $this->optimizeClear($arguments),
                default => $this->unknown($command),
            };
        } catch (\Throwable $exception) {
            fwrite(STDERR, 'Error: ' . $exception->getMessage() . PHP_EOL);
            fwrite(STDERR, "Usage: php artisan <command> [arguments]. Run 'php artisan --help' for details.\n");
            return 1;
        }
    }

    private function help(): void
    {
        echo "Tista PHP CLI 0.1.0\n";
        echo "Usage: php artisan <command> [arguments]\n\n";
        echo "Commands:\n";
        $commands = [
            'serve' => 'Start server (example: php artisan serve)',
            'create:page <path>' => 'Create page (example: php artisan create:page about --layout)',
            'create:controller <name> [--resource]' => 'Create controller (example: php artisan create:controller UserController)',
            'create:model <name>' => 'Create model (example: php artisan create:model User)',
            'create:migration <name>' => 'Create migration (example: php artisan create:migration create_posts_table)',
            'create:seeder <name>' => 'Create seeder (example: php artisan create:seeder UserSeeder)',
            'migrate' => 'Run pending migrations (example: php artisan migrate)',
            'migrate:status' => 'Show migration status (example: php artisan migrate:status)',
            'migrate:rollback' => 'Rollback latest batch (example: php artisan migrate:rollback)',
            'db:seed [name]' => 'Run a seeder (example: php artisan db:seed UserSeeder)',
            'optimize:clear' => 'Clear framework cache (example: php artisan optimize:clear)',
        ];
        foreach ($commands as $command => $description) {
            echo '  ' . str_pad($command, 38) . $description . "\n";
        }
    }

    private function unknown(string $command): int
    {
        fwrite(STDERR, 'Unknown command: ' . $command . PHP_EOL);
        fwrite(STDERR, "Usage: php artisan <command> [arguments]. Run 'php artisan --help' for details.\n");
        return 1;
    }

    private function serve(array $arguments): int
    {
        if ($arguments !== []) {
            throw new InvalidArgumentException('serve accepts no arguments.');
        }
        $public = realpath($this->root . '/public');
        if ($public === false) {
            throw new RuntimeException('Public directory not found.');
        }
        $host = '127.0.0.1';
        $port = 8000;
        $router = $this->root . '/app/Console/dev-router.php';
        echo "Tista PHP development server: http://{$host}:{$port}\n";
        echo "Development server only. Do not use it in production.\n";
        passthru(
            escapeshellarg(PHP_BINARY) . ' -S ' . escapeshellarg($host . ':' . $port) .
            ' -t ' . escapeshellarg($public) . ' ' . escapeshellarg($router),
            $exitCode
        );
        return $exitCode;
    }

    private function createPage(array $arguments): int
    {
        $positionals = [];
        $layout = false;
        $static = false;
        foreach ($arguments as $argument) {
            if ($argument === '--layout') {
                if ($layout) {
                    throw new InvalidArgumentException('Duplicate --layout flag.');
                }
                $layout = true;
            } elseif ($argument === '--static') {
                if ($static) {
                    throw new InvalidArgumentException('Duplicate --static flag.');
                }
                $static = true;
            } elseif (str_starts_with($argument, '-')) {
                throw new InvalidArgumentException('Unknown create:page option: ' . $argument);
            } else {
                $positionals[] = $argument;
            }
        }
        if (count($positionals) !== 1) {
            throw new InvalidArgumentException('create:page requires exactly one page path.');
        }
        $relative = $positionals[0];
        if (str_contains($relative, '\\') || str_contains($relative, '%')) {
            throw new InvalidArgumentException('Page path must use unencoded URL segments separated by forward slashes.');
        }
        $segments = explode('/', $relative);
        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..' ||
                !preg_match('/^[A-Za-z0-9_-]+$/', $segment) ||
                str_contains($segment, "\0")) {
                throw new InvalidArgumentException('Unsafe page path.');
            }
        }
        $rootReal = realpath($this->root . '/public');
        if ($rootReal === false) {
            throw new RuntimeException('Public directory not found.');
        }
        $targetDir = $rootReal . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $segments);
        $cursor = $rootReal;
        foreach ($segments as $segment) {
            $cursor .= DIRECTORY_SEPARATOR . $segment;
            if (is_link($cursor)) {
                throw new RuntimeException('Page path cannot traverse a symbolic link.');
            }
            if (file_exists($cursor) && !is_dir($cursor)) {
                throw new RuntimeException('Page path segment is not a directory.');
            }
        }
        $targetFile = $targetDir . DIRECTORY_SEPARATOR . 'index.php';
        $planned = [$targetFile];
        if ($layout) {
            $planned = array_merge($planned, [
                $targetDir . DIRECTORY_SEPARATOR . 'partials' . DIRECTORY_SEPARATOR . 'header.php',
                $targetDir . DIRECTORY_SEPARATOR . 'partials' . DIRECTORY_SEPARATOR . 'footer.php',
                $targetDir . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'alert.php',
                $targetDir . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'pagination.php',
                $targetDir . DIRECTORY_SEPARATOR . 'content' . DIRECTORY_SEPARATOR . 'page.php',
            ]);
        }
        if ($static) {
            $planned[] = $targetDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'style.css';
            $planned[] = $targetDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . 'main.js';
        }
        foreach ($planned as $file) {
            $ancestor = dirname($file);
            while ($ancestor !== $rootReal && str_starts_with(
                str_replace('/', DIRECTORY_SEPARATOR, $ancestor),
                rtrim(str_replace('/', DIRECTORY_SEPARATOR, $rootReal), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR
            )) {
                if (is_link($ancestor)) {
                    throw new RuntimeException('Page scaffold cannot traverse a symbolic link.');
                }
                $ancestor = dirname($ancestor);
            }
            if (file_exists($file) || is_link($file)) {
                throw new RuntimeException('Target already exists: ' . $this->relative($file));
            }
        }
        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            throw new RuntimeException('Unable to create page directory.');
        }
        $depth = count($segments) + 1;
        $dirname = 'dirname(__DIR__, ' . $depth . ')';
        $title = ucwords(str_replace(['-', '_'], ' ', end($segments)));
        if ($layout) {
            $body = "<?php\n\ndeclare(strict_types=1);\n\n"
                . "/**\n * " . $this->escapeHtml($title) . " page entry.\n * @file\n * @package TistaPHP\n"
                . " * @since 0.1.0\n * @directive public-api\n */\n\n"
                . "require_once " . $dirname . " . '/Bootstrap/bootstrap.php';\n\n"
                . "getHeader();\ngetContent('" . implode('/', $segments) . "/content', 'page');\ngetFooter();\n";
        } else {
            $body = "<?php\n\ndeclare(strict_types=1);\n\n"
                . "/**\n * " . $this->escapeHtml($title) . " page entry.\n * @file\n * @package TistaPHP\n"
                . " * @since 0.1.0\n * @directive public-api\n */\n\n"
                . "require_once " . $dirname . " . '/Bootstrap/bootstrap.php';\n\n"
                . "?>\n<!doctype html>\n<html lang=\"en\">\n<head>\n"
                . "    <meta charset=\"UTF-8\">\n"
                . "    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n"
                . "    <title>" . $this->escapeHtml($title) . "</title>\n"
                . ($static ? "    <link rel=\"stylesheet\" href=\"<?= asset('" . implode('/', $segments) . "/assets/css/style.css') ?>\">\n"
                    . "    <script src=\"<?= asset('" . implode('/', $segments) . "/assets/js/main.js') ?>\" defer></script>\n" : '')
                . "</head>\n<body>\n    <main>\n"
                . "        <h1>" . $this->escapeHtml($title) . "</h1>\n"
                . "        <p>Welcome to the " . $this->escapeHtml($title) . " page.</p>\n"
                . "        <!-- Global helpers and DB::table() are available after bootstrap. -->\n"
                . "    </main>\n</body>\n</html>\n";
        }
        $created = [];
        try {
            $this->atomicWrite($targetFile, $body);
            $created[] = $targetFile;
        if ($layout) {
            $guardTemplate = "<?php\n\nif (!defined('APP_BOOTSTRAPPED')) {\n"
                . "    http_response_code(403);\n    exit('Direct access denied.');\n}\n\n"
                . "/**\n * Generated reusable page layout.\n * @file\n * @package TistaPHP\n"
                . " * @since 0.1.0\n * @directive output:included-php\n */\n";
            $header = $guardTemplate . "?>\n<!doctype html>\n<html lang=\"en\">\n<head>\n"
                . "    <meta charset=\"UTF-8\">\n"
                . "    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n"
                . "    <title>" . $this->escapeHtml($title) . "</title>\n"
                . ($static
                    ? "    <link rel=\"stylesheet\" href=\"<?= e(asset('" . implode('/', $segments) . "/assets/css/style.css')) ?>\">\n"
                        . "    <script src=\"<?= e(asset('" . implode('/', $segments) . "/assets/js/main.js')) ?>\" defer></script>\n"
                    : '')
                . "</head>\n<body>\n<header><a href=\"/\">" . $this->escapeHtml($title) . "</a></header>\n";
            $files = [
                'partials/header.php' => $header,
                'partials/footer.php' => $guardTemplate . "?>\n<footer><small>&copy; <?= e((string) date('Y')) ?></small></footer>\n</body>\n</html>\n",
                'components/alert.php' => $guardTemplate . "?>\n<div role=\"alert\">Editable alert component.</div>\n",
                'components/pagination.php' => $guardTemplate . "?>\n<nav aria-label=\"Pagination\"></nav>\n",
                'content/page.php' => $guardTemplate . "?>\n<main>\n    <h1>" . $this->escapeHtml($title) . "</h1>\n    <p>Replace this content with your page markup.</p>\n</main>\n",
            ];
            foreach ($files as $path => $content) {
                $target = $targetDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
                $this->atomicWrite($target, $content);
                $created[] = $target;
            }
        }
        if ($static) {
            $style = $targetDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'style.css';
            $script = $targetDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . 'main.js';
            $images = $targetDir . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images';
            $this->atomicWrite($style, "/* Page styles. */\n");
            $created[] = $style;
            $this->atomicWrite($script, "// Page script.\n");
            $created[] = $script;
            if (!is_dir($images) && !mkdir($images, 0755, true) && !is_dir($images)) {
                throw new RuntimeException('Unable to create images directory.');
            }
            $created[] = $images;
        }
        } catch (\Throwable $exception) {
            foreach (array_reverse($created) as $path) {
                if (is_file($path) && !is_link($path)) {
                    @unlink($path);
                } elseif (is_dir($path) && !is_link($path)) {
                    @rmdir($path);
                }
            }
            throw $exception;
        }
        foreach ($created as $file) {
            echo (is_dir($file) ? 'Created directory ' : 'Created ') . $this->relative($file) . "\n";
        }
        echo 'URL: /' . implode('/', $segments) . "\n";
        return 0;
    }

    private function createController(array $arguments): int
    {
        $resource = false;
        $names = [];
        foreach ($arguments as $argument) {
            if ($argument === '--resource') {
                if ($resource) {
                    throw new InvalidArgumentException('Duplicate --resource flag.');
                }
                $resource = true;
            } elseif (str_starts_with($argument, '-')) {
                throw new InvalidArgumentException('Unknown create:controller option.');
            } else {
                $names[] = $argument;
            }
        }
        if (count($names) !== 1) {
            throw new InvalidArgumentException('create:controller requires exactly one class name.');
        }
        $name = $names[0];
        if (!preg_match('/^[A-Z][A-Za-z0-9]*Controller$/', $name)) {
            throw new InvalidArgumentException('Controller name must be a legal PHP class name ending in Controller.');
        }
        $directory = $this->projectDirectory('app/Controllers');
        $target = $directory . '/' . $name . '.php';
        if (file_exists($target)) {
            throw new RuntimeException('Target already exists: ' . $this->relative($target));
        }
        $methods = "    public function index(): void\n    {\n        // Add controller logic.\n    }\n";
        if ($resource) {
            $methods = '';
            foreach (['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'] as $method) {
                $methods .= "    public function {$method}(): void\n    {\n        // Add controller logic.\n    }\n\n";
            }
        }
        $content = "<?php\n\ndeclare(strict_types=1);\n\nnamespace App\\Controllers;\n\n/**\n * Application controller.\n *\n * @file\n * @package TistaPHP\n * @since 0.1.0\n * @directive public-api\n */\nfinal class {$name} extends Controller\n{\n" .
            rtrim($methods) . "\n}\n";
        $this->atomicWrite($target, $content);
        echo 'Created ' . $this->relative($target) . "\n";
        echo 'Class: App\\Controllers\\' . $name . "\n";
        return 0;
    }

    private function createModel(array $arguments): int
    {
        if (count($arguments) !== 1 || str_starts_with($arguments[0], '-')) {
            throw new InvalidArgumentException('create:model requires exactly one legal class name.');
        }
        $name = $arguments[0];
        if (!preg_match('/^[A-Z][A-Za-z0-9]*$/', $name)) {
            throw new InvalidArgumentException('Invalid model class name.');
        }
        $directory = $this->projectDirectory('app/Models');
        $target = $directory . '/' . $name . '.php';
        if (file_exists($target)) {
            throw new RuntimeException('Target already exists: ' . $this->relative($target));
        }
        $content = "<?php\n\ndeclare(strict_types=1);\n\nnamespace App\\Models;\n\n/**\n * Plain optional application model.\n *\n * @file\n * @package TistaPHP\n * @since 0.1.0\n * @directive public-api\n */\nfinal class {$name}\n{\n}\n";
        $this->atomicWrite($target, $content);
        echo 'Created ' . $this->relative($target) . "\n";
        echo 'Class: App\\Models\\' . $name . "\n";
        return 0;
    }

    private function createMigration(array $arguments): int
    {
        if (count($arguments) !== 1) {
            throw new InvalidArgumentException('create:migration requires exactly one snake_case name.');
        }
        $name = $arguments[0];
        if (!preg_match('/^[a-z][a-z0-9]*(?:_[a-z0-9]+)*$/', $name)) {
            throw new InvalidArgumentException('Invalid migration name.');
        }
        $directory = $this->projectDirectory('database/migrations');
        $timestamp = gmdate('YmdHis');
        $target = $directory . '/' . $timestamp . '_' . $name . '.php';
        if (file_exists($target)) {
            for ($i = 1; $i <= 100; ++$i) {
                $target = $directory . '/' . $timestamp . '_' . str_pad((string) $i, 2, '0', STR_PAD_LEFT) . '_' . $name . '.php';
                if (!file_exists($target)) {
                    break;
                }
            }
        }
        $table = preg_match('/^create_(.+)_table$/', $name, $matches) ? $matches[1] : null;
        $up = $table === null
            ? "    public function up(): void\n    {\n        // Define the table and its columns with the Schema and Blueprint APIs.\n    }\n"
            : "    public function up(): void\n    {\n"
                . "        \$this->schema->create('{$table}', static function (Blueprint \$table): void {\n"
                . "            \$table->id();\n            \$table->string('name');\n            \$table->timestamps();\n"
                . "        });\n    }\n";
        $down = $table === null
            ? "    public function down(): void\n    {\n        // Reverse this migration with Schema methods.\n    }\n"
            : "    public function down(): void\n    {\n        \$this->schema->dropIfExists('{$table}');\n    }\n";
        $content = "<?php\n\ndeclare(strict_types=1);\n\n"
            . "use TistaPHP\\Database\\Blueprint;\nuse TistaPHP\\Database\\Migration;\n"
            . "\n/**\n * Migration: {$name}\n *\n"
            . " * @file\n * @package TistaPHP\n * @since 0.1.0\n"
            . " * @directive side-effect:database-write\n */\n"
            . "return new class extends Migration {\n{$up}\n{$down}};\n";
        $this->atomicWrite($target, $content);
        echo 'Created ' . $this->relative($target) . "\n";
        return 0;
    }

    private function createSeeder(array $arguments): int
    {
        if (count($arguments) !== 1) {
            throw new InvalidArgumentException('create:seeder requires exactly one seeder name.');
        }
        $name = $arguments[0];
        if (!preg_match('/^[A-Z][A-Za-z0-9]*Seeder$/', $name)) {
            throw new InvalidArgumentException('Seeder name must end in Seeder.');
        }
        $directory = $this->projectDirectory('database/seeders');
        $target = $directory . '/' . $name . '.php';
        if (file_exists($target)) {
            throw new RuntimeException('Target already exists: ' . $this->relative($target));
        }
        $content = "<?php\n\ndeclare(strict_types=1);\n\nnamespace TistaPHP\\Database\\Seeders;\n\nuse TistaPHP\\Database\\Seeder;\n\n/**\n * Seeder: {$name}\n *\n * @file\n * @package TistaPHP\n * @since 0.1.0\n * @directive side-effect:database-write\n * @directive no-raw-sql-values\n */\nclass {$name} extends Seeder\n{\n    public function run(): void\n    {\n        // Example:\n        // \$statement = \$this->pdo->prepare('INSERT INTO posts (title) VALUES (?)');\n        // \$statement->execute(['Example title']);\n    }\n}\n";
        $this->atomicWrite($target, $content);
        echo 'Created ' . $this->relative($target) . "\n";
        return 0;
    }

    private function configuredPdo(): PDO
    {
        if (is_file($this->root . DIRECTORY_SEPARATOR . '.env') && class_exists(\Dotenv\Dotenv::class)) {
            \Dotenv\Dotenv::createImmutable($this->root)->safeLoad();
        }
        $config = is_file($this->root . '/config/database.php')
            ? require $this->root . '/config/database.php'
            : ['default' => 'mysql', 'connections' => []];
        $GLOBALS['TISTA_CONFIG'] = ['database' => $config];
        $database = new \TistaPHP\Database\Database($config);
        return $database->connection();
    }

    private function migrationFiles(): array
    {
        $directory = $this->root . '/database/migrations';
        if (!is_dir($directory)) {
            return [];
        }
        $canonicalDirectory = realpath($directory);
        if ($canonicalDirectory === false || is_link($directory)) {
            throw new RuntimeException('Invalid migrations directory.');
        }
        $files = [];
        foreach (glob($canonicalDirectory . DIRECTORY_SEPARATOR . '*.php') ?: [] as $file) {
            if (is_link($file)) {
                throw new RuntimeException('Migration files cannot be symbolic links.');
            }
            $real = realpath($file);
            if ($real === false ||
                !str_starts_with(
                    str_replace('/', DIRECTORY_SEPARATOR, $real),
                    rtrim(str_replace('/', DIRECTORY_SEPARATOR, $canonicalDirectory), DIRECTORY_SEPARATOR)
                        . DIRECTORY_SEPARATOR
                )) {
                throw new RuntimeException('Migration path escaped the migrations directory.');
            }
            $files[] = $real;
        }
        sort($files, SORT_STRING);
        return $files;
    }

    private function historyTable(PDO $pdo): bool
    {
        $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        if ($driver === 'mysql') {
            $pdo->exec(
                'CREATE TABLE IF NOT EXISTS `tista_migrations` (
                    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    `migration` VARCHAR(255) NOT NULL UNIQUE,
                    `batch` INT UNSIGNED NOT NULL,
                    `applied_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB'
            );
        } else {
            $pdo->exec(
                'CREATE TABLE IF NOT EXISTS tista_migrations (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    migration TEXT NOT NULL UNIQUE,
                    batch INTEGER NOT NULL,
                    applied_at TEXT DEFAULT CURRENT_TIMESTAMP
                )'
            );
        }
        return true;
    }

    private function migrate(array $arguments): int
    {
        $this->assertNoArguments('migrate', $arguments);
        $pdo = $this->configuredPdo();
        $this->historyTable($pdo);
        $applied = $pdo->query('SELECT migration FROM tista_migrations')->fetchAll(PDO::FETCH_COLUMN);
        $appliedSet = array_fill_keys(array_map('strval', $applied), true);
        $pending = [];
        foreach ($this->migrationFiles() as $file) {
            $name = basename($file, '.php');
            if (!isset($appliedSet[$name])) {
                $pending[] = [$name, $file];
            }
        }
        if ($pending === []) {
            echo "Database is up to date.\n";
            return 0;
        }
        $batch = (int) $pdo->query('SELECT COALESCE(MAX(batch), 0) + 1 FROM tista_migrations')->fetchColumn();
        foreach ($pending as [$name, $file]) {
            $migration = $this->loadMigration($file, $name, $pdo);
            try {
                if (!$pdo->inTransaction()) {
                    $pdo->beginTransaction();
                }
                $this->runMigrationUp($migration, $pdo);
                $statement = $pdo->prepare(
                    'INSERT INTO tista_migrations (migration, batch) VALUES (?, ?)'
                );
                $statement->execute([$name, $batch]);
                if ($pdo->inTransaction()) {
                    $pdo->commit();
                }
                echo "Migrated: {$name}\n";
            } catch (\Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                fwrite(STDERR, 'Migration failed: ' . $name . ' - ' . $exception->getMessage() . PHP_EOL);
                return 1;
            }
        }
        echo 'Migration complete: ' . count($pending) . " migration(s).\n";
        return 0;
    }

    private function migrationStatus(array $arguments): int
    {
        $this->assertNoArguments('migrate:status', $arguments);
        $applied = [];
        $pdo = $this->configuredPdo();
        foreach ($this->appliedMigrationRows($pdo) as $row) {
            $applied[(string) $row['migration']] = (int) $row['batch'];
        }
        $files = $this->migrationFiles();
        if ($files === []) {
            echo "No migration files found.\n";
            return 0;
        }
        foreach ($files as $file) {
            $name = basename($file, '.php');
            if (isset($applied[$name])) {
                echo "Applied  {$name} (batch {$applied[$name]})\n";
            } else {
                echo "Pending  {$name}\n";
            }
        }
        return 0;
    }

    private function runMigrationUp(object $migration, PDO $pdo): void
    {
        if ($migration instanceof Migration) {
            $method = new \ReflectionMethod($migration, 'up');
            if ($method->getNumberOfParameters() > 0) {
                $migration->up(new Schema($pdo));
            } else {
                $migration->up();
            }
            return;
        }
        $migration->up($pdo);
    }

    private function runMigrationDown(object $migration, PDO $pdo): void
    {
        if ($migration instanceof Migration) {
            $method = new \ReflectionMethod($migration, 'down');
            if ($method->getNumberOfParameters() > 0) {
                $migration->down(new Schema($pdo));
            } else {
                $migration->down();
            }
            return;
        }
        $migration->down($pdo);
    }

    private function loadMigration(string $file, string $name, PDO $pdo): object
    {
        $migration = require $file;
        if ($migration instanceof Migration) {
            if (!method_exists($migration, 'up') || !method_exists($migration, 'down')) {
                throw new RuntimeException('Invalid migration contract: ' . $name);
            }
            $migration->setConnection($pdo);
            return $migration;
        }
        if (is_object($migration) && method_exists($migration, 'up') && method_exists($migration, 'down')) {
            return $migration;
        }
        throw new RuntimeException('Invalid migration contract: ' . $name);
    }

    /** @return list<array{id:int,migration:string,batch:int}> */
    private function appliedMigrationRows(PDO $pdo): array
    {
        $driver = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        if ($driver === 'sqlite') {
            $check = $pdo->query(
                "SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'tista_migrations'"
            );
            if ($check === false || $check->fetchColumn() === false) {
                return [];
            }
        } elseif ($driver === 'mysql') {
            $check = $pdo->prepare(
                'SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?'
            );
            $check->execute(['tista_migrations']);
            if ($check->fetchColumn() === false) {
                return [];
            }
        } else {
            throw new RuntimeException('Migration status is not supported for this database driver.');
        }
        return $pdo->query(
            'SELECT id, migration, batch FROM tista_migrations'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    private function migrationRollback(array $arguments): int
    {
        $this->assertNoArguments('migrate:rollback', $arguments);
        $pdo = $this->configuredPdo();
        $history = $this->appliedMigrationRows($pdo);
        usort($history, static fn (array $left, array $right): int =>
            [$right['batch'], $right['id']] <=> [$left['batch'], $left['id']]
        );
        if ($history === []) {
            echo "Nothing to roll back.\n";
            return 0;
        }
        $batch = (int) $history[0]['batch'];
        $names = [];
        foreach ($history as $row) {
            if ((int) $row['batch'] === $batch) {
                $names[] = (string) $row['migration'];
            }
        }
        rsort($names, SORT_STRING);
        foreach ($names as $name) {
            $matches = array_values(array_filter(
                $this->migrationFiles(),
                fn (string $file): bool => basename($file, '.php') === $name
            ));
            if ($matches === []) {
                fwrite(STDERR, 'Cannot find migration file for rollback: ' . $name . PHP_EOL);
                return 1;
            }
            $migration = $this->loadMigration($matches[0], $name, $pdo);
            try {
                if (!$pdo->inTransaction()) {
                    $pdo->beginTransaction();
                }
                $this->runMigrationDown($migration, $pdo);
                $statement = $pdo->prepare('DELETE FROM tista_migrations WHERE migration = ?');
                $statement->execute([$name]);
                if ($pdo->inTransaction()) {
                    $pdo->commit();
                }
                echo "Rolled back: {$name}\n";
            } catch (\Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                fwrite(STDERR, 'Rollback failed: ' . $name . ' - ' . $exception->getMessage() . PHP_EOL);
                return 1;
            }
        }
        echo "Rollback complete.\n";
        return 0;
    }

    private function seed(array $arguments): int
    {
        if (count($arguments) > 1) {
            throw new InvalidArgumentException('db:seed accepts at most one seeder name.');
        }
        $name = $arguments[0] ?? 'DatabaseSeeder';
        if (!preg_match('/^[A-Z][A-Za-z0-9]*Seeder$/', $name)) {
            throw new InvalidArgumentException('Invalid seeder name.');
        }
        $seedDirectory = $this->root . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'seeders';
        if (!is_dir($seedDirectory)) {
            throw new RuntimeException($name === 'DatabaseSeeder'
                ? 'No default seeder exists at database/seeders/DatabaseSeeder.php.'
                : 'Seeder not found: ' . $name);
        }
        try {
            $realRoot = $this->projectDirectory('database/seeders', false);
        } catch (RuntimeException $exception) {
            if ($name === 'DatabaseSeeder' && str_starts_with($exception->getMessage(), 'Project directory not found:')) {
                throw new RuntimeException('No default seeder exists at database/seeders/DatabaseSeeder.php.');
            }
            throw $exception;
        }
        $target = $realRoot . DIRECTORY_SEPARATOR . $name . '.php';
        $realTarget = realpath($target);
        if ($realTarget === false || is_link($target) || !$this->isPathWithin($realTarget, $realRoot)) {
            throw new RuntimeException($name === 'DatabaseSeeder'
                ? 'No default seeder exists at database/seeders/DatabaseSeeder.php.'
                : 'Seeder not found: ' . $name);
        }
        $pdo = $this->configuredPdo();
        $className = 'TistaPHP\\Database\\Seeders\\' . $name;
        $loaded = null;
        if (!class_exists($className, false)) {
            $loaded = require $realTarget;
        }
        if (class_exists($className, false)) {
            if (!is_subclass_of($className, Seeder::class)) {
                throw new RuntimeException('Invalid seeder class: ' . $name);
            }
            $seeder = new $className($pdo);
            $seeder->run();
        } elseif (is_object($loaded) && method_exists($loaded, 'run')) {
            $run = new \ReflectionMethod($loaded, 'run');
            if ($run->getNumberOfRequiredParameters() > 0) {
                $loaded->run($pdo);
            } else {
                $loaded->run();
            }
        } else {
            throw new RuntimeException('Invalid seeder contract: ' . $name);
        }
        echo "Seeded: {$name}\n";
        return 0;
    }

    private function installAdmin(array $arguments): int
    {
        $this->assertNoArguments('install:admin', $arguments);
        if (!is_file($this->root . '/composer.json') ||
            !is_file($this->root . '/Bootstrap/bootstrap.php') ||
            realpath($this->root) === false) {
            throw new RuntimeException('Valid Tista PHP project root not found.');
        }
        $moduleDirectory = $this->root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'modules';
        if (is_link($moduleDirectory)) {
            throw new RuntimeException('Module metadata directory cannot be a symbolic link.');
        }
        $manifest = $moduleDirectory . DIRECTORY_SEPARATOR . 'admin.json';
        if (is_file($manifest) || is_link($manifest)) {
            throw new RuntimeException('Admin Panel is already installed. Reinstall would overwrite customizations.');
        }
        $installedVersions = '\\Composer\\InstalledVersions';
        if (!class_exists($installedVersions) ||
            !$installedVersions::isInstalled('tista-php/framework-admin')) {
            fwrite(
                STDERR,
                "The optional package tista-php/framework-admin is not published/installed. "
                . "No project files or Composer dependencies were changed.\n"
            );
            return 1;
        }
        $installPath = $installedVersions::getInstallPath('tista-php/framework-admin');
        if (!is_string($installPath) || !is_dir($installPath)) {
            throw new RuntimeException('Composer could not locate the installed Admin package.');
        }
        $packageRoot = realpath($installPath);
        $packageConfig = $packageRoot === false
            ? null
            : json_decode((string) @file_get_contents($packageRoot . DIRECTORY_SEPARATOR . 'composer.json'), true);
        $installerRelative = is_array($packageConfig)
            ? ($packageConfig['extra']['tista-php']['admin-installer'] ?? null)
            : null;
        if (!is_string($installerRelative) ||
            str_starts_with($installerRelative, '/') ||
            str_contains($installerRelative, '\\') ||
            preg_match('~(?:^|/)\.{1,2}(?:/|$)~', $installerRelative)) {
            throw new RuntimeException(
                'The Admin package has no supported installer contract. Publish it with '
                . 'extra.tista-php.admin-installer before running install:admin.'
            );
        }
        $installerPath = realpath($packageRoot . DIRECTORY_SEPARATOR .
            str_replace('/', DIRECTORY_SEPARATOR, $installerRelative));
        if ($installerPath === false || !is_file($installerPath) ||
            !$this->isPathWithin($installerPath, $packageRoot)) {
            throw new RuntimeException('The Admin package installer path is invalid.');
        }
        throw new RuntimeException(
            'The Admin package installer contract is not yet implemented by the unpublished package.'
        );
    }

    private function optimizeClear(array $arguments): int
    {
        $this->assertNoArguments('optimize:clear', $arguments);
        $cachePath = $this->root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'cache';
        if (is_link($cachePath)) {
            throw new RuntimeException('Cache directory cannot be a symbolic link.');
        }
        if (!is_dir($cachePath)) {
            echo "No Tista PHP cache files found.\n";
            return 0;
        }
        $cache = $this->projectDirectory('storage/cache', false);
        $files = glob($cache . '/*') ?: [];
        $cleared = 0;
        foreach ($files as $file) {
            if (is_file($file) && basename($file) !== '.gitkeep') {
                if (!unlink($file)) {
                    throw new RuntimeException('Unable to clear cache file: ' . $this->relative($file));
                }
                ++$cleared;
            }
        }
        echo ($cleared === 0 ? 'No Tista PHP cache files found.' : "Cleared {$cleared} cache file(s).") . "\n";
        return 0;
    }

    private function atomicWrite(string $target, string $content): void
    {
        $root = realpath($this->root);
        if ($root === false || !$this->isPathWithin($target, $root, true)) {
            throw new RuntimeException('Output path escaped the project root.');
        }

        $separator = DIRECTORY_SEPARATOR;
        $normalizedTarget = str_replace(['/', '\\'], $separator, $target);
        $normalizedRoot = rtrim(str_replace(['/', '\\'], $separator, $root), $separator);
        $relative = ltrim(substr($normalizedTarget, strlen($normalizedRoot)), $separator);
        $parts = explode($separator, $relative);
        $filename = array_pop($parts);
        $directory = $root;
        foreach ($parts as $part) {
            $directory .= $separator . $part;
            if (is_link($directory)) {
                throw new RuntimeException('Output path cannot traverse a symbolic link.');
            }
            if (file_exists($directory) && !is_dir($directory)) {
                throw new RuntimeException('Output path contains a non-directory component.');
            }
            if (!is_dir($directory) && !mkdir($directory, 0755)) {
                throw new RuntimeException('Unable to create output directory.');
            }
            $realDirectory = realpath($directory);
            if ($realDirectory === false || !$this->isPathWithin($realDirectory, $root, true)) {
                throw new RuntimeException('Output directory escaped the project root.');
            }
        }
        $target = $directory . $separator . $filename;
        if (is_link($target)) {
            throw new RuntimeException('Output target cannot be a symbolic link.');
        }
        $handle = @fopen($target, 'x');
        if ($handle === false) {
            throw new RuntimeException('Unable to create target file: ' . $this->relative($target));
        }
        if (fwrite($handle, $content) === false) {
            fclose($handle);
            @unlink($target);
            throw new RuntimeException('Unable to write target file.');
        }
        fclose($handle);
    }

    private function bootstrapFramework(): void
    {
        if (defined('APP_BOOTSTRAPPED')) {
            return;
        }
        $bootstrap = $this->root . DIRECTORY_SEPARATOR . 'Bootstrap' . DIRECTORY_SEPARATOR . 'bootstrap.php';
        if (!is_file($bootstrap)) {
            throw new RuntimeException('Application bootstrap not found.');
        }
        require_once $bootstrap;
    }

    private function escapeHtml(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private function projectDirectory(string $relative, bool $create = true): string
    {
        if ($relative === '' || str_starts_with($relative, '/') ||
            str_contains($relative, '\\') ||
            !preg_match('~^[A-Za-z0-9_-]+(?:/[A-Za-z0-9_-]+)*$~D', $relative)) {
            throw new InvalidArgumentException('Invalid project directory path.');
        }

        $root = realpath($this->root);
        if ($root === false) {
            throw new RuntimeException('Project root not found.');
        }
        $current = $root;
        foreach (explode('/', $relative) as $segment) {
            $current .= DIRECTORY_SEPARATOR . $segment;
            if (is_link($current)) {
                throw new RuntimeException('Project directory cannot contain symbolic links.');
            }
            if (file_exists($current) && !is_dir($current)) {
                throw new RuntimeException('Project path component is not a directory.');
            }
            if (!is_dir($current)) {
                if (!$create) {
                    throw new RuntimeException('Project directory not found: ' . $relative);
                }
                if (!mkdir($current, 0755) && !is_dir($current)) {
                    throw new RuntimeException('Unable to create project directory: ' . $relative);
                }
            }
            $real = realpath($current);
            if ($real === false || !$this->isPathWithin($real, $root, true)) {
                throw new RuntimeException('Project directory escaped the project root.');
            }
            $current = $real;
        }
        return $current;
    }

    private function assertNoArguments(string $command, array $arguments): void
    {
        if ($arguments !== []) {
            throw new InvalidArgumentException($command . ' does not accept arguments.');
        }
    }

    private function isPathWithin(string $path, string $root, bool $allowRoot = false): bool
    {
        $normalizedPath = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path), DIRECTORY_SEPARATOR);
        $normalizedRoot = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $root), DIRECTORY_SEPARATOR);
        $caseInsensitive = DIRECTORY_SEPARATOR === '\\';
        $same = $caseInsensitive
            ? strcasecmp($normalizedPath, $normalizedRoot) === 0
            : $normalizedPath === $normalizedRoot;
        if ($same) {
            return $allowRoot;
        }
        $prefix = $normalizedRoot . DIRECTORY_SEPARATOR;
        return $caseInsensitive
            ? strncasecmp($normalizedPath, $prefix, strlen($prefix)) === 0
            : str_starts_with($normalizedPath, $prefix);
    }

    private function relative(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $root = str_replace('\\', '/', $this->root);
        return str_starts_with($path, rtrim($root, '/') . '/') ?
            substr($path, strlen(rtrim($root, '/') . '/')) : $path;
    }
}
