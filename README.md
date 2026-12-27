# Tista PHP

[English](./README.md) | [বাংলা](./README-BN.md)

Tista PHP is a lightweight PHP 8.4+ starter framework with folder-based pages, native PHP functions, PDO database helpers, an optional Query Builder, and an Artisan CLI. It is not a Laravel replacement or a full MVC/ORM stack. It provides a small foundation and lets each developer choose the architecture that fits the application.

The framework core is a separate Composer package: [`tista-php/framework-core`](https://packagist.org/packages/tista-php/framework-core), published on Packagist as stable `v0.1.0`. The complete starter application package is `dayal/tistaphp`; after the repository is submitted to Packagist and a stable Git tag is published, it can be installed with `composer create-project`.

## Philosophy: Why Tista PHP

- **Use PHP directly:** A simple page does not require a controller, route registration, or container. `public/about/index.php` is the `/about` page.
- **Function-first, OOP optional:** Use global helpers for quick work, and add Controllers, Models, Services, or other classes when useful.
- **No mandatory ORM:** Choose PDO helpers or the fluent Query Builder. The Query Builder builds SQL; it is not an ORM.
- **Small and explicit surface area:** The framework provides routing, database, session/auth helpers, reusable partials, and scaffolding while keeping control in the application.
- **Secure defaults:** Prepared statements, identifier validation, output escaping, CSRF helpers, session hardening, and page-path traversal protection.
- **Separate core and application:** The Composer core package lives in `vendor/`. The application repository does not need a copied framework source tree or a local path repository.

## Features at a glance

- Folder-based clean URLs: the last directory's `index.php` is the page entry point.
- One canonical application bootstrap in `Bootstrap/bootstrap.php`.
- Environment configuration through `.env`.
- MySQL/MariaDB (`pdo_mysql`) and SQLite (`pdo_sqlite`) support.
- Prepared-statement database helpers and an optional Laravel-inspired fluent Query Builder.
- Timestamped migrations, a driver-independent basic schema builder, and named seeders.
- Session-backed authentication helpers with configurable user table/column mapping.
- HTML escaping, URL/asset generation, redirects, request input, CSRF, and reusable partial helpers.
- CLI scaffolding for Pages, Controllers, Models, Migrations, and Seeders.
- Apache rewrite rules, an Nginx example, and a PHP development-server router.

This starter does not include a full router/controller dispatcher, ORM, authorization policy engine, automatic validation, flash-message API, or Admin Panel. Controller and Model scaffolds only create classes; they do not connect controller methods to URLs.

## Requirements

- PHP `^8.4`
- Composer 2
- `pdo_mysql` (MySQL/MariaDB) or `pdo_sqlite` (SQLite)
- PHP CLI for local development; Apache or Nginx with PHP-FPM for production

The core package itself requires PHP `^8.4`. The application uses `vlucas/phpdotenv`.

## Install and run

### Starter application from Packagist

After the repository is submitted to Packagist and a stable release/tag is published:

```bash
composer create-project dayal/tistaphp my-app
cd my-app
composer install
php artisan serve
```

`composer create-project` installs dependencies the first time. The subsequent `composer install` confirms the lockfile and usually makes no changes. To use a database, copy `.env.example` to `.env`, enter database credentials, and run `php artisan migrate`. Without a stable Git tag, Packagist may not resolve a stable package version.

### Starter application from GitHub

Use Git clone before Packagist submission or if you prefer a local clone:

```bash
git clone https://github.com/Dayal574/tista-php.git
cd tista-php
composer install
```

Copy `.env.example` to `.env`.

PowerShell:

```powershell
Copy-Item .env.example .env
```

macOS/Linux:

```bash
cp .env.example .env
```

Set the database settings in `.env`. For MySQL, create an empty database/schema first. For SQLite, use:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Run migrations and start the development server:

```bash
php artisan migrate
php artisan serve
```

The server runs at `http://127.0.0.1:8000`. The `serve` command does not accept host or port arguments; it is for development, not production.

### Install only the Composer core package

To add the core package to another Composer project:

```bash
composer require tista-php/framework-core
```

This command installs only the framework core; it does not create the starter application, `Bootstrap/bootstrap.php`, app configuration, or Artisan CLI. Global helpers are available through Composer autoloading, but to use the DB facade the application must pass a configured `TistaPHP\Database\Database` instance to `TistaPHP\Database\DB::setDatabase()`. Clone this repository if you need a ready-to-run starter.

## Configuration

### `.env`

The project's `.env` file is not committed to Git. `.env.example` contains sample local-development values:

```dotenv
APP_NAME="Tista PHP"
APP_URL=http://127.0.0.1:8000
APP_ENV=local
APP_DEBUG=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tista
DB_USERNAME=root
DB_PASSWORD=

SESSION_SECURE_COOKIE=false
```

In production, use `APP_DEBUG=false`, the real HTTPS `APP_URL`, strong database credentials, and `SESSION_SECURE_COOKIE=true` for an HTTPS site. Keep secrets in `.env`, not in source control.

### Configuration files and keys

- `config/app.php`: `name`, `url`, `env`, `debug`, `timezone`, and `asset_url`. These values come from `APP_NAME`, `APP_URL`, `APP_ENV`, `APP_DEBUG`, `APP_TIMEZONE`, and `ASSET_URL`, respectively.
- `config/database.php`: the `default` connection and `connections.mysql` / `connections.sqlite`. `DB_CONNECTION` selects the default driver.
- `config/auth.php`: authentication table, column mapping, and rate limit.
- `config/modules.php`: optional module installation metadata; currently, `storage/modules/admin.json` indicates Admin status.

MySQL is the default driver. The main `.env` keys are `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`. For SQLite, `DB_DATABASE` is the SQLite file path. The framework creates a database connection on the first database operation; loading the bootstrap alone does not open one.

The bootstrap stores configuration in `$GLOBALS['TISTA_CONFIG']`. Read values with dot notation, for example `config('database.default')`.

## Project structure

```text
tista-php/
├── Bootstrap/
│   └── bootstrap.php
├── app/
│   ├── Console/
│   │   ├── Artisan.php
│   │   └── dev-router.php
│   ├── Controllers/
│   │   └── Controller.php
│   ├── Helpers/
│   │   └── functions.php
│   ├── Models/
│   └── Services/
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── database.php
│   └── modules.php
├── database/
│   ├── migrations/
│   │   ├── 20261227000000_create_users_table.php
│   │   └── 20261227190636_create_posts_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── UserSeeder.php
├── deploy/
│   └── nginx.conf.example
├── public/
│   ├── index.php
│   ├── .htaccess
│   ├── about/
│   │   └── index.php
│   ├── docs/
│   │   └── index.php
│   ├── partials/
│   │   ├── header.php
│   │   └── footer.php
│   └── assets/
│       ├── css/site.css
│       └── js/site.js
├── storage/
│   ├── cache/
│   ├── logs/
│   ├── modules/
│   └── sessions/
├── tests/
│   └── run.php
├── vendor/
│   └── tista-php/
│       └── framework-core/  # Composer-managed; do not edit
├── .env.example
├── artisan
├── composer.json
└── composer.lock
```

### Folder responsibilities

- `Bootstrap/`: the canonical application bootstrap. It prepares Composer autoloading, `.env`, configuration, the database facade, the error handler, and the PHP session.
- `app/Console/`: the application-owned Artisan implementation and PHP built-in development-server router. Help/scaffolding commands work even before the framework core is installed.
- `app/Controllers/`: optional application controllers. `Controller.php` is an empty abstract base; it does not add routing or controller dispatch.
- `app/Models/`: a place for optional plain PHP model classes. There is no ORM/Active Record.
- `app/Services/`: a place for application-specific service classes.
- `app/Helpers/`: a place for application-specific helper functions. `app/Helpers/functions.php` is in Composer's autoload `files` list.
- `config/`: application, database, auth, and optional module configuration.
- `database/migrations/`: timestamped schema migrations.
- `database/seeders/`: seeders for inserting database data.
- `public/`: the only web document root. Page entry points, CSS, JavaScript, images, and included reusable PHP templates live here.
- `storage/cache/`: authentication rate-limit state and framework cache. `optimize:clear` removes direct cache files from this directory.
- `storage/logs/`, `storage/sessions/`: reserved directories for runtime data. PHP's default session storage path is not changed; the current error handler uses PHP's `error_log()`.
- `storage/modules/`: optional module metadata; an Admin manifest makes `config/modules.php` report Admin as installed.
- `vendor/`: Composer-managed dependencies. Do not edit `vendor/tista-php/framework-core` by hand; its source lives in a separate package/repository.
- `deploy/`: a production Nginx configuration example.
- `tests/`: the SQLite integration test suite.

## Bootstrap and page routing

Require the canonical bootstrap before using framework helpers on a page. For the root page:

```php
<?php
require_once dirname(__DIR__) . '/Bootstrap/bootstrap.php';
```

For a nested page such as `public/about/index.php`:

```php
<?php
require_once dirname(__DIR__, 2) . '/Bootstrap/bootstrap.php';
```

URL mapping:

- `/` → `public/index.php`
- `/about` → `public/about/index.php`
- `/admin/users` → `public/admin/users/index.php`

Place an `index.php` in each page directory. No route/controller registry is required. The built-in server started with `php artisan serve` uses `app/Console/dev-router.php`; Apache rewrite rules are in `public/.htaccess`, and the Nginx example is `deploy/nginx.conf.example`. The production web-server document root must be `public/`. Do not expose `app/`, `Bootstrap/`, `config/`, `database/`, `storage/`, `.env`, or `vendor/`.

Direct `.php` requests and direct web access to `partials/`, `components/`, and `content/` directories are blocked by server rules. These files are included from pages; they are not direct endpoints.

## Pages, layouts, and reusable templates

Scaffold pages with:

```bash
php artisan create:page about
php artisan create:page admin/users --layout --static
```

`--layout` and `--static` can be used separately or together. `--layout` creates page-specific `partials/`, `components/`, and `content/` templates; `--static` creates page-specific CSS/JS and `assets/images/`. Write page paths in URL style with forward slashes, such as `admin/users`. Traversal, encoded paths, symbolic links, and overwriting existing files are rejected.

Use the global layout from a page:

```php
<?php
require_once dirname(__DIR__, 2) . '/Bootstrap/bootstrap.php';

$user = getRow('users', ['id' => 10]);
getHeader(); // Searches parent folders if public/about/partials/header.php is absent.
?>
<main>
    <h1><?= e($user['name'] ?? 'Guest') ?></h1>
</main>
<?php getFooter(); ?>
```

An explicit directory passed to a reusable helper is relative to `public/` and should name the folder containing the template. For example, `getHeader('partials')` includes `public/partials/header.php`, while `getComponent('about/components', 'alert')` includes `public/about/components/alert.php`. Without a directory argument, the resolver searches from the current page directory up to the public root; if no file is found, it creates the missing reusable PHP file in the current page directory. With an explicit directory, a missing file throws an exception and is not auto-created. The included file emits its own output.

## Global helper API

Core global helpers are available after Composer autoloading and the canonical bootstrap. Core helper functions are guarded with `function_exists()`. Put application-specific helpers in `app/Helpers/functions.php`.

### Configuration, environment, output, and URLs

- `config(string $key, mixed $default = null): mixed` — reads a dot-notation key from `$GLOBALS['TISTA_CONFIG']`; returns `$default` if the key is missing. Example: `config('app.name', 'My App')`.
- `env(string $key, mixed $default = null): mixed` — looks for an environment value in `$_ENV`, then `$_SERVER`, then `getenv()`; returns the default if missing.
- `e(mixed $value): string` — escapes HTML text or quoted HTML attributes with `htmlspecialchars`. Accepts scalars, `Stringable`, or `null`; arrays/objects throw `InvalidArgumentException`. It is not an API for escaping JavaScript, CSS, URLs, or SQL.
- `url(string $path = ''): string` — joins a relative path to `app.url`. An empty path returns the app base URL (or `/` if unavailable). External URLs, traversal, and invalid control characters are rejected.
- `asset(string $path): string` — builds a static asset URL. Uses `app.asset_url` as a prefix when configured, otherwise uses `url()`; empty, external, and traversal paths are rejected.
- `redirect(string $to, int $status = 302): never` — sends a `Location` header and ends execution. Allowed statuses are `300`, `301`, `302`, `303`, `307`, and `308`; an absolute URL must use the same scheme/host/port as configured `app.url`.

### Request, old input, and CSRF

- `requestMethod(): string` — returns the uppercase HTTP method; returns `GET` if the method is missing or invalid.
- `requestPath(): string` — returns the current request path with a leading `/` and without the query string.
- `input(string $key, mixed $default = null): mixed` — checks `$_POST` first, then `$_GET`; returns the default if missing. It does not validate or filter input.
- `old(string $key, mixed $default = null): mixed` — reads prior input from `$_SESSION['_old_input']`. For keys containing `password`, `secret`, `token`, or `authorization`, it returns the default instead of a stored value. The application is responsible for storing old input in the session.
- `csrfToken(): string` — creates or returns a random CSRF token in the active session. Throws `RuntimeException` if the session is not active.
- `csrfField(): string` — creates an escaped hidden input named `_token`.
- `verifyCsrf(?string $token = null): bool` — constant-time compares the supplied token, or a string POST `_token`, with the session token. It does not block a request by itself; check its result in state-changing actions.

Form example:

```php
<form method="post">
    <?= csrfField() ?>
    <button type="submit">Save</button>
</form>
```

POST handler:

```php
if (requestMethod() === 'POST' && !verifyCsrf()) {
    http_response_code(419);
    exit('Invalid CSRF token.');
}
```

### Partials, components, and content

- `tistaPartial(string $type, string $name, ?string $directory = null): void` — `$type` must be `partials`, `components`, or `content`; `$name` is the filename without `.php`. When supplied, `$directory` is a template folder relative to `public/`.
- `getHeader(?string $directory = null): void` — includes `partials/header.php`.
- `getFooter(?string $directory = null): void` — includes `partials/footer.php`.
- `getSidebar(?string $directory = null): void` — includes `partials/sidebar.php`.
- `getPartial(string $directory, string $name): void` — includes `partials/<name>.php` from the specified directory.
- `getComponent(string $directory, string $name): void` — includes `components/<name>.php` from the specified directory.
- `getContent(string $directory, string $name): void` — includes `content/<name>.php` from the specified directory.

Examples:

```php
getHeader('partials');                          // public/partials/header.php
getComponent('about/components', 'alert');      // public/about/components/alert.php
getContent('about/content', 'article');         // public/about/content/article.php
```

Directory/name validation and public-root containment checks prevent path traversal.

### Database function helpers

`$where` is generally an associative array such as `['column' => value]`; multiple entries are joined as `AND` equality conditions. This format cannot express `null`, OR, ranges, or joins; use the Query Builder for those.

- `tistaDatabase(): TistaPHP\Database\Database` — returns the lazy database manager; usually an internal/bootstrap helper.
- `tistaIdentifier(string $identifier): string` — validates and quotes a simple SQL identifier; a low-level helper that applications generally should not call directly.
- `insert(string $table, array $data): int|string` — inserts a row; rejects empty data and returns `lastInsertId()`.
- `update(string $table, array $data, array $where): int` — updates matching rows and returns the affected row count. Rejects empty data or an empty `$where`.
- `tistaWhere(array $where): array` — low-level helper that returns `[SQL condition, positional bindings]`.
- `delete(string $table, int|string|array $where): int` — a scalar deletes by `id`; an array uses equality conditions. Rejects an empty array.
- `getRow(string $table, array $where, array $options = []): ?array` — returns the first matching associative row or `null`; always applies `LIMIT 1`. An empty `$where` may return the first row. `$options['orderBy']` accepts `column`, `column ASC`, or `column DESC`.
- `getAll(string $table, array $where = [], array $options = []): array` — returns matching associative rows; an empty `where` means all rows. `orderBy` uses the same format; `limit` must be a non-negative integer.
- `getValue(string $table, string $column, array $where): mixed` — returns a column value from the first matching row; returns `null` if the row/column is missing.
- `countRows(string $table, array $where = []): int` — counts matching rows; an empty `where` counts the whole table.
- `exists(string $table, array $where): bool` — checks for a matching row; an empty `$where` checks whether the table has any rows.
- `dbquery(string $sql, array $params = []): PDOStatement` — executes prepared SQL and returns the statement. Supply an ordered list for positional `?` placeholders or associative bindings for named `:name` placeholders; the colon in a named key is optional.
- `dbtransaction(callable $callback): mixed` — runs a transaction and passes the PDO connection to the callback; rolls back and rethrows if the callback throws.

Example:

```php
$postId = insert('posts', ['name' => 'First post']);
update('posts', ['name' => 'Updated post'], ['id' => $postId]);
$post = getRow('posts', ['id' => $postId]);
$posts = getAll('posts', [], ['orderBy' => 'id DESC', 'limit' => 10]);
$count = countRows('posts');
$rows = dbquery('SELECT id, name FROM posts WHERE id = ?', [$postId])->fetchAll();
$named = dbquery('SELECT id FROM posts WHERE name = :name', ['name' => 'First post'])->fetchAll();
```

Empty conditions are forbidden for `update()` and `delete()` to prevent accidentally changing an entire table. Query helpers parameterize SQL values and strictly validate table/column identifiers. The SQL string passed to `dbquery()` must be trusted application code.

## Database facade and Query Builder

The canonical bootstrap exposes a global `DB` alias in the starter application:

```php
$posts = DB::table('posts')
    ->select('id', 'name')
    ->where('id', '>', 10)
    ->orderBy('id', 'DESC')
    ->limit(20)
    ->get();
```

`DB::table()` returns a mutable, chainable `TistaPHP\Database\QueryBuilder`. Query values are bound to prepared statements; table/column identifiers are validated and quoted for the active driver.

### `DB` facade methods

- `DB::table(string $table): QueryBuilder` — returns a query builder for a table. Accepts table aliases such as `users as u`, but writes through an aliased builder are not allowed.
- `DB::connection(?string $name = null): PDO` — returns a configured connection, usually the default connection.
- `DB::beginTransaction(): bool`, `DB::commit(): bool`, `DB::rollBack(): bool` — manual PDO transaction control.
- `DB::transaction(callable $callback): mixed` — passes PDO to the callback, returns its successful result, and rolls back/rethrows on exception.
- `DB::raw(string $sql, array $bindings = []): QueryExpression` — creates a trusted SQL expression. `$bindings` is a positional list; bind expression values with `?`. Do not concatenate user input into SQL fragments.
- `DB::setDatabase(Database $database): void` — initializes the facade; the starter bootstrap calls it. A core-only installation must call it from its own bootstrap.

### Query Builder: selection and conditions

- `select(string|QueryExpression ...$columns): self` — requires at least one column and replaces the previous selection. Supports `id`, `users.id`, `*`, and `name AS display_name`.
- `addSelect(string|QueryExpression ...$columns): self` — adds columns/expressions to the selection.
- `distinct(): self` — returns distinct results.
- `where(string|callable $column, mixed $operator = null, mixed $value = null): self` — two arguments support `where('active', 1)`; three support `where('age', '>=', 18)`. Supported operators: `=`, `!=`, `<>`, `<`, `<=`, `>`, `>=`, `LIKE`, `NOT LIKE`. A `null` equality value becomes `IS NULL`/`IS NOT NULL`.
- `orWhere(string|callable $column, mixed $operator = null, mixed $value = null): self` — accepts the same parameters/conditions and joins them with `OR`.
- `where(callable $nested): self` / `orWhere(callable $nested): self` — creates a parenthesized condition group using a nested builder in the callback.
- `whereIn(string $column, array $values): self`, `whereNotIn(string $column, array $values): self` — matches a list. An empty `whereIn` list matches no rows; an empty `whereNotIn` list may match every row.
- `whereNull(string $column): self`, `whereNotNull(string $column): self` — null checks.
- `whereBetween(string $column, mixed $min, mixed $max): self`, `whereNotBetween(string $column, mixed $min, mixed $max): self` — inclusive range and its inverse.
- `whereDate(string $column, string $operator, mixed $value): self` — compares the `DATE(...)` portion of a column; operators: `=`, `!=`, `<>`, `<`, `<=`, `>`, `>=`.

Nested condition example:

```php
$users = DB::table('users')
    ->where('status', 1)
    ->where(static function ($query): void {
        $query->where('role', 'admin')
            ->orWhere('role', 'editor');
    })
    ->get();
```

### Query Builder: joins, grouping, and sorting

- `join(string $table, string $first, string $operator, string $second): self` — INNER JOIN.
- `leftJoin(string $table, string $first, string $operator, string $second): self` — LEFT JOIN.
- `rightJoin(string $table, string $first, string $operator, string $second): self` — RIGHT JOIN.
- `crossJoin(string $table): self` — CROSS JOIN.
- Join operators: `=`, `!=`, `<>`, `<`, `<=`, `>`, `>=`.
- `orderBy(string $column, string $direction = 'ASC'): self` — direction must be `ASC` or `DESC`.
- `latest(string $column = 'created_at'): self`, `oldest(string $column = 'created_at'): self` — sort DESC/ASC, respectively.
- `groupBy(string ...$columns): self` — group by one or more columns.
- `having(string $column, string $operator, mixed $value): self`, `orHaving(string $column, string $operator, mixed $value): self` — aggregate/group conditions; operators: `=`, `!=`, `<>`, `<`, `<=`, `>`, `>=`, `LIKE`.
- `limit(int $limit): self`, `offset(int $offset): self` — non-negative row limit/offset.
- `take(int $limit): self`, `skip(int $offset): self` — aliases for `limit()`/`offset()`.

### Query Builder: reads and aggregates

- `get(): array` — all matching associative rows.
- `first(): ?array` — the first row or `null`.
- `find(int|string $id): ?array` — finds the first row matching the `id` column.
- `value(string $column): mixed` — one column from the first matching row.
- `pluck(string $column, ?string $key = null): array` — returns only a value list; when `$key` is supplied, returns a `key => value` map.
- `count(string $column = '*'): int` — COUNT.
- `min(string $column): mixed`, `max(string $column): mixed` — MIN/MAX.
- `sum(string $column): int|float|null`, `avg(string $column): int|float|null` — SUM/AVG.
- `exists(): bool`, `doesntExist(): bool` — whether matching results do/do not exist.

### Query Builder: writes

- `insert(array $data): int|string` — inserts one row and returns its last insert ID.
- `insertGetId(array $data): int|string` — same insert behavior and ID return.
- `update(array $data, bool $allowAllRows = false): int` — updates rows and returns the affected row count. Rejects a missing condition by default; deliberately pass `allowAllRows: true` to update the whole table.
- `delete(bool $allowAllRows = false): int` — deletes rows with the same safety rule.
- `increment(string $column, int|float $amount = 1): int`, `decrement(string $column, int|float $amount = 1): int` — numeric updates with a condition; reject a missing condition.

Write examples:

```php
DB::table('posts')->where('id', $postId)->update(['name' => 'Updated']);
DB::table('posts')->where('id', $postId)->increment('views');
DB::table('posts')->where('id', $postId)->delete();
```

Avoid `allowAllRows: true` in ordinary application code. Use raw expressions only for fixed, trusted SQL; bind dynamic values:

```php
$rows = DB::table('posts')
    ->select(DB::raw('COUNT(*) AS total'))
    ->get();

$rows = DB::table('posts')
    ->select(DB::raw('CASE WHEN status = ? THEN 1 ELSE 0 END AS is_active', ['published']))
    ->get();
```

## Migrations and Schema API

The current migrations directory contains example migrations for users and posts. `php artisan migrate` runs pending migrations and creates the `tista_migrations` history table. `migrate:status` only reports status; `migrate:rollback` rolls back the most recently applied batch. Database DDL is not transactional on every driver.

Create a migration:

```bash
php artisan create:migration create_comments_table
```

The scaffold creates a timestamped filename and a Laravel-style anonymous migration class. In the new format, `up(): void` and `down(): void` take no arguments; the runner binds the connection and provides `$this->schema`:

```php
<?php
use TistaPHP\Database\Blueprint;
use TistaPHP\Database\Migration;

return new class extends Migration {
    public function up(): void
    {
        $this->schema->create('comments', static function (Blueprint $table): void {
            $table->id();
            $table->string('body', 1000);
            $table->boolean('approved')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->schema->dropIfExists('comments');
    }
};
```

For compatibility, the runner can also execute older migration objects: it passes `Schema` to parameterized `up()`/`down()` methods on `Migration` subclasses, and PDO to legacy non-`Migration` objects. Use the parameterless `Migration` pattern above for new migrations.

### Schema and Blueprint methods

- `$schema->create(string $table, callable $definition): void` — creates a table with columns defined through a `Blueprint` callback.
- `$schema->drop(string $table): void` — drops a table.
- `$schema->dropIfExists(string $table): void` — drops a table if it exists.
- `$table->id(string $name = 'id'): self` — auto-increment primary key; only one per table.
- `$table->string(string $name, int $length = 255): ColumnDefinition` — VARCHAR; length `1..65535`.
- `$table->text(string $name): ColumnDefinition`
- `$table->integer(string $name): ColumnDefinition`
- `$table->bigInteger(string $name): ColumnDefinition`
- `$table->boolean(string $name): ColumnDefinition`
- `$table->timestamp(string $name): ColumnDefinition`
- `$table->timestamps(): self` — adds nullable `created_at` and `updated_at` timestamps.
- `$column->nullable(): self` — allows NULL.
- `$column->unique(): self` — adds a unique constraint.
- `$column->default(string|int|float|bool|null $value): self` — sets a scalar default.

This schema API generates driver-specific types for MySQL and SQLite. Table/column names must be simple identifiers. There are no helpers for foreign keys, composite indexes, alter-table, or automatic timestamp updates. If you need them, write PDO SQL in your migration and maintain SQL/value safety yourself.

## Seeders

Scaffold a seeder:

```bash
php artisan create:seeder CommentSeeder
```

Extend `TistaPHP\Database\Seeder` and implement `run(): void`. The CLI injects the PDO connection into the constructor; subclasses can access `$this->pdo`. Use prepared statements for raw SQL:

```php
public function run(): void
{
    $statement = $this->pdo->prepare('INSERT INTO posts (name) VALUES (?)');
    $statement->execute(['Seed post']);
}
```

Protected methods on the base `Seeder`:

- `call(string $seederClass): void` — instantiates and runs another `Seeder` subclass.
- `createUser(array $user): void` — adds a user to `users` using `name`, `username`, `email`, `password`, and optional `role`. It validates and checks username/email uniqueness, requires a password of at least 12 characters, and stores a password hash. Duplicates throw an exception; they are not silently skipped.

`php artisan db:seed` runs the default `DatabaseSeeder`; `php artisan db:seed UserSeeder` runs only the named seeder. Bundled `UserSeeder` and `DatabaseSeeder` have sample-user creation code commented out/disabled, so the default seed command does not create a sample account. Never put real credentials in source control.

## Authentication API

`config/auth.php` defines the user table and logical column mapping. The default table is `users`; default logical fields are `id`, `name`, `username`, `password`, `email`, `role`, and `status`. The `status` value must be `1` for login. The default rate limit is 5 attempts per 60 seconds; configure it with `rate_limit.attempts` and `rate_limit.window_seconds`.

Global helpers:

- `tistaAuth(): TistaPHP\Auth\Auth` — lazy auth manager; usually use the wrappers below.
- `authUser(): ?array` — current active user row, excluding the password/hash and known secret/token fields.
- `has_login(): bool` — whether an active user session exists.
- `attempt(string $username, string $password): bool` — verifies username/password; regenerates the session ID on success. Requires an active session.
- `logout(): void` — removes the auth session key and regenerates the session ID.
- `has_role(string $role): bool` — checks whether the current user's role matches.
- `authId(): int|string|null` — the logged-in user ID.
- `authRole(): ?string` — the logged-in user's role.

The bootstrap starts the PHP session and configures cookies with `HttpOnly`, `SameSite=Lax`, strict mode, and `Secure` according to HTTPS. Having login helpers does not automatically protect a page/action. Check `has_login()`/`has_role()` server-side on each protected action and check CSRF on state-changing requests.

```php
if (!has_login()) {
    redirect('/login');
}

if (!has_role('admin')) {
    http_response_code(403);
    exit('Forbidden');
}
```

The Admin Panel requires a separate `tista-php/framework-admin` package/installer. That package and installer contract are currently unavailable; `install:admin` does not complete an installation or change dependencies/project files.

## Artisan CLI

Run `php artisan` or `php artisan --help` to see the command list.

| Command | Description |
| --- | --- |
| `serve` | Starts the PHP development server at `127.0.0.1:8000`; accepts no arguments and is not for production. |
| `create:page <path> [--layout] [--static]` | Scaffolds `public/<path>/index.php`. Accepts one path; `--layout` and `--static` may be combined. |
| `create:controller <name> [--resource]` | Scaffolds an `...Controller` class in `app/Controllers/`. `--resource` adds `index/create/store/show/edit/update/destroy` method stubs. Does not register routes. |
| `create:model <name>` | Scaffolds a plain class in `app/Models/`; does not add an ORM. |
| `create:migration <snake_case_name>` | Scaffolds a timestamped migration in `database/migrations/`; does not execute it. |
| `create:seeder <NameSeeder>` | Scaffolds a seeder in `database/seeders/`; does not run it. |
| `migrate` | Runs all pending migrations and records the batch history. |
| `migrate:status` | Shows Applied/Pending status; does not change the schema. |
| `migrate:rollback` | Reverses the most recently applied migration batch. |
| `db:seed [NameSeeder]` | Runs the named seeder or the default `DatabaseSeeder`. |
| `optimize:clear` | Removes direct framework cache files in `storage/cache/`; does not remove nested directories or `.gitkeep`. |

Help and scaffolding commands work without the framework dependency; database commands require `composer install` and valid database configuration. Scaffolding does not overwrite existing files and rejects path traversal.

## Optional core class API

In addition to global helpers, the Composer package provides a few lightweight classes:

- `new TistaPHP\Application(array $config = [])` — creates a small configuration container from config data.
- `$app->config(string $key, mixed $default = null): mixed` — reads a dot-notation key.
- `$app->withConfig(array $config): self` — recursively merges nested config and returns the same object.
- `$request->method(): string`, `$request->path(): string` — request method/path; `$request` is `new TistaPHP\Http\Request()`.
- `$request->input(string $key, mixed $default = null): mixed` — equivalent to the global `input()` wrapper.
- `$response->status(int $status): never` — sets the HTTP status and ends execution.
- `$response->json(mixed $data, int $status = 200): never` — sends a JSON response header/status/body and ends execution; JSON encoding errors throw exceptions. `$response` is `new TistaPHP\Http\Response()`.

These classes are not part of automatic dependency injection or controller routing; instantiate them when needed. The bootstrap automatically registers `TistaPHP\Support\ErrorHandler`: PHP warnings become exceptions and are written to the error log; when `APP_DEBUG=true`, development error details may be shown, while production hides them.

## Security and production

- Always bind database values. The Query Builder validates identifiers; helper CRUD functions also accept only simple identifiers.
- Write `DB::raw()` and `dbquery()` SQL from trusted sources; never concatenate user input into SQL strings.
- Use `e()` for HTML output. `e()` is not for JavaScript/CSS contexts or SQL.
- Include `csrfField()` in state-changing forms and check the result of `verifyCsrf()` in the handler.
- Unrestricted Query Builder `update()`/`delete()` operations are blocked by default. Pass `allowAllRows: true` only for an intentional whole-table operation.
- In production, set `APP_DEBUG=false`; keep `.env` and `vendor/` inaccessible from the web and use `public/` as the document root.
- There is no authentication middleware; check authorization on every protected action.

## Tests

Run the SQLite integration suite:

```bash
composer test
```

The suite covers database helpers, Query Builder, auth, routing/partials, CLI scaffolding, and the migration lifecycle. Verify MySQL/MariaDB and production web-server configuration separately in the deployment environment.

## Package and project links

- Framework core: [`tista-php/framework-core` on Packagist](https://packagist.org/packages/tista-php/framework-core)
- Core source: [`Dayal574/framework-core` on GitHub](https://github.com/Dayal574/framework-core)
- Starter application: [`Dayal574/tista-php` on GitHub](https://github.com/Dayal574/tista-php)
