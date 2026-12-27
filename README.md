# Tista PHP

A lightweight, function-first PHP starter kit with folder-based routing. Its framework core, `tista-php/framework-core` v0.1.0, is available on Packagist and installed into `vendor/`. The application bootstrap lives at `Bootstrap/bootstrap.php`; the application repository does not need a `core/` source folder. The root `artisan` launcher, CLI implementation, and development router are application-owned files in `app/Console`.

## Installation

### Install from this Git repository with Composer

Composer can use the public GitHub repository directly, without Packagist:

```bash
composer create-project --repository='{"type":"vcs","url":"https://github.com/Dayal574/tista-php"}' --stability=dev tista-php/framework my-project dev-main
cd my-project
Copy-Item .env.example .env
# Configure the database settings in .env; create the MySQL schema first if using MySQL.
php artisan migrate
php artisan serve
```

The application requires `tista-php/framework-core` from Packagist. `composer install` downloads the package into `vendor/`; no local path repository or `core/` directory is needed. If Composer cannot resolve the starter project from GitHub, clone the repository instead:

```bash
git clone https://github.com/Dayal574/tista-php.git my-project
cd my-project
composer install
Copy-Item .env.example .env
```

Configure the database in `.env`, then migrate and start the development server:

```bash
php artisan migrate
php artisan serve
```

Open `http://127.0.0.1:8000`. The built-in server is for local development only. For production, configure Apache or Nginx with `public/` as the document root; examples are in [`deploy/`](deploy/).

### Install the core in another Composer project

To use the framework core in an existing PHP project, run:

```bash
composer require tista-php/framework-core
```

Packagist currently serves stable version `v0.1.0`. This starter application already declares the dependency, so its clone/install flow uses `composer install`.

The full starter project package `tista-php/framework` is not yet published on Packagist. Use the GitHub repository installation instructions above to get the complete application.

## Requirements and configuration

- PHP 8.4 or newer.
- Composer 2.
- PDO with `pdo_mysql` for MySQL/MariaDB, or `pdo_sqlite` for SQLite.
- Apache/Nginx or PHP's built-in server.

Set `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`. MySQL is the default; create the empty `DB_DATABASE` schema in MySQL/MariaDB before migrating. For SQLite, set `DB_CONNECTION=sqlite` and `DB_DATABASE` to the database file path; PDO creates the file. Configuration is in [`config/`](config/).

## Pages and helpers

Only `public/` should be web-accessible. Each URL maps to a directory's `index.php`; for example, `/about` maps to `public/about/index.php`. Create pages with:

```bash
php artisan create:page about --layout --static
```

After loading the canonical bootstrap, global helpers are available:

```php
<?php
require_once dirname(__DIR__) . '/Bootstrap/bootstrap.php';

$user = getRow('users', ['id' => 10]);
?>
<h1><?= e($user['name'] ?? '') ?></h1>
```

Reusable layout helpers include `getHeader()`, `getFooter()`, `getComponent($directory, $name)`, and `getContent($directory, $name)`. Escape untrusted HTML text and quoted attributes with `e()`. For state-changing forms, include `csrfField()` and validate the request with `verifyCsrf()`.

## Database

Function helpers and the optional Query Builder both use the configured PDO connection:

```php
$user = getRow('users', ['id' => 10]);
$rows = dbquery('SELECT id, name FROM users WHERE active = ?', [1])->fetchAll();

$users = DB::table('users')
    ->select('id', 'name')
    ->where('active', 1)
    ->orderBy('name')
    ->get();
```

Use prepared statements for values. Query Builder identifiers are validated; raw expressions passed to `DB::raw()` are trusted application SQL and must never contain untrusted input. Unrestricted Query Builder updates/deletes require the explicit `allowAllRows: true` opt-in.

## CLI

Run `php artisan` for the implemented commands. Common commands:

```bash
php artisan create:controller UserController
php artisan create:model User
php artisan create:migration create_posts_table
php artisan create:seeder UserSeeder
php artisan migrate
php artisan migrate:status
php artisan migrate:rollback
php artisan db:seed UserSeeder
php artisan optimize:clear
```

`app/Controllers/Controller.php` is the optional abstract base controller. Controllers generated with `php artisan create:controller` extend it; controllers remain optional and are not required for folder-based routing.

The default migration creates the configured authentication columns in `users` (`id`, `name`, `username`, `email`, `password`, `role`, `status`, timestamps); the migration runner creates `tista_migrations` automatically. `php artisan migrate` applies both without creating a sample account.

New migrations follow Laravel's timestamped anonymous-class pattern and extend `TistaPHP\Database\Migration`. The runner binds the database connection before calling the migration; methods take no arguments, and the base class exposes the driver-independent schema API through `$this->schema`:

```php
use TistaPHP\Database\Blueprint;
use TistaPHP\Database\Migration;

return new class extends Migration {
    public function up(): void
    {
        $this->schema->create('posts', static function (Blueprint $table): void {
            $table->id();
            $table->string('title', 180)->unique();
            $table->text('body')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->schema->dropIfExists('posts');
    }
};
```

Supported column helpers are `id`, `string`, `text`, `integer`, `bigInteger`, `boolean`, `timestamp`, and `timestamps`; columns may use `nullable`, `unique`, and scalar `default` modifiers. `php artisan create:migration create_posts_table` generates this style of scaffold. Older PDO-based and Schema-argument migrations remain supported for compatibility, but new files should use the parameterless schema API. Migration DDL may not be reversible transactionally on every database engine.

Seeders are named classes extending `TistaPHP\Database\Seeder`; the framework injects the database connection, so `run(): void` takes no arguments. The base class provides `$this->createUser([...])`, which validates fields, hashes the password, and prevents duplicates. The bundled `UserSeeder` has a commented PHP example; edit and uncomment it only when you intentionally want to create that user. Do not put seed data or passwords in `.env` or commit real credentials. `DatabaseSeeder` calls `UserSeeder`, whose example is disabled by default, so running `php artisan db:seed` creates no sample account.

## Authentication and Admin Panel status

The optional authentication helpers use the configured user table and require an active PHP session. Successful login rotates the session ID; authorization checks must still be performed on the server for each protected action. Protect state-changing requests against CSRF.

`php artisan install:admin` is not complete because the separately distributed `tista-php/framework-admin` package and its installer contract are unavailable. The command reports this state without modifying Composer dependencies or project files. No Admin Panel installation should be assumed.

## Tests

Run the SQLite integration suite with:

```bash
composer test
```

MySQL/MariaDB and production web-server configurations should be validated in the deployment environment; they are not covered by the local SQLite suite.
