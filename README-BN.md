# Tista PHP

Tista PHP হলো PHP 8.4+ ভিত্তিক একটি lightweight starter framework—folder-based page, native PHP function, PDO database helper, optional Query Builder এবং Artisan CLI-সহ। এটি Laravel-এর বিকল্প বা পূর্ণাঙ্গ MVC/ORM stack নয়; প্রয়োজনীয় কাজের জন্য ছোট একটি foundation, যার architecture developer নিজের প্রয়োজনমতো বেছে নিতে পারেন।

Framework core আলাদা Composer package: [`tista-php/framework-core`](https://packagist.org/packages/tista-php/framework-core)। Packagist-এ stable `v0.1.0` প্রকাশিত। Complete starter application-এর Composer package name `dayal/tistaphp`; repository Packagist-এ submit করে stable Git tag publish হলে এটি `composer create-project` দিয়ে install করা যাবে।

## দর্শন: কেন Tista PHP

- **PHP-কে সরাসরি ব্যবহার:** সাধারণ page-এর জন্য controller, route registration বা container বাধ্যতামূলক নয়। `public/about/index.php`-ই `/about` page।
- **Function-first, OOP optional:** global helper দিয়ে দ্রুত কাজ করা যায়; প্রয়োজন হলে Controller, Model, Service বা class ব্যবহার করা যায়।
- **কোনো ORM বাধ্যতামূলক নয়:** PDO helper অথবা fluent Query Builder—যেটি সুবিধাজনক সেটি বেছে নিন। Query Builder SQL তৈরির API, ORM নয়।
- **ছোট ও স্পষ্ট surface area:** framework routing, database, session/auth helper, reusable partial এবং scaffolding দেয়; application-এর control application-এর কাছেই থাকে।
- **নিরাপদ defaults:** prepared statement, identifier validation, output escaping, CSRF helper, session hardening এবং page-path traversal protection।
- **Core আলাদা, application আলাদা:** Composer core package `vendor/`-এ থাকে। app repository-তে framework-এর source copy বা local path repository লাগে না।

## ফিচার এক নজরে

- Folder-based clean URL: URL-এর শেষ directory-র `index.php` page entry point।
- `Bootstrap/bootstrap.php`-এ একক application bootstrap।
- `.env`-এর মাধ্যমে environment configuration।
- MySQL/MariaDB (PDO `mysql`) এবং SQLite (PDO `sqlite`) support।
- Prepared-statement database helper ও optional Laravel-inspired fluent Query Builder।
- Timestamped migration, driver-independent basic schema builder এবং named seeder।
- Configurable user table/column mapping-সহ session-backed authentication helper।
- HTML escaping, URL/asset, redirect, request input, CSRF এবং reusable partial helper।
- Page, Controller, Model, Migration ও Seeder scaffold করার CLI।
- Apache rewrite, Nginx example এবং PHP development server router।

এই starter-এ full router/controller dispatcher, ORM, authorization policy engine, automatic validation, flash-message API বা Admin Panel অন্তর্ভুক্ত নয়। Controller ও Model scaffold কেবল class তৈরি করে; controller-এর method-কে URL-এর সঙ্গে যুক্ত করে না।

## Requirements

- PHP `^8.4`
- Composer 2
- `pdo_mysql` (MySQL/MariaDB) অথবা `pdo_sqlite` (SQLite)
- Local development-এর জন্য PHP CLI; production-এ Apache বা Nginx ও PHP-FPM

Core package নিজে PHP `^8.4` চায়। Application project-এ `vlucas/phpdotenv` ব্যবহার করা হয়।

## Install ও চালু করা

### Packagist থেকে starter application

Repository Packagist-এ submit এবং stable release/tag প্রকাশের পর:

```bash
composer create-project dayal/tistaphp my-app
cd my-app
composer install
php artisan serve
```

`composer create-project` প্রথমবারেই dependency install করে; এর পরের `composer install` একই lockfile নিশ্চিত করে এবং সাধারণত কোনো পরিবর্তন করবে না। Database ব্যবহার করতে `.env.example` কপি করে `.env` বানান, database credentials দিন, তারপর `php artisan migrate` চালান। Stable Git tag ছাড়া Packagist থেকে নির্দিষ্ট stable package version resolve নাও হতে পারে।

### GitHub থেকে starter application

Packagist submit হওয়ার আগে অথবা Git clone পছন্দ হলে:

```bash
git clone https://github.com/Dayal574/tista-php.git
cd tista-php
composer install
```

`.env.example` কপি করে `.env` তৈরি করুন।

PowerShell:

```powershell
Copy-Item .env.example .env
```

macOS/Linux:

```bash
cp .env.example .env
```

তারপর `.env`-এ database settings দিন। MySQL ব্যবহার করলে আগে empty database/schema তৈরি করুন; SQLite ব্যবহার করলে নিচের configuration দিন:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Migration চালিয়ে development server শুরু করুন:

```bash
php artisan migrate
php artisan serve
```

Server `http://127.0.0.1:8000`-এ চালু হয়। `serve` command host বা port argument নেয় না; এটি development-এর জন্য, production-এর জন্য নয়।

### শুধু Composer core package

অন্য Composer project-এ core package যোগ করতে:

```bash
composer require tista-php/framework-core
```

এই command শুধু framework core install করে—starter application, `Bootstrap/bootstrap.php`, app config বা Artisan CLI তৈরি করে না। Global helper Composer autoload-এ পাওয়া যায়, কিন্তু DB facade চালানোর জন্য application-কে configured `TistaPHP\Database\Database` instance `TistaPHP\Database\DB::setDatabase()`-এ দিতে হবে। Ready-to-run starter চাইলে এই repository clone করুন।

## Configuration

### `.env`

Project-এর `.env` Git-এ commit করা হয় না। `.env.example`-এ local development-এর sample values আছে:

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

Production-এ `APP_DEBUG=false`, বাস্তব HTTPS `APP_URL`, শক্তিশালী database credentials এবং HTTPS site-এর জন্য `SESSION_SECURE_COOKIE=true` ব্যবহার করুন। Secret `.env`-এ রাখুন; source control-এ নয়।

### Config file ও key

- `config/app.php`: `name`, `url`, `env`, `debug`, `timezone`, `asset_url`। মানগুলো যথাক্রমে `APP_NAME`, `APP_URL`, `APP_ENV`, `APP_DEBUG`, `APP_TIMEZONE`, `ASSET_URL` থেকে আসে।
- `config/database.php`: `default` connection এবং `connections.mysql` / `connections.sqlite`। `DB_CONNECTION` default driver নির্ধারণ করে।
- `config/auth.php`: authentication table, column mapping এবং rate limit।
- `config/modules.php`: optional module-এর installation metadata; বর্তমানে `storage/modules/admin.json` দিয়ে admin status চিহ্নিত হয়।

MySQL default driver। `.env` থেকে মূল key: `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`। SQLite-এ `DB_DATABASE` হলো SQLite file-এর path। Framework connection প্রথম database operation-এর সময় তৈরি করে—শুধু bootstrap load করলে connection খোলে না।

Bootstrap config-গুলো `$GLOBALS['TISTA_CONFIG']`-এ রাখে। Dot notation-এ পড়তে `config('database.default')` ব্যবহার করুন।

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
│       └── framework-core/  # Composer-managed; edit নয়
├── .env.example
├── artisan
├── composer.json
└── composer.lock
```

### কোন folder কী কাজ করে

- `Bootstrap/`: application-এর canonical bootstrap। Composer autoload, `.env`, config, database facade, error handler ও PHP session প্রস্তুত করে।
- `app/Console/`: application-owned Artisan implementation এবং PHP built-in server-এর development router। Framework core install-এর আগেও help/scaffold command চলে।
- `app/Controllers/`: optional application controller। `Controller.php` খালি abstract base; routing বা controller dispatch যোগ করে না।
- `app/Models/`: optional plain PHP model class রাখার জায়গা। ORM/Active Record নেই।
- `app/Services/`: application-specific service class-এর জায়গা।
- `app/Helpers/`: application-এর নিজস্ব helper function-এর জায়গা। `app/Helpers/functions.php` Composer autoload-এর `files` list-এ আছে।
- `config/`: application, database, auth ও optional module configuration।
- `database/migrations/`: timestamped schema migration।
- `database/seeders/`: database data insert করার seeder।
- `public/`: একমাত্র web document root। Page entry point, CSS, JavaScript, image এবং include করা reusable PHP template এখানে থাকে।
- `storage/cache/`: authentication rate-limit state এবং framework cache-এর জায়গা; `optimize:clear` সরাসরি এই directory-র cache file মুছে।
- `storage/logs/`, `storage/sessions/`: runtime data রাখার reserved directory; session storage path PHP default-এ বদলায় না। বর্তমান error handler PHP-এর `error_log()` ব্যবহার করে।
- `storage/modules/`: optional module metadata; admin manifest থাকলে `config/modules.php` admin installed দেখায়।
- `vendor/`: Composer-managed dependency। `vendor/tista-php/framework-core` হাতে edit করবেন না; source আলাদা package/repository-তে।
- `deploy/`: production Nginx configuration example।
- `tests/`: SQLite integration test suite।

## Bootstrap ও page routing

প্রতিটি page-এ framework helper ব্যবহারের আগে canonical bootstrap require করুন। Root page-এর জন্য:

```php
<?php
require_once dirname(__DIR__) . '/Bootstrap/bootstrap.php';
```

`public/about/index.php`-এর মতো nested page-এ:

```php
<?php
require_once dirname(__DIR__, 2) . '/Bootstrap/bootstrap.php';
```

URL-এর mapping:

- `/` → `public/index.php`
- `/about` → `public/about/index.php`
- `/admin/users` → `public/admin/users/index.php`

প্রতিটি page directory-তে `index.php` রাখুন। Route/controller registry লাগে না। Built-in server `php artisan serve` `app/Console/dev-router.php` ব্যবহার করে; Apache-এর rewrite rules `public/.htaccess`-এ এবং Nginx example `deploy/nginx.conf.example`-এ আছে। Production web server-এর document root অবশ্যই `public/` হবে। `app/`, `Bootstrap/`, `config/`, `database/`, `storage/`, `.env` বা `vendor/` public করবেন না।

Direct `.php` request এবং `partials/`, `components/`, `content/` folder-এর direct web access server rules-এ block করা হয়। এগুলো page থেকে include করার জন্য, direct endpoint নয়।

## Page, layout ও reusable template

Page scaffold:

```bash
php artisan create:page about
php artisan create:page admin/users --layout --static
```

`--layout` ও `--static` একসঙ্গে বা আলাদাভাবে ব্যবহার করা যায়। `--layout` page-specific `partials/`, `components/` ও `content/` template তৈরি করে; `--static` page-specific CSS/JS এবং `assets/images/` তৈরি করে। Page path URL-style forward slash দিয়ে লিখুন, যেমন `admin/users`; traversal, encoded path, symbolic link এবং existing file overwrite reject হয়।

Page-এ global layout ব্যবহার:

```php
<?php
require_once dirname(__DIR__, 2) . '/Bootstrap/bootstrap.php';

$user = getRow('users', ['id' => 10]);
getHeader(); // public/about/partials/header.php না পেলে parent folder-এ খোঁজে
?>
<main>
    <h1><?= e($user['name'] ?? 'অতিথি') ?></h1>
</main>
<?php getFooter(); ?>
```

Reusable helper-এর explicit directory `public/`-এর relative path এবং সরাসরি template যে folder-এ আছে সেটি দিতে হয়। যেমন `getHeader('partials')` `public/partials/header.php` include করে, আর `getComponent('about/components', 'alert')` `public/about/components/alert.php` include করে। Directory argument না দিলে current page directory থেকে public root পর্যন্ত hierarchy-তে খোঁজে; কিছু না পেলে current page directory-তে missing reusable PHP file তৈরি করে। Explicit directory দিলে file না থাকলে exception হয়, auto-create হয় না। Include হওয়া file output নিজে echo করে।

## Global helper API

Composer autoload ও canonical bootstrap-এর পরে core-এর global helper পাওয়া যায়। Core helper function-গুলো `function_exists()` দিয়ে guard করা। Application-specific helper `app/Helpers/functions.php`-এ রাখা যায়।

### Config, environment, output ও URL

- `config(string $key, mixed $default = null): mixed` — `$GLOBALS['TISTA_CONFIG']` থেকে dot notation key পড়ে; key না থাকলে `$default` ফেরত দেয়। উদাহরণ: `config('app.name', 'My App')`।
- `env(string $key, mixed $default = null): mixed` — environment value খোঁজে `$_ENV`, `$_SERVER`, তারপর `getenv()`-এ; না পেলে default।
- `e(mixed $value): string` — HTML text বা quoted HTML attribute-এর জন্য `htmlspecialchars` দিয়ে escape করে। Scalar, `Stringable` বা `null` গ্রহণ করে; array/object হলে `InvalidArgumentException`। JavaScript, CSS, URL বা SQL escape করার API নয়।
- `url(string $path = ''): string` — `app.url`-এর সঙ্গে relative path যুক্ত করে। Empty path-এ app base URL (না থাকলে `/`) দেয়। External URL, traversal বা invalid control character reject করে।
- `asset(string $path): string` — static asset URL তৈরি করে। `app.asset_url` থাকলে সেটি prefix, নইলে `url()` ব্যবহার করে; empty/external/traversal path reject হয়।
- `redirect(string $to, int $status = 302): never` — `Location` header পাঠিয়ে execution শেষ করে। Status হতে পারে `300`, `301`, `302`, `303`, `307`, `308`; absolute URL হলে configured `app.url`-এর একই scheme/host/port হতে হবে।

### Request, old input ও CSRF

- `requestMethod(): string` — uppercase HTTP method; method অনুপস্থিত বা invalid হলে `GET`।
- `requestPath(): string` — current request-এর path, query string ছাড়া, leading `/`-সহ।
- `input(string $key, mixed $default = null): mixed` — প্রথমে `$_POST`, তারপর `$_GET`; না পেলে default। এটি validation/filtering করে না।
- `old(string $key, mixed $default = null): mixed` — `$_SESSION['_old_input']` থেকে আগের input পড়ে। key-তে `password`, `secret`, `token` বা `authorization` থাকলে value ফেরত দেয় না; default দেয়। পুরোনো input session-এ সংরক্ষণ করা application-এর দায়িত্ব।
- `csrfToken(): string` — active session-এ random CSRF token তৈরি/ফেরত দেয়। Session active না থাকলে `RuntimeException`।
- `csrfField(): string` — `_token` নামে escaped hidden input তৈরি করে।
- `verifyCsrf(?string $token = null): bool` — দেওয়া token, অথবা POST-এর string `_token`, session token-এর সঙ্গে constant-time compare করে। এটি নিজে কোনো request block করে না—state-changing action-এ return value পরীক্ষা করুন।

Form উদাহরণ:

```php
<form method="post">
    <?= csrfField() ?>
    <button type="submit">সংরক্ষণ</button>
</form>
```

POST handler:

```php
if (requestMethod() === 'POST' && !verifyCsrf()) {
    http_response_code(419);
    exit('Invalid CSRF token.');
}
```

### Partial, component ও content

- `tistaPartial(string $type, string $name, ?string $directory = null): void` — `$type` অবশ্যই `partials`, `components` বা `content`; `$name` file name (`.php` ছাড়া)। `$directory` দিলে সেটি `public/`-relative template folder।
- `getHeader(?string $directory = null): void` — `partials/header.php` include করে।
- `getFooter(?string $directory = null): void` — `partials/footer.php` include করে।
- `getSidebar(?string $directory = null): void` — `partials/sidebar.php` include করে।
- `getPartial(string $directory, string $name): void` — নির্দিষ্ট directory থেকে `partials/<name>.php` include করে।
- `getComponent(string $directory, string $name): void` — নির্দিষ্ট directory থেকে `components/<name>.php` include করে।
- `getContent(string $directory, string $name): void` — নির্দিষ্ট directory থেকে `content/<name>.php` include করে।

উদাহরণ:

```php
getHeader('partials');                          // public/partials/header.php
getComponent('about/components', 'alert');      // public/about/components/alert.php
getContent('about/content', 'article');          // public/about/content/article.php
```

Directory/name validation ও public-root containment check path traversal ঠেকায়।

### Database function helper

`$where` সাধারণত `['column' => value]` আকারের associative array; একাধিক entry `AND` equality হিসেবে যুক্ত হয়। `null`, OR, range বা join condition এই format দিয়ে প্রকাশ করা যায় না—সেগুলোর জন্য Query Builder ব্যবহার করুন।

- `tistaDatabase(): TistaPHP\Database\Database` — lazy database manager ফেরত দেয়; সাধারণত internal/bootstrap helper।
- `tistaIdentifier(string $identifier): string` — simple SQL identifier validate ও quote করে; low-level helper, সাধারণত সরাসরি call করবেন না।
- `insert(string $table, array $data): int|string` — row insert; empty data reject। `lastInsertId()` ফেরত দেয়।
- `update(string $table, array $data, array $where): int` — matching row update করে, affected row count দেয়। Empty data বা empty `$where` reject।
- `tistaWhere(array $where): array` — low-level helper; `[SQL condition, positional bindings]` ফেরত দেয়।
- `delete(string $table, int|string|array $where): int` — scalar দিলে `id` দিয়ে delete; array দিলে equality conditions; empty array reject।
- `getRow(string $table, array $where, array $options = []): ?array` — প্রথম matching associative row অথবা `null`; সবসময় `LIMIT 1`। Empty `$where` হলে প্রথম row ফেরত আসতে পারে। `$options['orderBy']`-এ `column`, `column ASC` বা `column DESC` দিন।
- `getAll(string $table, array $where = [], array $options = []): array` — matching associative rows; empty where মানে সব row। `orderBy` একই format-এ, `limit` non-negative integer।
- `getValue(string $table, string $column, array $where): mixed` — প্রথম matching row-এর column value; row/column না পেলে `null`।
- `countRows(string $table, array $where = []): int` — matching row count; empty where মানে table-এর সব row।
- `exists(string $table, array $where): bool` — matching row আছে কি না; empty `$where` দিলে table-এ কোনো row আছে কি না পরীক্ষা করে।
- `dbquery(string $sql, array $params = []): PDOStatement` — prepared SQL execute করে statement দেয়। Positional `?` placeholder-এর জন্য ordered list, অথবা named `:name` placeholder-এর জন্য associative bindings দিন; named key-তে colon optional।
- `dbtransaction(callable $callback): mixed` — transaction চালায়; callback-এ PDO connection argument যায়; callback exception হলে rollback করে exception আবার ছুড়ে দেয়।

উদাহরণ:

```php
$postId = insert('posts', ['name' => 'প্রথম পোস্ট']);
update('posts', ['name' => 'সম্পাদিত পোস্ট'], ['id' => $postId]);
$post = getRow('posts', ['id' => $postId]);
$posts = getAll('posts', [], ['orderBy' => 'id DESC', 'limit' => 10]);
$count = countRows('posts');
$rows = dbquery('SELECT id, name FROM posts WHERE id = ?', [$postId])->fetchAll();
$named = dbquery('SELECT id FROM posts WHERE name = :name', ['name' => 'প্রথম পোস্ট'])->fetchAll();
```

`update()` ও `delete()`-এ empty condition নিষিদ্ধ—ভুল করে পুরো table পরিবর্তন ঠেকাতে। Query helper SQL value parameterize করে; table/column name strict identifier validation পায়। `dbquery()`-তে SQL string নিজেই trusted application code হতে হবে।

## Database facade ও Query Builder

Canonical bootstrap-এর পরে starter app-এ global `DB` alias পাওয়া যায়:

```php
$posts = DB::table('posts')
    ->select('id', 'name')
    ->where('id', '>', 10)
    ->orderBy('id', 'DESC')
    ->limit(20)
    ->get();
```

`DB::table()` একটি mutable, chainable `TistaPHP\Database\QueryBuilder` ফেরত দেয়। Query values prepared statement-এ bind হয়; table/column identifier validate ও driver অনুযায়ী quote হয়।

### `DB` facade methods

- `DB::table(string $table): QueryBuilder` — table-এর query builder; `users as u`-এর মতো table alias গ্রহণ করে, তবে aliased builder দিয়ে write করা যায় না।
- `DB::connection(?string $name = null): PDO` — configured connection ফেরত দেয়; সাধারণত default connection।
- `DB::beginTransaction(): bool`, `DB::commit(): bool`, `DB::rollBack(): bool` — manual PDO transaction control।
- `DB::transaction(callable $callback): mixed` — callback-এ PDO দেয়, successful return value ফেরত দেয়, exception হলে rollback করে rethrow করে।
- `DB::raw(string $sql, array $bindings = []): QueryExpression` — trusted SQL expression তৈরি করে। `$bindings` positional list; expression-এর value `?` দিয়ে bind করুন। SQL fragment-এ user input concatenate করবেন না।
- `DB::setDatabase(Database $database): void` — facade initialize করার method; starter bootstrap নিজে call করে। External core-only install-এ নিজের bootstrap থেকে ব্যবহার করতে হয়।

### Query Builder: selection ও condition

- `select(string|QueryExpression ...$columns): self` — অন্তত একটি column লাগে; আগের selection replace করে। `id`, `users.id`, `*`, `name AS display_name` সমর্থিত।
- `addSelect(string|QueryExpression ...$columns): self` — selection-এ column/expression যোগ করে।
- `distinct(): self` — distinct result।
- `where(string|callable $column, mixed $operator = null, mixed $value = null): self` — দুই argument-এ `where('active', 1)`; তিন argument-এ `where('age', '>=', 18)`। Supported operator: `=`, `!=`, `<>`, `<`, `<=`, `>`, `>=`, `LIKE`, `NOT LIKE`। `null` value equality হলে `IS NULL`/`IS NOT NULL` হয়।
- `orWhere(string|callable $column, mixed $operator = null, mixed $value = null): self` — একই parameter/শর্ত, `OR` দিয়ে যুক্ত করে।
- `where(callable $nested): self` / `orWhere(callable $nested): self` — callback-এ nested builder দিয়ে parenthesized condition group তৈরি করে।
- `whereIn(string $column, array $values): self`, `whereNotIn(string $column, array $values): self` — list matching। Empty list `whereIn`-এ কোনো row match করে না; empty `whereNotIn` সব row match করতে পারে।
- `whereNull(string $column): self`, `whereNotNull(string $column): self` — null check।
- `whereBetween(string $column, mixed $min, mixed $max): self`, `whereNotBetween(string $column, mixed $min, mixed $max): self` — inclusive range / তার বিপরীত।
- `whereDate(string $column, string $operator, mixed $value): self` — column-এর `DATE(...)` অংশ compare করে; operator `=`, `!=`, `<>`, `<`, `<=`, `>`, `>=`।

Nested condition উদাহরণ:

```php
$users = DB::table('users')
    ->where('status', 1)
    ->where(static function ($query): void {
        $query->where('role', 'admin')
            ->orWhere('role', 'editor');
    })
    ->get();
```

### Query Builder: join, grouping ও sorting

- `join(string $table, string $first, string $operator, string $second): self` — INNER JOIN।
- `leftJoin(string $table, string $first, string $operator, string $second): self` — LEFT JOIN।
- `rightJoin(string $table, string $first, string $operator, string $second): self` — RIGHT JOIN।
- `crossJoin(string $table): self` — CROSS JOIN।
- Join operator: `=`, `!=`, `<>`, `<`, `<=`, `>`, `>=`।
- `orderBy(string $column, string $direction = 'ASC'): self` — direction কেবল `ASC` বা `DESC`।
- `latest(string $column = 'created_at'): self`, `oldest(string $column = 'created_at'): self` — যথাক্রমে DESC/ASC order।
- `groupBy(string ...$columns): self` — এক বা একাধিক group column।
- `having(string $column, string $operator, mixed $value): self`, `orHaving(string $column, string $operator, mixed $value): self` — aggregate/group condition; operator `=`, `!=`, `<>`, `<`, `<=`, `>`, `>=`, `LIKE`।
- `limit(int $limit): self`, `offset(int $offset): self` — non-negative row limit/offset।
- `take(int $limit): self`, `skip(int $offset): self` — `limit()`/`offset()`-এর alias।

### Query Builder: read ও aggregate

- `get(): array` — সব matching associative row।
- `first(): ?array` — প্রথম row অথবা `null`।
- `find(int|string $id): ?array` — `id` column-এ match করে প্রথম row।
- `value(string $column): mixed` — প্রথম matching row-এর একটি column।
- `pluck(string $column, ?string $key = null): array` — শুধু value list; `$key` দিলে `key => value` map।
- `count(string $column = '*'): int` — COUNT।
- `min(string $column): mixed`, `max(string $column): mixed` — MIN/MAX।
- `sum(string $column): int|float|null`, `avg(string $column): int|float|null` — SUM/AVG।
- `exists(): bool`, `doesntExist(): bool` — matching result আছে/নেই।

### Query Builder: write

- `insert(array $data): int|string` — একটি row insert করে last insert ID ফেরত দেয়।
- `insertGetId(array $data): int|string` — insert-এর একই আচরণ ও ID return।
- `update(array $data, bool $allowAllRows = false): int` — update এবং affected row count। Condition না থাকলে default-এ reject; পুরো table update করতে ইচ্ছাকৃতভাবে `allowAllRows: true` দিতে হয়।
- `delete(bool $allowAllRows = false): int` — একই safety rule-সহ delete।
- `increment(string $column, int|float $amount = 1): int`, `decrement(string $column, int|float $amount = 1): int` — condition-সহ numeric update; condition না থাকলে reject।

Write উদাহরণ:

```php
DB::table('posts')->where('id', $postId)->update(['name' => 'নতুন নাম']);
DB::table('posts')->where('id', $postId)->increment('views');
DB::table('posts')->where('id', $postId)->delete();
```

সাধারণ application-এ `allowAllRows: true` এড়িয়ে চলুন। Raw expression কেবল স্থির trusted SQL-এর জন্য; dynamic values binding দিয়ে দিন:

```php
$rows = DB::table('posts')
    ->select(DB::raw('COUNT(*) AS total'))
    ->get();

$rows = DB::table('posts')
    ->select(DB::raw('CASE WHEN status = ? THEN 1 ELSE 0 END AS is_active', ['published']))
    ->get();
```

## Migration ও Schema API

বর্তমান migration directory-তে users এবং posts-এর example migration আছে। `php artisan migrate` pending migration চালায় এবং `tista_migrations` history table নিজে তৈরি করে। `migrate:status` কেবল অবস্থা দেখায়; `migrate:rollback` সর্বশেষ applied batch rollback করে। Database DDL সব driver-এ transactional নাও হতে পারে।

নতুন migration তৈরি করুন:

```bash
php artisan create:migration create_comments_table
```

Scaffold timestamped filename ও Laravel-style anonymous migration class তৈরি করে। নতুন format-এ `up(): void` এবং `down(): void` কোনো argument নেয় না; runner connection bind করে এবং `$this->schema` দেয়:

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

Compatibility-এর জন্য runner পুরোনো migration object-ও চালাতে পারে: `Migration` subclass-এর parameter-সহ `up()`/`down()`-এ `Schema` দেয়, আর legacy non-`Migration` object-এ PDO দেয়। নতুন migration-এ উপরের parameterless `Migration` pattern ব্যবহার করুন।

### Schema ও Blueprint methods

- `$schema->create(string $table, callable $definition): void` — callback-এ `Blueprint` দিয়ে column define করে table তৈরি করে।
- `$schema->drop(string $table): void` — table drop করে।
- `$schema->dropIfExists(string $table): void` — table থাকলে drop করে।
- `$table->id(string $name = 'id'): self` — auto-increment primary key; এক table-এ একটিই।
- `$table->string(string $name, int $length = 255): ColumnDefinition` — VARCHAR; length `1..65535`।
- `$table->text(string $name): ColumnDefinition`
- `$table->integer(string $name): ColumnDefinition`
- `$table->bigInteger(string $name): ColumnDefinition`
- `$table->boolean(string $name): ColumnDefinition`
- `$table->timestamp(string $name): ColumnDefinition`
- `$table->timestamps(): self` — nullable `created_at` ও `updated_at` timestamp যোগ করে।
- `$column->nullable(): self` — NULL অনুমোদন।
- `$column->unique(): self` — unique constraint।
- `$column->default(string|int|float|bool|null $value): self` — scalar default।

এই schema API MySQL এবং SQLite-এর জন্য driver-specific type তৈরি করে। Table/column name simple identifier হতে হবে। Foreign key, composite index, alter-table বা automatic timestamp update-এর helper নেই; প্রয়োজনে নিজস্ব migration-এ PDO SQL লিখুন, এবং SQL/value নিরাপত্তা নিজে বজায় রাখুন।

## Seeder

Seeder scaffold:

```bash
php artisan create:seeder CommentSeeder
```

`TistaPHP\Database\Seeder` extend করে `run(): void` implement করুন। CLI PDO connection constructor-এ inject করে; subclass-এ `$this->pdo` পাওয়া যায়। Raw SQL হলে prepared statement ব্যবহার করুন:

```php
public function run(): void
{
    $statement = $this->pdo->prepare('INSERT INTO posts (name) VALUES (?)');
    $statement->execute(['Seed post']);
}
```

Base `Seeder`-এর protected method:

- `call(string $seederClass): void` — অন্য `Seeder` subclass instantiate করে run করে।
- `createUser(array $user): void` — `name`, `username`, `email`, `password`, optional `role` নিয়ে `users` table-এ user যোগ করে। Username/email validate ও duplicate check করে; password কমপক্ষে 12 character হতে হবে এবং database-এ password hash হয়। Duplicate হলে exception হয়, silently skip করে না।

`php artisan db:seed` default `DatabaseSeeder` চালায়; `php artisan db:seed UserSeeder` শুধু named seeder চালায়। Bundled `UserSeeder` ও `DatabaseSeeder`-এ sample user তৈরির code commented/disabled—ডিফল্ট seed command কোনো sample account বানায় না। Real credential source control-এ রাখবেন না।

## Authentication API

`config/auth.php` দিয়ে user table এবং logical column mapping নির্ধারিত হয়। Default table `users`; default logical mapping `id`, `name`, `username`, `password`, `email`, `role`, `status`। Login-এ `status` value `1` হতে হয়। Rate limit default 60 সেকেন্ডে সর্বোচ্চ 5 attempt; configuration `rate_limit.attempts` ও `rate_limit.window_seconds`।

Global helpers:

- `tistaAuth(): TistaPHP\Auth\Auth` — lazy auth manager; সাধারণত নিচের wrapper-গুলোই ব্যবহার করুন।
- `authUser(): ?array` — current active user row; password/hash ও পরিচিত secret/token field বাদ দিয়ে ফেরত দেয়।
- `has_login(): bool` — active user session আছে কি না।
- `attempt(string $username, string $password): bool` — username/password যাচাই; success হলে session ID regenerate করে। Session active থাকতে হবে।
- `logout(): void` — auth session key মুছে session ID regenerate করে।
- `has_role(string $role): bool` — current user-এর role মেলে কি না।
- `authId(): int|string|null` — logged-in user ID।
- `authRole(): ?string` — logged-in user role।

Bootstrap নিজে PHP session শুরু ও cookie `HttpOnly`, `SameSite=Lax`, strict mode এবং HTTPS অনুযায়ী `Secure` করে। Login helper থাকা মানেই কোনো page/action স্বয়ংক্রিয়ভাবে protected নয়—প্রতিটি protected action-এ server-side `has_login()`/`has_role()` check এবং state-changing request-এ CSRF check করুন।

```php
if (!has_login()) {
    redirect('/login');
}

if (!has_role('admin')) {
    http_response_code(403);
    exit('Forbidden');
}
```

Admin Panel-এর জন্য `tista-php/framework-admin` আলাদা package/installer প্রয়োজন। এই package ও installer contract বর্তমানে available নয়; `install:admin` ব্যবহারযোগ্য installation সম্পন্ন করে না এবং dependency/project file বদলায় না।

## Artisan CLI

`php artisan` বা `php artisan --help`-এ command list পাওয়া যায়।

| Command | ব্যবহার |
| --- | --- |
| `serve` | `127.0.0.1:8000`-এ PHP development server চালায়; argument নেয় না, production-এ নয়। |
| `create:page <path> [--layout] [--static]` | `public/<path>/index.php` scaffold। একটিমাত্র path; `--layout` ও `--static` একসঙ্গে দেওয়া যায়। |
| `create:controller <name> [--resource]` | `app/Controllers/`-এ `...Controller` class। `--resource` দিলে `index/create/store/show/edit/update/destroy` method stub। Route register করে না। |
| `create:model <name>` | `app/Models/`-এ plain class; ORM যোগ করে না। |
| `create:migration <snake_case_name>` | `database/migrations/`-এ timestamped migration scaffold; execute করে না। |
| `create:seeder <NameSeeder>` | `database/seeders/`-এ seeder scaffold; run করে না। |
| `migrate` | সব pending migration চালায় ও batch history রাখে। |
| `migrate:status` | Applied/Pending migration দেখায়; schema বদলায় না। |
| `migrate:rollback` | সর্বশেষ applied batch-এর migration reverse করে। |
| `db:seed [NameSeeder]` | নির্দিষ্ট seeder বা default `DatabaseSeeder` চালায়। |
| `optimize:clear` | `storage/cache/`-এর সরাসরি framework cache file মুছে; nested directory বা `.gitkeep` মুছে না। |

Help ও scaffold command framework dependency ছাড়া চালানো যায়; database command-এর জন্য `composer install` ও valid database configuration লাগবে। Scaffold existing file overwrite করে না এবং path traversal reject করে।

## Optional core class API

Global helper ছাড়াও Composer package-এ কয়েকটি lightweight class আছে:

- `new TistaPHP\Application(array $config = [])` — config data দিয়ে ছোট configuration container তৈরি করে।
- `$app->config(string $key, mixed $default = null): mixed` — dot notation key পড়ে।
- `$app->withConfig(array $config): self` — nested config recursive merge করে একই object ফেরত দেয়।
- `$request->method(): string`, `$request->path(): string` — request method/path; `$request` হলো `new TistaPHP\Http\Request()`।
- `$request->input(string $key, mixed $default = null): mixed` — global `input()` wrapper।
- `$response->status(int $status): never` — HTTP status set করে execution শেষ করে।
- `$response->json(mixed $data, int $status = 200): never` — JSON response header/status/body পাঠিয়ে execution শেষ করে; JSON encode error exception হিসেবে ওঠে. `$response` হলো `new TistaPHP\Http\Response()`।

এই class-গুলো automatic dependency injection বা controller routing-এর অংশ নয়; দরকার হলে নিজে instantiate করুন। Bootstrap `TistaPHP\Support\ErrorHandler` স্বয়ংক্রিয়ভাবে register করে: PHP warning exception হয়, error log-এ যায়; `APP_DEBUG=true` হলে development error message দেখায়, production mode-এ details লুকায়।

## Security ও production

- Database value সবসময় bind করুন। Query Builder identifier validate করে; helper CRUD-ও simple identifier নেয়।
- `DB::raw()` ও `dbquery()`-এর SQL text trusted source থেকে লিখুন; user input SQL string-এ concatenate করবেন না।
- HTML output-এ `e()` ব্যবহার করুন। `e()` JavaScript/CSS context বা SQL-এর জন্য নয়।
- State-changing form-এ `csrfField()` দিন এবং handler-এ `verifyCsrf()`-এর ফল check করুন।
- Query Builder-এর unrestricted `update()`/`delete()` default-এ blocked। Explicit `allowAllRows: true` কেবল intentional whole-table operation-এ দিন।
- Production-এ `APP_DEBUG=false`; `.env` ও `vendor/` web থেকে inaccessible এবং document root `public/` রাখুন।
- Authentication middleware নেই; authorization প্রতিটি protected action-এ নিজে check করুন।

## Tests

SQLite integration suite চালান:

```bash
composer test
```

Suite database helper, Query Builder, auth, routing/partial, CLI scaffolding এবং migration lifecycle cover করে। MySQL/MariaDB ও production web-server configuration deployment environment-এ আলাদাভাবে যাচাই করুন।

## Package ও project link

- Framework core: [`tista-php/framework-core` on Packagist](https://packagist.org/packages/tista-php/framework-core)
- Core source: [`Dayal574/framework-core` on GitHub](https://github.com/Dayal574/framework-core)
- Starter application: [`Dayal574/tista-php` on GitHub](https://github.com/Dayal574/tista-php)
