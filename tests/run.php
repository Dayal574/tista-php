<?php

declare(strict_types=1);

/**
 * Dependency-free SQLite integration tests for Tista PHP.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 * @directive internal-only
 */

$tests = 0;
$failures = [];
ob_start();
$check = static function (bool $condition, string $description) use (&$tests, &$failures): void {
    ++$tests;
    if (!$condition) {
        $failures[] = $description;
        fwrite(STDERR, "FAIL {$description}\n");
    } else {
        echo "PASS {$description}\n";
    }
};
$throws = static function (callable $callback, string $exception): bool {
    try {
        $callback();
    } catch (Throwable $caught) {
        return $caught instanceof $exception;
    }
    return false;
};
$removeTree = static function (string $path) use (&$removeTree): void {
    if (is_link($path) || is_file($path)) {
        unlink($path);
        return;
    }
    if (!is_dir($path)) {
        return;
    }
    foreach (scandir($path) ?: [] as $entry) {
        if ($entry !== '.' && $entry !== '..') {
            $removeTree($path . DIRECTORY_SEPARATOR . $entry);
        }
    }
    rmdir($path);
};

putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE=:memory:');
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
require dirname(__DIR__) . '/Bootstrap/bootstrap.php';

$check(function_exists('e') && class_exists('DB'), 'bootstrap exposes helpers and global DB facade');
$corePackageInstalled = class_exists(\Composer\InstalledVersions::class) &&
    \Composer\InstalledVersions::isInstalled('tista-php/framework-core');
$corePackagePath = $corePackageInstalled
    ? \Composer\InstalledVersions::getInstallPath('tista-php/framework-core')
    : null;
$composerManifest = json_decode(
    (string) file_get_contents(dirname(__DIR__) . '/composer.json'),
    true
);
$composerLock = json_decode(
    (string) file_get_contents(dirname(__DIR__) . '/composer.lock'),
    true
);
$lockedCorePackages = is_array($composerLock)
    ? array_values(array_filter(
        $composerLock['packages'] ?? [],
        static fn (array $package): bool => ($package['name'] ?? null) === 'tista-php/framework-core'
    ))
    : [];
$lockedCore = $lockedCorePackages[0] ?? [];
$check(is_string($corePackagePath) &&
    realpath($corePackagePath) === realpath(dirname(__DIR__) . '/vendor/tista-php/framework-core') &&
    defined('BASEDIR') && BASEDIR === dirname(__DIR__) &&
    is_array($composerManifest) && !isset($composerManifest['repositories']) &&
    ($lockedCore['dist']['type'] ?? null) !== 'path',
    'Composer installs published framework core in vendor without a local path repository');
$consoleDirectory = dirname(__DIR__) . '/app/Console';
$artisanEntryPoint = (string) file_get_contents(dirname(__DIR__) . '/artisan');
$check(is_file($consoleDirectory . '/Artisan.php') &&
    is_file($consoleDirectory . '/dev-router.php') &&
    str_contains($artisanEntryPoint, 'app/Console/Artisan.php') &&
    !str_contains($artisanEntryPoint, 'Bootstrap/bootstrap.php'),
    'Artisan and development router are application-owned, separate from framework bootstrap');
$check(e('<script>alert("x")</script>') === '&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', 'e() escapes markup and quotes');
$check(e(null) === '' && e(42) === '42', 'e() handles null and integers');
$check(e("\xFF") === "\xEF\xBF\xBD", 'e() substitutes invalid UTF-8');
$check(e('বাংলা') === 'বাংলা', 'e() preserves ordinary Unicode');
$check($throws(static fn () => e([]), InvalidArgumentException::class), 'e() rejects arrays');
$check(is_file(dirname(__DIR__) . '/app/Controllers/Controller.php') &&
    str_contains((string) file_get_contents(dirname(__DIR__) . '/app/Controllers/Controller.php'),
        'abstract class Controller'),
    'application includes a default abstract Controller base');
$token = csrfToken();
$check(strlen($token) === 64 && verifyCsrf($token) && !verifyCsrf('invalid'), 'CSRF tokens validate and reject mismatches');
$check(str_contains(csrfField(), 'name="_token"'), 'csrfField renders the request token field');
$check($throws(static fn () => asset('../private'), InvalidArgumentException::class), 'asset() rejects traversal');
$check($throws(static fn () => url('//evil.example'), InvalidArgumentException::class), 'url() rejects external destinations');

$pdo = DB::connection();
$pdo->exec(
    'CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, active INTEGER, score INTEGER, created_at TEXT)'
);
$pdo->exec('CREATE TABLE posts (id INTEGER PRIMARY KEY AUTOINCREMENT, user_id INTEGER, title TEXT)');
$pdo->exec("INSERT INTO users (name, active, score, created_at) VALUES ('A', 1, 10, '2026-01-01')");
$pdo->exec("INSERT INTO users (name, active, score, created_at) VALUES ('B', 0, 20, '2026-01-02')");
$pdo->exec("INSERT INTO posts (user_id, title) VALUES (1, 'First')");

$schema = new \TistaPHP\Database\Schema($pdo);
$schema->create('schema_builder_probe', static function (\TistaPHP\Database\Blueprint $table): void {
    $table->id();
    $table->string('handle', 64)->unique();
    $table->string('label')->default("It's portable");
    $table->integer('score')->default(7);
    $table->boolean('active')->default(true);
    $table->text('optional_note')->nullable();
    $table->timestamps();
});
$pdo->prepare('INSERT INTO schema_builder_probe (handle) VALUES (?)')->execute(['schema-test']);
$schemaRow = $pdo->query(
    "SELECT label, score, active, optional_note FROM schema_builder_probe WHERE handle = 'schema-test'"
)->fetch(PDO::FETCH_ASSOC);
$check($schemaRow['label'] === "It's portable" && $schemaRow['score'] === 7 &&
    $schemaRow['active'] === 1 && $schemaRow['optional_note'] === null,
    'Schema DSL maps generic types and safely quotes defaults for SQLite');
$check($throws(
    static fn () => $pdo->prepare('INSERT INTO schema_builder_probe (handle) VALUES (?)')->execute(['schema-test']),
    PDOException::class
), 'Schema DSL creates unique constraints');
$check($throws(
    static fn () => $schema->create('schema;unsafe', static fn (\TistaPHP\Database\Blueprint $table) => $table->id()),
    InvalidArgumentException::class
), 'Schema DSL rejects unsafe table identifiers');
$check($throws(
    static fn () => $schema->create('schema_bad_default', static function (\TistaPHP\Database\Blueprint $table): void {
        $table->string('value')->default(null);
    }),
    InvalidArgumentException::class
), 'Schema DSL rejects NULL defaults on non-nullable columns');
$schema->dropIfExists('schema_builder_probe');

$check(insert('users', ['name' => 'C', 'active' => 1, 'score' => 30, 'created_at' => '2026-01-03']) === 3, 'insert helper binds values');
$check(getRow('users', ['id' => 1])['name'] === 'A', 'getRow helper returns one row');
$check(count(getAll('users')) === 3 && countRows('users') === 3, 'getAll and countRows return expected results');
$check(exists('users', ['name' => 'C']) && getValue('users', 'name', ['id' => 3]) === 'C', 'exists and getValue work');
$check(update('users', ['name' => 'Updated'], ['id' => 1]) === 1, 'update helper updates constrained row');
$check(delete('users', ['id' => 3]) === 1, 'delete helper accepts conditions');
$check($throws(static fn () => update('users', ['name' => 'unsafe'], []), InvalidArgumentException::class), 'update helper rejects empty conditions');
$check($throws(static fn () => delete('users', []), InvalidArgumentException::class), 'delete helper rejects empty conditions');
$check($throws(static fn () => getAll('users; DROP TABLE users'), InvalidArgumentException::class), 'database helper rejects unsafe identifiers');
$check(dbquery('SELECT name FROM users WHERE id = ?', [2])->fetchColumn() === 'B', 'dbquery binds values');

$check(DB::table('users')->select('*')->where('active', 1)->count() === 1, 'Query Builder selects wildcard and counts');
$check(DB::table('users')->where('active', 1)->first()['name'] === 'Updated', 'Query Builder retrieves first without mutating builder');
$check(DB::table('users')->where('active', 1)->get()[0]['name'] === 'Updated', 'Query Builder can execute repeatedly');
$check(DB::table('users')->select('name as display_name')->where('id', 1)->value('name as display_name') === 'Updated', 'Query Builder supports aliases');
$selectBuilder = DB::table('users')->select('name');
$check($throws(static fn () => $selectBuilder->select('name; DROP TABLE users'), InvalidArgumentException::class) &&
    $selectBuilder->first()['name'] === 'Updated', 'invalid selection does not corrupt existing builder state');
$check(DB::table('users')->where(static fn ($query) =>
    $query->where('active', 1)->orWhere('name', 'B')
)->count() === 2, 'Query Builder compiles nested conditions');
$check(DB::table('users')->whereBetween('score', 10, 20)->count() === 2, 'Query Builder supports between');
$check(DB::table('users')->whereNotBetween('score', 11, 19)->count() === 2, 'Query Builder supports not-between');
$check(DB::table('users')->whereNull('created_at')->count() === 0, 'Query Builder supports null conditions');
$check(DB::table('users')->whereIn('id', [])->exists() === false, 'empty whereIn deterministically matches none');
$check(DB::table('users')->whereNotIn('id', [])->count() === 2, 'empty whereNotIn deterministically matches all');
$check(DB::table('users')->whereDate('created_at', '>=', '2026-01-02')->count() === 1, 'Query Builder supports date conditions');
$check(DB::table('users')->join('posts', 'users.id', '=', 'posts.user_id')
    ->select('users.name as person', 'posts.title')->first()['title'] === 'First', 'Query Builder validates and runs joins');
$check(DB::table('users')->crossJoin('posts')->count() === 2, 'Query Builder supports cross joins');
$check(DB::table('users')->rightJoin('posts', 'users.id', '=', 'posts.user_id')
    ->where('posts.id', 1)->count() === 1, 'Query Builder supports right joins');
$check(count(DB::table('users')->groupBy('active')->having('active', '>=', 0)->get()) === 2, 'Query Builder supports grouping and having');
$check(DB::table('users')->orderBy('score', 'DESC')->first()['score'] === 20, 'Query Builder validates order direction');
$check(DB::table('users')->pluck('name', 'id')[1] === 'Updated', 'Query Builder pluck supports keys');
$check(DB::table('users')->where('id', 1)->sum('score') === 10, 'Query Builder aggregates values');
$check(DB::table('users')->min('name') === 'B' && DB::table('users')->max('name') === 'Updated',
    'Query Builder min and max preserve string values');
$check(DB::table('users')->oldest('id')->take(1)->first()['id'] === 1 &&
    DB::table('users')->latest('id')->skip(1)->first()['id'] === 1,
    'Query Builder supports latest, oldest, take, and skip');
$check(DB::table('users')->where('id', -1)->doesntExist(), 'Query Builder supports doesntExist');
$check(DB::table('users')->limit(0)->first() === null, 'Query Builder first respects a zero-row limit');
$check($throws(static fn () => DB::raw('  '), InvalidArgumentException::class) &&
    $throws(static fn () => DB::raw('name = :name', ['name' => 'A']), InvalidArgumentException::class),
    'Query Builder rejects empty raw fragments and named raw bindings');
$check(DB::table('users')->where('id', 1)->increment('score', 2) === 1, 'Query Builder increments safely');
$check(DB::table('users')->where('id', 1)->decrement('score', 1) === 1, 'Query Builder decrements safely');
$check(DB::table('users')->where('id', 1)->value('score') === 11, 'Query Builder write result is persisted');
$insertedId = DB::table('users')->insert([
    'name' => 'Builder Insert',
    'active' => 1,
    'score' => 0,
    'created_at' => '2026-01-04',
]);
$check($insertedId === 4, 'Query Builder insert returns its generated ID');
DB::table('users')->where('id', $insertedId)->delete();
$check(DB::table('users')->where('id', 1)->update(['name' => 'Safe']) === 1, 'Query Builder updates constrained rows');
$check(DB::table('users')->where('id', 1)->delete() === 1, 'Query Builder deletes constrained rows');
$check($throws(
    static fn () => DB::table('users as u')->where('id', 1)->update(['name' => 'unsafe']),
    InvalidArgumentException::class
), 'Query Builder rejects table aliases for writes');
$check($throws(static fn () => DB::table('users')->update(['name' => 'all']), InvalidArgumentException::class), 'Query Builder blocks unrestricted update');
$check($throws(static fn () => DB::table('users')->delete(), InvalidArgumentException::class), 'Query Builder blocks unrestricted delete');
$check($throws(static fn () => DB::table('users')->orderBy('name', 'DESC; DROP TABLE users'), InvalidArgumentException::class), 'Query Builder rejects unsafe sort direction');
$check((int) DB::table('users')->select(DB::raw('CASE WHEN ? = 1 THEN 7 ELSE 0 END AS marker', [1]))->first()['marker'] === 7, 'Query Builder raw expressions bind values');
$check(DB::table('users')->where('id', 2)->select('id')->first()['id'] === 2, 'separate queries do not leak conditions');
$check(DB::transaction(static function (PDO $connection): string {
    $connection->exec("INSERT INTO users (name, active, score) VALUES ('Rollback', 1, 0)");
    return 'committed';
}) === 'committed', 'DB transaction commits callback result');
$beforeRollback = countRows('users');
$check($throws(static fn () => DB::transaction(static function (PDO $connection): void {
    $connection->exec("INSERT INTO users (name, active, score) VALUES ('Nope', 1, 0)");
    throw new RuntimeException('rollback');
}), RuntimeException::class) && countRows('users') === $beforeRollback, 'DB transaction rolls back failures');

$lazyDatabase = new \TistaPHP\Database\Database([
    'default' => 'mysql',
    'connections' => ['mysql' => ['driver' => 'mysql', 'host' => 'invalid.invalid']],
]);
$lazyQuery = new \TistaPHP\Database\QueryBuilder($lazyDatabase, 'users');
$check($lazyQuery->where('id', 1) instanceof \TistaPHP\Database\QueryBuilder, 'Query Builder construction keeps connection lazy');

$router = new \TistaPHP\Routing\FolderRouter(dirname(__DIR__) . '/public');
$check($router->resolve('/') === realpath(dirname(__DIR__) . '/public/index.php'), 'router resolves root');
$check($router->resolve('/docs') === realpath(dirname(__DIR__) . '/public/docs/index.php'), 'router resolves nested page');
$check($router->resolve('/admin/../users') === null, 'router rejects traversal');
$check($router->resolve('/%2e%2e/README.md') === null, 'router rejects encoded traversal');
$check($router->resolve('/index.php') === null, 'router rejects direct PHP requests');

$resolver = new \TistaPHP\Support\PartialResolver(dirname(__DIR__) . '/public');
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__) . '/public/docs/index.php';
$check($resolver->resolve('partials', 'header') === realpath(dirname(__DIR__) . '/public/partials/header.php'), 'partial resolver searches parent directories');
$check($throws(static fn () => $resolver->resolve('partials', '../header', 'partials'), InvalidArgumentException::class), 'partial resolver rejects traversal');
$check($throws(static fn () => $resolver->resolve('partials', 'missing', 'partials'), \TistaPHP\Support\PartialNotFoundException::class), 'explicit missing partial throws typed exception');
$temporaryPage = dirname(__DIR__) . '/public/__framework_test_page_' . bin2hex(random_bytes(4));
mkdir($temporaryPage, 0755, true);
$_SERVER['SCRIPT_FILENAME'] = $temporaryPage . '/index.php';
$generatedPartial = $resolver->resolve('partials', 'generated');
$check(is_file($generatedPartial) && str_contains((string) file_get_contents($generatedPartial), 'APP_BOOTSTRAPPED'), 'implicit partial is safely auto-created in caller directory');
unlink($generatedPartial);
rmdir(dirname($generatedPartial));
rmdir($temporaryPage);
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__) . '/public/index.php';

$auth = new \TistaPHP\Auth\Auth(tistaDatabase(), [
    'table' => 'auth_users',
    'columns' => [
        'id' => 'uid', 'name' => 'full', 'username' => 'login',
        'password' => 'pass_hash', 'role' => 'level', 'status' => 'enabled',
    ],
    'rate_limit' => ['attempts' => 3, 'window_seconds' => 60],
]);
$pdo->exec('CREATE TABLE auth_users (uid INTEGER PRIMARY KEY, full TEXT, login TEXT, pass_hash TEXT, level TEXT, enabled INTEGER)');
$hash = password_hash('correct horse battery staple', PASSWORD_DEFAULT);
$statement = $pdo->prepare('INSERT INTO auth_users VALUES (?, ?, ?, ?, ?, ?)');
$statement->execute([7, 'Admin User', 'admin', $hash, 'admin', 1]);
$statement->execute([8, 'Disabled User', 'disabled', $hash, 'admin', 0]);
$oldSessionId = session_id();
$check($auth->attempt('admin', 'correct horse battery staple'), 'Auth accepts valid configured user');
$check(session_id() !== $oldSessionId, 'Auth regenerates session ID after login');
$check($auth->hasLogin() && $auth->hasRole('admin') && $auth->id() === 7, 'Auth exposes logged-in status, role, and ID');
$check(!array_key_exists('pass_hash', $auth->user() ?? []), 'Auth user output omits password hash');
$check(!$auth->attempt('admin', 'wrong') && !$auth->attempt('disabled', 'correct horse battery staple'), 'Auth rejects invalid passwords and disabled accounts');
$auth->logout();
$check(!$auth->hasLogin() && $auth->role() === null, 'Auth logout invalidates login state');
$missingAuth = new \TistaPHP\Auth\Auth(tistaDatabase(), [
    'table' => 'missing_auth_table',
    'columns' => [
        'id' => 'id', 'username' => 'username', 'password' => 'password',
        'role' => 'role', 'status' => 'status',
    ],
]);
$check($throws(static fn () => $missingAuth->attempt('any', 'password'), \TistaPHP\Auth\AuthException::class), 'Auth distinguishes missing schema from bad credentials');
foreach (['admin', 'disabled', 'any'] as $username) {
    $rateFile = dirname(__DIR__) . '/storage/cache/auth-rate/' .
        hash('sha256', '127.0.0.1' . "\0" . $username) . '.json';
    if (is_file($rateFile)) {
        unlink($rateFile);
    }
}
$rateDirectory = dirname(__DIR__) . '/storage/cache/auth-rate';
if (is_dir($rateDirectory)) {
    @rmdir($rateDirectory);
}

$projectRoot = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'tista-cli-' . bin2hex(random_bytes(6));
mkdir($projectRoot . '/public', 0755, true);
mkdir($projectRoot . '/database/migrations', 0755, true);
mkdir($projectRoot . '/database/seeders', 0755, true);
mkdir($projectRoot . '/config', 0755, true);
mkdir($projectRoot . '/Bootstrap', 0755, true);
file_put_contents($projectRoot . '/composer.json', '{"name":"test/tista-project"}');
file_put_contents($projectRoot . '/Bootstrap/bootstrap.php', '<?php');
file_put_contents(
    $projectRoot . '/config/database.php',
    "<?php return ['default' => 'sqlite', 'connections' => ['sqlite' => ['driver' => 'sqlite', 'database' => getenv('TISTA_TEST_DB')]]];"
);
$databasePath = $projectRoot . '/test.sqlite';
putenv('TISTA_TEST_DB=' . $databasePath);
file_put_contents(
    $projectRoot . '/database/migrations/20260101000000_create_records.php',
    "<?php return new class { public function up(PDO \$pdo): void { \$pdo->exec('CREATE TABLE records (id INTEGER PRIMARY KEY, value TEXT)'); } public function down(PDO \$pdo): void { \$pdo->exec('DROP TABLE records'); } };"
);
file_put_contents(
    $projectRoot . '/database/migrations/20260102000000_create_legacy_items_table.php',
    <<<'PHP'
<?php
return new class extends \TistaPHP\Database\Migration {
    public function up(\TistaPHP\Database\Schema $schema): void
    {
        $schema->create('legacy_items', static function (\TistaPHP\Database\Blueprint $table): void {
            $table->id();
        });
    }

    public function down(\TistaPHP\Database\Schema $schema): void
    {
        $schema->dropIfExists('legacy_items');
    }
};
PHP
);
$usersMigration = dirname(__DIR__) . '/database/migrations/20261227000000_create_users_table.php';
copy($usersMigration, $projectRoot . '/database/migrations/20261227000000_create_users_table.php');
$userSeeder = dirname(__DIR__) . '/database/seeders/UserSeeder.php';
copy($userSeeder, $projectRoot . '/database/seeders/UserSeeder.php');
$seedTemplate = (string) file_get_contents(dirname(__DIR__) . '/.env.example');
$check(!str_contains($seedTemplate, 'TISTA_SEED_USER_'), '.env.example contains no seeder data');
$check(str_contains((string) file_get_contents($userSeeder), '// $this->createUser(['),
    'bundled UserSeeder documents user seeding as a commented PHP example');
$cli = new \App\Console\Artisan($projectRoot);
$runCli = static function (array $arguments) use ($cli): array {
    ob_start();
    $status = $cli->run($arguments);
    return [$status, (string) ob_get_clean()];
};
[$pageStatus, $pageOutput] = $runCli(['artisan', 'create:page', 'nested/page', '--layout', '--static']);
$generatedPage = $projectRoot . '/public/nested/page/index.php';
$generatedSource = (string) file_get_contents($generatedPage);
$check($pageStatus === 0 && str_contains($pageOutput, 'URL: /nested/page'), 'CLI page generator creates nested layout');
$check(str_contains($generatedSource, "dirname(__DIR__, 3)") &&
    str_contains($generatedSource, "'/Bootstrap/bootstrap.php'") &&
    str_contains($generatedSource, "getContent('nested/page/content', 'page')"), 'generated page uses correct bootstrap and content resolver paths');
$generatedHeader = (string) file_get_contents($projectRoot . '/public/nested/page/partials/header.php');
$check(str_contains($generatedHeader, 'assets/css/style.css') &&
    is_dir($projectRoot . '/public/nested/page/assets/images'), 'static scaffold provides assets and images directory');
[$conflictStatus] = $runCli(['artisan', 'create:page', 'nested/page']);
$check($conflictStatus !== 0, 'CLI page generator never overwrites existing pages');
[$traversalStatus] = $runCli(['artisan', 'create:page', '../outside']);
$check($traversalStatus !== 0 && !file_exists($projectRoot . '/outside'), 'CLI page generator rejects traversal');
[$controllerStatus, $controllerOutput] = $runCli(['artisan', 'create:controller', 'UserController', '--resource']);
$controllerSource = (string) file_get_contents($projectRoot . '/app/Controllers/UserController.php');
$check($controllerStatus === 0 && str_contains($controllerOutput, 'App\\Controllers\\UserController') &&
    str_contains($controllerSource, 'extends Controller') &&
    str_contains($controllerSource, 'function destroy()'), 'CLI generates optional resource controller');
[$modelStatus, $modelOutput] = $runCli(['artisan', 'create:model', 'User']);
$check($modelStatus === 0 && str_contains($modelOutput, 'App\\Models\\User') &&
    token_get_all((string) file_get_contents($projectRoot . '/app/Models/User.php'), TOKEN_PARSE) !== [],
    'CLI generates a syntactically valid plain model');
[$migrationGenerationStatus, $migrationGenerationOutput] =
    $runCli(['artisan', 'create:migration', 'create_comments_table']);
$generatedMigrations = glob($projectRoot . '/database/migrations/*_create_comments_table.php') ?: [];
$check($migrationGenerationStatus === 0 && count($generatedMigrations) === 1 &&
    str_contains((string) file_get_contents($generatedMigrations[0]), 'return new class extends Migration') &&
    str_contains((string) file_get_contents($generatedMigrations[0]), 'function up(): void') &&
    str_contains((string) file_get_contents($generatedMigrations[0]), "\$this->schema->create('comments'"),
    'CLI generates a timestamped driver-independent schema migration');
[$seederGenerationStatus] = $runCli(['artisan', 'create:seeder', 'ExampleSeeder']);
$generatedSeederSource = (string) file_get_contents($projectRoot . '/database/seeders/ExampleSeeder.php');
$check($seederGenerationStatus === 0 && str_contains($generatedSeederSource, 'class ExampleSeeder extends Seeder') &&
    str_contains($generatedSeederSource, 'function run(): void') &&
    !str_contains($generatedSeederSource, 'run(PDO'),
    'CLI generates a named seeder');
[$seedStatus, $seedOutput] = $runCli(['artisan', 'db:seed', 'ExampleSeeder']);
$check($seedStatus === 0 && str_contains($seedOutput, 'Seeded: ExampleSeeder'), 'CLI runs only the named seeder');
[$defaultSeedStatus] = $runCli(['artisan', 'db:seed']);
$check($defaultSeedStatus !== 0, 'CLI does not silently run seeders when DatabaseSeeder is missing');
[$extraArgumentStatus] = $runCli(['artisan', 'migrate', '--all']);
$check($extraArgumentStatus !== 0, 'CLI rejects unsupported migration arguments');
$composerManifestBeforeAdmin = (string) file_get_contents($projectRoot . '/composer.json');
[$adminInstallStatus] = $runCli(['artisan', 'install:admin']);
$check($adminInstallStatus !== 0 &&
    file_get_contents($projectRoot . '/composer.json') === $composerManifestBeforeAdmin &&
    !file_exists($projectRoot . '/storage/modules/admin.json'),
    'unavailable Admin package leaves Composer and project files unchanged');

[$pendingStatusCode, $pendingStatusOutput] = $runCli(['artisan', 'migrate:status']);
$migrationPdo = new PDO('sqlite:' . $databasePath);
$historyBeforeMigrate = $migrationPdo->query(
    "SELECT name FROM sqlite_master WHERE type='table' AND name='tista_migrations'"
)->fetchColumn();
$check($pendingStatusCode === 0 && str_contains($pendingStatusOutput, 'Pending') &&
    $historyBeforeMigrate === false,
    'migration status reports pending files without creating the history table');
$migrationPdo = null;

[$migrationStatus, $migrationOutput] = $runCli(['artisan', 'migrate']);
$migrationPdo = new PDO('sqlite:' . $databasePath);
$userColumns = $migrationPdo->query('PRAGMA table_info(users)')->fetchAll(PDO::FETCH_COLUMN, 1);
$historyAfterMigrate = $migrationPdo->query(
    "SELECT name FROM sqlite_master WHERE type='table' AND name='tista_migrations'"
)->fetchColumn();
$commentsTable = $migrationPdo->query(
    "SELECT name FROM sqlite_master WHERE type='table' AND name='comments'"
)->fetchColumn();
$legacyItemsTable = $migrationPdo->query(
    "SELECT name FROM sqlite_master WHERE type='table' AND name='legacy_items'"
)->fetchColumn();
$check($migrationStatus === 0 && str_contains($migrationOutput, 'Migrated:') &&
    in_array('username', $userColumns, true) && in_array('password', $userColumns, true) &&
    $historyAfterMigrate === 'tista_migrations' && $commentsTable === 'comments' &&
    $legacyItemsTable === 'legacy_items',
    'default migrations create users and migration history tables');
$databaseSeeder = dirname(__DIR__) . '/database/seeders/DatabaseSeeder.php';
copy($databaseSeeder, $projectRoot . '/database/seeders/DatabaseSeeder.php');
[$userSeedStatus, $userSeedOutput] = $runCli(['artisan', 'db:seed']);
$check($userSeedStatus === 0 && str_contains($userSeedOutput, 'Seeded: DatabaseSeeder') &&
    (int) $migrationPdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0,
    'DatabaseSeeder does not create a default user');
[$userSeederStatus, $userSeederOutput] = $runCli(['artisan', 'db:seed', 'UserSeeder']);
$check($userSeederStatus === 0 && str_contains($userSeederOutput, 'Seeded: UserSeeder') &&
    (int) $migrationPdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0,
    'UserSeeder does not seed unless its commented example is explicitly enabled');
$userSeedHelper = new class($migrationPdo) extends \TistaPHP\Database\Seeder {
    public function run(): void {}

    public function seedUser(array $user): void
    {
        $this->createUser($user);
    }
};
$seedPassword = 'test-seed-' . bin2hex(random_bytes(12));
$userSeedHelper->seedUser([
    'name' => 'Migration Test User',
    'username' => 'migration-user',
    'email' => 'migration-user@example.test',
    'password' => $seedPassword,
    'role' => 'admin',
]);
$seededUser = $migrationPdo->query(
    "SELECT name, username, email, password, role, status FROM users WHERE username = 'migration-user'"
)->fetch(PDO::FETCH_ASSOC);
$check(is_array($seededUser) && $seededUser['name'] === 'Migration Test User' &&
    $seededUser['role'] === 'admin' && (int) $seededUser['status'] === 1 &&
    password_verify($seedPassword, $seededUser['password']),
    'createUser helper validates and stores only a password hash');
$check($throws(static fn () => $userSeedHelper->seedUser([
    'name' => 'Duplicate User',
    'username' => 'migration-user',
    'email' => 'duplicate@example.test',
    'password' => $seedPassword,
]), \RuntimeException::class),
    'createUser helper prevents duplicate user creation');
$userSeedHelper = null;
$migrationPdo = null;
[$statusCode, $statusOutput] = $runCli(['artisan', 'migrate:status']);
$check($statusCode === 0 && str_contains($statusOutput, 'Applied'), 'migration status lists applied migration');
[$rerunCode, $rerunOutput] = $runCli(['artisan', 'migrate']);
$check($rerunCode === 0 && str_contains($rerunOutput, 'up to date'), 'migration runner skips applied migrations');
[$rollbackCode, $rollbackOutput] = $runCli(['artisan', 'migrate:rollback']);
$check($rollbackCode === 0 && str_contains($rollbackOutput, 'Rolled back'), 'migration rollback reverses last batch');
$migrationPdo = new PDO('sqlite:' . $databasePath);
$check($migrationPdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='records'")->fetchColumn() === false, 'migration rollback invokes migration down method');
$check($migrationPdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'")->fetchColumn() === false,
    'default users migration rolls back its table');
$check($migrationPdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='comments'")->fetchColumn() === false,
    'generated schema migration rolls back its table');
$check($migrationPdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='legacy_items'")->fetchColumn() === false,
    'legacy Schema-argument migrations remain compatible');
$check((int) $migrationPdo->query('SELECT COUNT(*) FROM tista_migrations')->fetchColumn() === 0,
    'migration rollback removes history only for successfully reversed migrations');
$migrationPdo = null;
mkdir($projectRoot . '/storage/cache/nested', 0755, true);
file_put_contents($projectRoot . '/storage/cache/generated.cache', 'generated');
file_put_contents($projectRoot . '/storage/cache/.gitkeep', '');
file_put_contents($projectRoot . '/storage/cache/nested/user.cache', 'user');
[$clearStatus] = $runCli(['artisan', 'optimize:clear']);
$check($clearStatus === 0 && !file_exists($projectRoot . '/storage/cache/generated.cache') &&
    is_file($projectRoot . '/storage/cache/.gitkeep') && is_file($projectRoot . '/storage/cache/nested/user.cache'),
    'CLI clears only direct framework cache files');

putenv('TISTA_TEST_DB');
$removeTree($projectRoot);

echo "\nTests: {$tests}, Failures: " . count($failures) . "\n";
$output = ob_get_clean();
echo $output;
exit($failures === [] ? 0 : 1);
