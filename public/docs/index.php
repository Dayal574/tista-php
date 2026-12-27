<?php

declare(strict_types=1);

/**
 * Tista PHP documentation page.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 * @directive public-api
 */

require_once dirname(__DIR__, 2) . '/Bootstrap/bootstrap.php';

?>
<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tista PHP-এর installation, project structure, configuration, helper API, database, migrations, authentication ও Artisan CLI-এর বিস্তারিত বাংলা documentation।">
    <title>ডকুমেন্টেশন - Tista PHP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/css/site.css')) ?>">
    <script src="<?= e(asset('assets/js/site.js')) ?>" defer></script>
</head>
<body class="docs-page">
<?php getHeader('partials'); ?>

<main>
    <section class="docs-hero">
        <div class="docs-hero-inner">
            <span class="section-kicker">Tista PHP · stable v0.1.0</span>
            <h1>শুরু থেকে production প্রস্তুতি</h1>
            <p>Installation, folder structure, helper API, database, migration, authentication ও Artisan command—এক জায়গায় বিস্তারিত ব্যবহার নির্দেশিকা।</p>
        </div>
    </section>

    <div class="docs-layout">
        <aside class="docs-sidebar" aria-label="Documentation sections">
            <nav>
                <span>Getting started</span>
                <a class="active" href="#installation">Installation</a>
                <a href="#requirements">Requirements</a>
                <a href="#configuration">Configuration</a>
                <a href="#structure">Project structure</a>
                <span>Core</span>
                <a href="#routing">Folder routing</a>
                <a href="#database">Database</a>
                <a href="#partials">Helpers &amp; partials</a>
                <a href="#authentication">Authentication</a>
                <a href="#cli">Artisan CLI</a>
                <a href="#security">Security</a>
            </nav>
        </aside>

        <article class="docs-content">
            <section id="installation" class="doc-section">
                <div class="doc-heading">
                    <span>01</span>
                    <h2>Installation</h2>
                </div>
                <p class="lead">Tista PHP হলো PHP 8.4+ ভিত্তিক lightweight starter application। Complete project package <code>dayal/tistaphp</code> এবং framework core <code>tista-php/framework-core</code>—দুটিরই stable <code>v0.1.0</code> Packagist-এ প্রকাশিত।</p>

                <h3>Packagist থেকে starter install</h3>
                <p>নতুন application তৈরির জন্য project root-এর বাইরে থেকে চালান:</p>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>Terminal</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>composer create-project dayal/tistaphp my-app
cd my-app
composer install
cp .env.example .env
# .env-এ database credentials দিন
php artisan migrate
php artisan serve</code></pre>
                </div>
                <p class="doc-note"><strong>Windows PowerShell:</strong> <code>cp</code>-এর বদলে <code>Copy-Item .env.example .env</code> ব্যবহার করুন। <code>create-project</code> প্রথমবারেই dependency install করে; অতিরিক্ত <code>composer install</code> সাধারণত no-op। MySQL-এ migration-এর আগে database তৈরি করুন; SQLite চাইলে <code>DB_CONNECTION=sqlite</code> ও <code>DB_DATABASE=database/database.sqlite</code> দিন।</p>

                <h3>Packagist resolution না হলে GitHub VCS fallback</h3>
                <p>Package metadata sync হতে দেরি হলে public GitHub repository থেকে নির্দিষ্ট development branch install করুন:</p>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>PowerShell</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>composer create-project --repository='{"type":"vcs","url":"https://github.com/Dayal574/tista-php"}' --stability=dev dayal/tistaphp my-app dev-main
cd my-app
Copy-Item .env.example .env
# .env-এ database configure করুন; MySQL হলে database আগে তৈরি করুন
php artisan migrate
php artisan serve</code></pre>
                </div>
                <p class="doc-note">এটি stable release নয়; <code>dev-main</code> পরিবর্তনশীল branch। সাধারণ ব্যবহারে উপরের stable Packagist command-ই নিন।</p>
                <p>Project-এর <code>composer.json</code> framework package <code>tista-php/framework-core:^0.1</code> require করে; Composer এটি <code>vendor/tista-php/framework-core</code>-এ install করে। App repository-তে framework source-এর <code>core/</code> folder লাগে না। Root <code>artisan</code> launcher, CLI implementation ও development router application-এর <code>app/Console</code>-এ; help ও scaffold command framework dependency install-এর আগেও চলে।</p>

                <h3>Repository থেকে local installation</h3>
                <p>বর্তমান source থেকে ব্যবহার করতে repository clone করে dependencies install করুন:</p>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>Terminal</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>git clone https://github.com/Dayal574/tista-php.git
cd tista-php
composer install
Copy-Item .env.example .env
php artisan migrate
php artisan serve</code></pre>
                </div>
                <p>ব্রাউজারে খুলুন: <a href="http://127.0.0.1:8000" target="_blank" rel="noreferrer">http://127.0.0.1:8000</a></p>

                <h3>অন্য Composer project-এ core install</h3>
                <p>Core API সরাসরি অন্য PHP project-এ ব্যবহার করতে চালান:</p>
                <pre><code>composer require tista-php/framework-core</code></pre>
                <p>Core package global helper ও framework class দেয়; এটি complete starter application নয়—নিজের bootstrap, configuration, database initialization ও routing তৈরি করতে হবে। Core-only install-এ <code>DB::table()</code> ব্যবহারের আগে configured <code>TistaPHP\Database\Database</code> instance-কে <code>TistaPHP\Database\DB::setDatabase()</code>-এ দিতে হবে।</p>
            </section>

            <section id="requirements" class="doc-section">
                <div class="doc-heading">
                    <span>02</span>
                    <h2>Requirements</h2>
                </div>
                <div class="requirement-grid">
                    <div>
                        <strong>PHP</strong>
                        <span>8.4 বা তার পরের</span>
                    </div>
                    <div>
                        <strong>Composer</strong>
                        <span>2.x recommended</span>
                    </div>
                    <div>
                        <strong>Database</strong>
                        <span>MySQL / MariaDB; SQLite for local tests</span>
                    </div>
                    <div>
                        <strong>Server</strong>
                        <span>Apache, Nginx বা PHP server</span>
                    </div>
                </div>
                <p>PHP-তে সংশ্লিষ্ট PDO extension চালু থাকতে হবে: MySQL-এর জন্য <code>pdo_mysql</code>, SQLite-এর জন্য <code>pdo_sqlite</code>। স্থানীয় integration suite SQLite ব্যবহার করে; MySQL/MariaDB production configuration আলাদাভাবে যাচাই করুন।</p>

                <h3>Apache / Nginx document root</h3>
                <p>সবসময় project root নয়—project-এর <code>public/</code> folder document root হবে।</p>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>Apache / Nginx</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>DocumentRoot = /path/to/my-project/public
Server root  = /path/to/my-project</code></pre>
                </div>
            </section>

            <section id="configuration" class="doc-section">
                <div class="doc-heading">
                    <span>03</span>
                    <h2>Configuration</h2>
                </div>
                <p>Environment values <code>.env</code>-এ রাখুন। এই file কখনো Git-এ commit করবেন না।</p>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>.env</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>APP_NAME="Tista PHP"
APP_URL=http://127.0.0.1:8000
APP_ENV=local
APP_DEBUG=true
APP_TIMEZONE=Asia/Dhaka

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tista
DB_USERNAME=root
DB_PASSWORD=
SESSION_SECURE_COOKIE=false</code></pre>
                </div>
                <p><code>config/app.php</code>, <code>config/database.php</code>, <code>config/auth.php</code> এবং <code>config/modules.php</code>-এ application mapping manage করা হয়।</p>
                <p>MySQL/MariaDB ব্যবহার করলে <code>DB_DATABASE</code>-এ দেওয়া empty schema আগে তৈরি করুন। SQLite-এর জন্য <code>DB_CONNECTION=sqlite</code> এবং <code>DB_DATABASE=database/database.sqlite</code> দিন; PDO database file তৈরি করবে। এরপর <code>php artisan migrate</code> চালান।</p>

                <h3>Environment ও config key</h3>
                <table class="api-table">
                    <thead><tr><th>File / key</th><th>ব্যবহার</th></tr></thead>
                    <tbody>
                        <tr><td><code>APP_NAME</code>, <code>APP_URL</code></td><td>Application name ও canonical base URL। Local development-এ URL হতে পারে <code>http://127.0.0.1:8000</code>।</td></tr>
                        <tr><td><code>APP_ENV</code>, <code>APP_DEBUG</code>, <code>APP_TIMEZONE</code></td><td>Environment, error detail ও timezone। Production-এ <code>APP_DEBUG=false</code> রাখুন।</td></tr>
                        <tr><td><code>ASSET_URL</code></td><td>Static asset-এর optional base URL; না থাকলে <code>APP_URL</code> ব্যবহৃত হয়।</td></tr>
                        <tr><td><code>DB_CONNECTION</code></td><td>Default driver: <code>mysql</code> অথবা <code>sqlite</code>।</td></tr>
                        <tr><td><code>DB_HOST</code>, <code>DB_PORT</code>, <code>DB_DATABASE</code>, <code>DB_USERNAME</code>, <code>DB_PASSWORD</code></td><td>MySQL/MariaDB connection settings। SQLite-এ <code>DB_DATABASE</code> file path।</td></tr>
                        <tr><td><code>SESSION_SECURE_COOKIE</code></td><td>HTTPS production-এ secure cookie চালু করুন। Bootstrap cookie-কে HttpOnly ও SameSite=Lax-ও করে।</td></tr>
                        <tr><td><code>config/auth.php</code></td><td>User table, column mapping ও authentication rate limit।</td></tr>
                        <tr><td><code>config/modules.php</code></td><td>Optional module metadata; admin manifest-এর status এখানে পড়া হয়।</td></tr>
                    </tbody>
                </table>
                <h3>Configuration helper</h3>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>PHP</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>$name = config('app.name', 'Tista PHP');
$database = config('database.default', 'mysql');
$environment = env('APP_ENV', 'production');</code></pre>
                </div>
                <p><code>config(string $key, mixed $default = null): mixed</code> dot notation key পড়ে; key না থাকলে default দেয়। <code>env(string $key, mixed $default = null): mixed</code> যথাক্রমে <code>$_ENV</code>, <code>$_SERVER</code> ও <code>getenv()</code> থেকে value খোঁজে।</p>
            </section>

            <section id="structure" class="doc-section">
                <div class="doc-heading">
                    <span>04</span>
                    <h2>Project structure</h2>
                </div>
                <p>Starter project application code ও framework core আলাদা রাখে। Web server-এর document root শুধু <code>public/</code>; অন্য directory-গুলো PHP application-এর অভ্যন্তরীণ অংশ।</p>
                <pre class="folder-tree"><code>my-app/
├── Bootstrap/bootstrap.php
├── app/
│   ├── Console/          Artisan ও development router
│   ├── Controllers/      optional controller classes
│   ├── Helpers/          application helper functions
│   ├── Models/           optional plain PHP models
│   └── Services/         application services
├── config/               app, auth, database, modules
├── database/
│   ├── migrations/       schema changes
│   └── seeders/          explicit seed classes
├── deploy/               web server examples
├── public/
│   ├── index.php         home page
│   ├── docs/index.php    documentation page
│   ├── partials/         shared templates
│   └── assets/           CSS, JavaScript, images
├── storage/              cache, logs, module metadata
├── tests/                SQLite integration suite
├── vendor/               Composer dependencies (do not edit)
├── .env.example
├── artisan
├── composer.json
└── composer.lock</code></pre>
                <table class="api-table">
                    <thead><tr><th>Path</th><th>দায়িত্ব</th></tr></thead>
                    <tbody>
                        <tr><td><code>Bootstrap/</code></td><td>Composer autoload, environment/config load, database facade setup, PHP session ও error handler-এর application entry point।</td></tr>
                        <tr><td><code>app/Console/</code></td><td>Artisan command implementation ও built-in server router।</td></tr>
                        <tr><td><code>app/Controllers/</code>, <code>Models/</code>, <code>Services/</code></td><td>ঐচ্ছিক application classes; controller dispatch বা ORM স্বয়ংক্রিয়ভাবে দেওয়া হয় না।</td></tr>
                        <tr><td><code>config/</code></td><td>Application, database, authentication ও optional module mapping।</td></tr>
                        <tr><td><code>database/</code></td><td>Versioned schema migration ও explicit seeder classes।</td></tr>
                        <tr><td><code>public/</code></td><td>Web document root, folder-based PHP page ও public static assets।</td></tr>
                        <tr><td><code>storage/</code></td><td>Framework cache ও module metadata-সহ runtime data; প্রয়োজনমতো writable করুন।</td></tr>
                        <tr><td><code>vendor/</code></td><td>Composer-managed core ও dependencies; package source এখানে edit করবেন না।</td></tr>
                    </tbody>
                </table>
            </section>

            <section id="routing" class="doc-section">
                <div class="doc-heading">
                    <span>05</span>
                    <h2>Folder-based Routing</h2>
                </div>
                <p>প্রতিটি public directory-এর <code>index.php</code> URL entry point। URL-এর শেষ directory-র index file সরাসরি page render করে; route registration, controller dispatcher বা middleware pipeline নেই। Browser সাধারণত clean URL ব্যবহার করে, সরাসরি PHP file access নয়।</p>
                <div class="route-table">
                    <div>
                        <code>/</code>
                        <span>public/index.php</span>
                    </div>
                    <div>
                        <code>/about</code>
                        <span>public/about/index.php</span>
                    </div>
                    <div>
                        <code>/admin/users</code>
                        <span>public/admin/users/index.php</span>
                    </div>
                </div>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>PHP page</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>&lt;?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/Bootstrap/bootstrap.php';
?&gt;
&lt;h1&gt;&lt;?= e('Welcome') ?&gt;&lt;/h1&gt;</code></pre>
                </div>
                <p>Nested page যেমন <code>public/admin/users/index.php</code> থেকে bootstrap-এর জন্য <code>dirname(__DIR__, 3)</code> ব্যবহার করুন। Built-in server command <code>php artisan serve</code> development-only; Apache rules <code>public/.htaccess</code>-এ এবং Nginx example <code>deploy/nginx.conf.example</code>-এ আছে। Production document root <code>public/</code> করুন এবং <code>.env</code>, <code>app/</code>, <code>config/</code>, <code>database/</code>, <code>storage/</code> ও <code>vendor/</code> web থেকে প্রকাশ করবেন না।</p>
                <p>Page scaffold: <code>php artisan create:page admin/users --layout --static</code>। <code>--layout</code> reusable template directory এবং <code>--static</code> page-specific asset directory তৈরি করে; existing file overwrite বা unsafe path গ্রহণ করে না।</p>
            </section>

            <section id="database" class="doc-section">
                <div class="doc-heading">
                    <span>06</span>
                    <h2>Database</h2>
                </div>
                <p>Supported connection হলো PDO MySQL/MariaDB এবং SQLite। Connection lazy—প্রথম query-তে তৈরি হয়। Starter bootstrap configured database-কে global <code>DB</code> facade-এ যুক্ত করে। Simple CRUD-এর জন্য function helper; conditions, joins, aggregate বা fluent writes-এর জন্য Query Builder নিন। Query Builder SQL API, ORM নয়।</p>
                <h3>Function helpers</h3>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>PHP</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>$user = getRow('users', ['id' =&gt; 10]);
$users = getAll('users', ['status' =&gt; 1]);

$id = insert('users', [
    'name' =&gt; 'Tista',
    'username' =&gt; 'dayal',
    'password' =&gt; password_hash('secret', PASSWORD_DEFAULT),
]);

update('users', ['name' =&gt; 'Updated'], ['id' =&gt; $id]);
delete('users', $id);</code></pre>
                </div>
                <table class="api-table">
                    <thead><tr><th>Helper</th><th>Parameters ও ফলাফল</th></tr></thead>
                    <tbody>
                        <tr><td><code>insert(string $table, array $data): int|string</code></td><td>একটি row insert করে last insert ID দেয়; empty data reject হয়।</td></tr>
                        <tr><td><code>update(string $table, array $data, array $where): int</code></td><td>AND/equality conditions-এ matching row update করে; empty data/condition reject হয়।</td></tr>
                        <tr><td><code>delete(string $table, int|string|array $where): int</code></td><td>Scalar ID অথবা associative equality conditions দিয়ে delete করে; empty array reject হয়।</td></tr>
                        <tr><td><code>getRow(string $table, array $where, array $options = []): ?array</code></td><td>প্রথম associative row বা <code>null</code>; optional <code>orderBy</code> নেয় এবং সবসময় এক row limit করে।</td></tr>
                        <tr><td><code>getAll(string $table, array $where = [], array $options = []): array</code></td><td>Matching rows; empty <code>where</code> মানে সব row। Options-এ validated <code>orderBy</code> ও non-negative <code>limit</code> আছে।</td></tr>
                        <tr><td><code>getValue(string $table, string $column, array $where): mixed</code></td><td>প্রথম matching row-এর একটি column value বা <code>null</code>।</td></tr>
                        <tr><td><code>countRows(string $table, array $where = []): int</code>, <code>exists(string $table, array $where): bool</code></td><td>Row count ও matching row আছে কি না পরীক্ষা করে।</td></tr>
                        <tr><td><code>dbquery(string $sql, array $params = []): PDOStatement</code></td><td>Prepared SQL execute করে; positional বা named bindings দিন। SQL text trusted application code হতে হবে।</td></tr>
                        <tr><td><code>dbtransaction(callable $callback): mixed</code></td><td>PDO-সহ callback চালায়; exception হলে rollback করে exception পুনরায় ছোড়ে।</td></tr>
                        <tr><td><code>tistaDatabase(): Database</code></td><td>Lazy database manager; সাধারণত internal/bootstrap use।</td></tr>
                        <tr><td><code>tistaIdentifier(string $identifier): string</code>, <code>tistaWhere(array $where): array</code></td><td>Low-level validated identifier এবং SQL condition/bindings helper; সাধারণ application code-এ সরাসরি প্রয়োজন হয় না।</td></tr>
                    </tbody>
                </table>
                <p><code>$where</code> associative array হিসেবে <code>['status' =&gt; 1, 'role' =&gt; 'editor']</code> দিলে conditions <code>AND</code> দিয়ে যুক্ত হয়। OR, range, join বা complex expression-এর জন্য Query Builder ব্যবহার করুন।</p>
                <h3>Fluent Query Builder</h3>
                <p><code>DB::table(string $table): QueryBuilder</code> builder ফেরত দেয়। <code>DB::connection(?string $name = null)</code> PDO connection দেয়; <code>DB::transaction(callable $callback)</code> callback-এ PDO পাঠিয়ে সফল result ফেরায় ও exception-এ rollback করে। Manual control-এর জন্য <code>beginTransaction()</code>, <code>commit()</code>, <code>rollBack()</code> আছে। <code>DB::raw(string $sql, array $bindings = [])</code> trusted SQL expression—bindings positional; starter bootstrap facade নিজে configure করে।</p>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>PHP</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>$users = DB::table('users')
    ->select('id', 'name')
    ->where('status', 1)
    ->orderBy('name', 'ASC')
    ->limit(20)
    ->get();

$user = DB::table('users')->where('id', 10)->first();
$total = DB::table('users')->where('status', 1)->count();</code></pre>
                </div>
                <table class="api-table">
                    <thead><tr><th>Group</th><th>Methods</th></tr></thead>
                    <tbody>
                        <tr><td>Selection</td><td><code>select()</code>, <code>addSelect()</code>, <code>distinct()</code></td></tr>
                        <tr><td>Conditions</td><td><code>where()</code>, <code>orWhere()</code>, nested callback groups, <code>whereIn()</code>, <code>whereNotIn()</code>, <code>whereNull()</code>, <code>whereNotNull()</code>, <code>whereBetween()</code>, <code>whereNotBetween()</code>, <code>whereDate()</code></td></tr>
                        <tr><td>Join &amp; grouping</td><td><code>join()</code>, <code>leftJoin()</code>, <code>rightJoin()</code>, <code>crossJoin()</code>, <code>groupBy()</code>, <code>having()</code>, <code>orHaving()</code></td></tr>
                        <tr><td>Sorting &amp; paging</td><td><code>orderBy()</code>, <code>latest()</code>, <code>oldest()</code>, <code>limit()</code>/<code>take()</code>, <code>offset()</code>/<code>skip()</code></td></tr>
                        <tr><td>Read &amp; aggregate</td><td><code>get()</code>, <code>first()</code>, <code>find()</code>, <code>value()</code>, <code>pluck()</code>, <code>count()</code>, <code>min()</code>, <code>max()</code>, <code>sum()</code>, <code>avg()</code>, <code>exists()</code>, <code>doesntExist()</code></td></tr>
                        <tr><td>Write</td><td><code>insert()</code>, <code>insertGetId()</code>, <code>update()</code>, <code>delete()</code>, <code>increment()</code>, <code>decrement()</code></td></tr>
                    </tbody>
                </table>
                <p><code>where('active', 1)</code> shorthand এবং <code>where('age', '&gt;=', 18)</code> তিন-argument form। Callback দিলে nested, parenthesized group হয়। <code>whereIn()</code>-এর empty list কোনো row match করে না; empty <code>whereNotIn()</code> সব row match করতে পারে। Join condition-এর দুই column identifier ও operator নেয়; <code>orderBy()</code>-তে direction শুধু <code>ASC</code>/<code>DESC</code>।</p>
                <p>Condition operators include <code>=</code>, <code>!=</code>, <code>&lt;&gt;</code>, <code>&lt;</code>, <code>&lt;=</code>, <code>&gt;</code>, <code>&gt;=</code>, <code>LIKE</code>, <code>NOT LIKE</code> (method অনুযায়ী সীমিত operator)। Values bind হয়; table/column identifier validate হয়। Condition ছাড়া Query Builder-এর <code>update()</code>/<code>delete()</code> reject হয়—পুরো table-এ intentional operation ছাড়া <code>allowAllRows: true</code> দেবেন না। Raw expression বা <code>dbquery()</code>-তে dynamic input concatenate করবেন না।</p>
            </section>

            <section id="partials" class="doc-section">
                <div class="doc-heading">
                    <span>07</span>
                    <h2>Helpers, partials &amp; escaping</h2>
                </div>
                <p>Reusable PHP markup-কে page directory বা public root-এর parent folders থেকে resolve করা যায়।</p>
                <div class="code-block">
                    <div class="code-block-bar"><span>PHP</span><button type="button" data-copy>Copy</button></div>
                    <pre><code>getHeader();
getFooter();
getSidebar();

getHeader('admin/partials');
getComponent('admin/components', 'alert');
getContent('admin/content', 'dashboard');</code></pre>
                </div>
                <p>Database বা user input HTML text/attribute-এ render করার আগে সবসময় <code>e()</code> ব্যবহার করুন:</p>
                <div class="code-block">
                    <div class="code-block-bar"><span>PHP</span><button type="button" data-copy>Copy</button></div>
                    <pre><code>&lt;h1&gt;&lt;?= e($user['name'] ?? '') ?&gt;&lt;/h1&gt;
&lt;input value="&lt;?= e($user['email'] ?? '') ?&gt;"&gt;</code></pre>
                </div>
                <p><code>e()</code> HTML text ও quoted attribute escape করে; JavaScript, CSS, URL বা SQL context escape করে না। Scalar, <code>Stringable</code> ও <code>null</code> গ্রহণ করে—array/object দিলে exception হয়।</p>
                <h3>Template helpers</h3>
                <table class="api-table">
                    <thead><tr><th>Function</th><th>ব্যবহার</th></tr></thead>
                    <tbody>
                        <tr><td><code>getHeader(?string $directory = null): void</code>, <code>getFooter(?string $directory = null): void</code>, <code>getSidebar(?string $directory = null): void</code></td><td>যথাক্রমে header/footer/sidebar partial include করে।</td></tr>
                        <tr><td><code>getPartial(string $directory, string $name): void</code></td><td><code>partials/&lt;name&gt;.php</code> include করে।</td></tr>
                        <tr><td><code>getComponent(string $directory, string $name): void</code></td><td><code>components/&lt;name&gt;.php</code> include করে।</td></tr>
                        <tr><td><code>getContent(string $directory, string $name): void</code></td><td><code>content/&lt;name&gt;.php</code> include করে।</td></tr>
                        <tr><td><code>tistaPartial(string $type, string $name, ?string $directory = null): void</code></td><td>Type কেবল <code>partials</code>, <code>components</code>, <code>content</code>; file name-এ <code>.php</code> দেবেন না।</td></tr>
                    </tbody>
                </table>
                <p>Explicit directory হলো <code>public/</code>-relative, যেমন <code>getComponent('admin/components', 'alert')</code>। Directory/name validation ও public-root containment path traversal block করে। Template include নিজে output করে। Directory না দিলে বর্তমান page থেকে parent public folder-এ খোঁজা হয়।</p>
                <h3>Request, URL ও CSRF helpers</h3>
                <table class="api-table">
                    <thead><tr><th>Function</th><th>Parameter ও ফলাফল</th></tr></thead>
                    <tbody>
                        <tr><td><code>requestMethod(): string</code>, <code>requestPath(): string</code></td><td>Uppercase HTTP method এবং query string ছাড়া leading-slash path; invalid method হলে <code>GET</code>।</td></tr>
                        <tr><td><code>input(string $key, mixed $default = null): mixed</code></td><td>প্রথমে POST, এরপর GET থেকে মান নেয়; input validation/filtering করে না।</td></tr>
                        <tr><td><code>old(string $key, mixed $default = null): mixed</code></td><td>Session-এর <code>_old_input</code> থেকে মান নেয়; password/secret/token/authorization-সদৃশ key ফেরত দেয় না। Session-এ পুরোনো input রাখা application-এর দায়িত্ব।</td></tr>
                        <tr><td><code>url(string $path = ''): string</code>, <code>asset(string $path): string</code></td><td>App base URL বা static asset URL তৈরি করে; external URL ও traversal path reject হয়।</td></tr>
                        <tr><td><code>redirect(string $to, int $status = 302): never</code></td><td>Location header পাঠিয়ে execution শেষ করে। Supported status: 300, 301, 302, 303, 307, 308; absolute URL হলে configured host-এর একই origin হতে হবে।</td></tr>
                        <tr><td><code>csrfToken(): string</code>, <code>csrfField(): string</code></td><td>Session token তৈরি/পড়ে এবং escaped <code>_token</code> hidden input দেয়; session active থাকতে হবে।</td></tr>
                        <tr><td><code>verifyCsrf(?string $token = null): bool</code></td><td>Supplied token বা POST <code>_token</code> session token-এর সঙ্গে constant-time compare করে; নিজে request বন্ধ করে না।</td></tr>
                    </tbody>
                </table>
                <h3>Core-only Composer API</h3>
                <p>Complete starter application bootstrap ছাড়াও package API সরাসরি ব্যবহার করা যায়। <code>new TistaPHP\Application(array $config = [])</code> এবং <code>$app-&gt;config(string $key, mixed $default = null)</code> ছোট dot-notation config container দেয়; <code>$app-&gt;withConfig(array $config): self</code> nested config merge করে।</p>
                <p><code>new TistaPHP\Http\Request()</code>-এ <code>method()</code>, <code>path()</code> ও <code>input(string $key, mixed $default = null)</code> আছে। <code>new TistaPHP\Http\Response()</code>-এর <code>status(int $status): never</code> এবং <code>json(mixed $data, int $status = 200): never</code> response পাঠিয়ে execution শেষ করে। এগুলো automatic routing, controller dispatch বা dependency injection যোগ করে না।</p>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>POST form</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>&lt;form method="post"&gt;
    &lt;?= csrfField() ?&gt;
    &lt;button type="submit"&gt;Save&lt;/button&gt;
&lt;/form&gt;

&lt;?php
if (requestMethod() === 'POST' &amp;&amp; !verifyCsrf()) {
    http_response_code(419);
    exit('Invalid CSRF token.');
}
?&gt;</code></pre>
                </div>
            </section>

            <section id="authentication" class="doc-section">
                <div class="doc-heading">
                    <span>08</span>
                    <h2>Authentication</h2>
                </div>
                <p>Authentication helper PHP session ও configured user table ব্যবহার করে। <code>config/auth.php</code>-এ table/column mapping বদলানো যায়; default table <code>users</code>, logical field হলো <code>id</code>, <code>name</code>, <code>username</code>, <code>password</code>, <code>email</code>, <code>role</code> ও <code>status</code>। Login-এর সময় user-এর status active (default <code>1</code>) হতে হবে।</p>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>PHP</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>if (attempt($username, $password)) {
    redirect('/admin');
}

if (!has_login()) {
    redirect('/admin/login');
    exit;
}

if (!has_role('admin')) {
    http_response_code(403);
    exit('Access denied.');
}</code></pre>
                </div>
                <table class="api-table">
                    <thead><tr><th>Function</th><th>Parameter ও ফলাফল</th></tr></thead>
                    <tbody>
                        <tr><td><code>tistaAuth(): Auth</code></td><td>Lazy authentication manager; সাধারণত নিচের helper wrapper-গুলো ব্যবহার করুন।</td></tr>
                        <tr><td><code>attempt(string $username, string $password): bool</code></td><td>Configured username/password যাচাই করে; successful login-এ session ID regenerate করে। Active session প্রয়োজন।</td></tr>
                        <tr><td><code>authUser(): ?array</code></td><td>Current active user row দেয়; password/hash এবং পরিচিত secret/token field বাদ থাকে।</td></tr>
                        <tr><td><code>has_login(): bool</code></td><td>বর্তমানে active authenticated user আছে কি না।</td></tr>
                        <tr><td><code>logout(): void</code></td><td>Authentication session key মুছে session ID regenerate করে।</td></tr>
                        <tr><td><code>has_role(string $role): bool</code></td><td>Current user-এর configured role মেলে কি না।</td></tr>
                        <tr><td><code>authId(): int|string|null</code>, <code>authRole(): ?string</code></td><td>Current user-এর identifier ও role; login না থাকলে <code>null</code>।</td></tr>
                    </tbody>
                </table>
                <p>Default rate limit 60 সেকেন্ডে সর্বোচ্চ 5 attempt; <code>config/auth.php</code>-এর <code>rate_limit.attempts</code> ও <code>rate_limit.window_seconds</code> দিয়ে বদলানো যায়। Bootstrap session cookie HttpOnly, SameSite=Lax ও HTTPS অনুযায়ী Secure করে।</p>
                <p><code>has_login()</code> শুধু authentication দেখায়; authorization middleware বা permission engine নেই। প্রতিটি protected page/action-এ server-side login ও role check এবং state-changing form-এ CSRF check করুন। Admin Panel আলাদা package হিসেবে বর্তমানে উপলভ্য নয়।</p>
            </section>

            <section id="cli" class="doc-section">
                <div class="doc-heading">
                    <span>09</span>
                    <h2>Artisan CLI</h2>
                </div>
                <div class="command-list">
                    <div>
                        <code>php artisan serve</code>
                        <span>Local development server</span>
                    </div>
                    <div>
                        <code>php artisan create:page about --layout --static</code>
                        <span>Page ও assets scaffold</span>
                    </div>
                    <div>
                        <code>php artisan create:controller UserController --resource</code>
                        <span>Resource controller scaffold</span>
                    </div>
                    <div>
                        <code>php artisan create:model User</code>
                        <span>Plain optional model</span>
                    </div>
                    <div>
                        <code>php artisan create:migration create_posts_table</code>
                        <span>Timestamped migration</span>
                    </div>
                    <div>
                        <code>php artisan create:seeder PostSeeder</code>
                        <span>Named seeder scaffold</span>
                    </div>
                    <div>
                        <code>php artisan migrate</code>
                        <span>Pending migration run</span>
                    </div>
                    <div>
                        <code>php artisan migrate:status</code>
                        <span>Pending / applied status</span>
                    </div>
                    <div>
                        <code>php artisan migrate:rollback</code>
                        <span>শেষ batch rollback</span>
                    </div>
                    <div>
                        <code>php artisan db:seed</code>
                        <span>Default seeder</span>
                    </div>
                    <div>
                        <code>php artisan db:seed UserSeeder</code>
                        <span>Run only UserSeeder</span>
                    </div>
                    <div>
                        <code>php artisan optimize:clear</code>
                        <span>Tista PHP cache clear</span>
                    </div>
                </div>
                <p><code>php artisan</code> বা <code>php artisan --help</code> দিয়ে command তালিকা দেখুন। Help ও scaffold command Composer core install ছাড়াও চলে; database command-এর জন্য <code>composer install</code> এবং valid database config প্রয়োজন।</p>
                <p><code>app/Controllers/Controller.php</code> optional abstract base controller; generated controller এটি extend করে। <code>--resource</code> index/create/store/show/edit/update/destroy method stub যোগ করে, কিন্তু কোনো method URL-এ register করে না। Folder-based routing-এর জন্য Controller প্রয়োজন নেই। Model scaffold-ও plain class—ORM যোগ করে না।</p>
                <h3>Driver-independent migration</h3>
                <p><code>php artisan create:migration create_posts_table</code> চালালে table name-সহ Laravel-style anonymous migration scaffold তৈরি হয়। নতুন migration-এ raw PDO/SQLite/MySQL SQL লেখার প্রয়োজন নেই; <code>Migration</code> extend করে <code>$this-&gt;schema</code> ও <code>Blueprint</code> ব্যবহার করুন। Framework connection ও schema নিজে যুক্ত করে, তাই <code>up()</code>/<code>down()</code>-এ কোনো argument লাগে না। Backend driver অনুযায়ী DDL তৈরি করবে।</p>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>Migration</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>use TistaPHP\Database\Blueprint;
use TistaPHP\Database\Migration;

return new class extends Migration {
    public function up(): void
    {
        $this-&gt;schema-&gt;create('posts', static function (Blueprint $table): void {
            $table-&gt;id();
            $table-&gt;string('title', 180)-&gt;unique();
            $table-&gt;text('body')-&gt;nullable();
            $table-&gt;timestamps();
        });
    }

    public function down(): void
    {
        $this-&gt;schema-&gt;dropIfExists('posts');
    }
};</code></pre>
                </div>
                <table class="api-table">
                    <thead><tr><th>Schema / Blueprint API</th><th>ব্যবহার</th></tr></thead>
                    <tbody>
                        <tr><td><code>$schema-&gt;create()</code>, <code>drop()</code>, <code>dropIfExists()</code></td><td>Table তৈরি ও drop করে; create callback-এ <code>Blueprint</code> ব্যবহার হয়।</td></tr>
                        <tr><td><code>id(string $name = 'id')</code></td><td>Auto-increment primary key; একটি table-এ একটি id column।</td></tr>
                        <tr><td><code>string($name, $length = 255)</code>, <code>text($name)</code></td><td>VARCHAR এবং text column।</td></tr>
                        <tr><td><code>integer()</code>, <code>bigInteger()</code>, <code>boolean()</code>, <code>timestamp()</code></td><td>নাম দেওয়া numeric, boolean ও timestamp column।</td></tr>
                        <tr><td><code>timestamps()</code></td><td>Nullable <code>created_at</code> ও <code>updated_at</code> column যোগ করে।</td></tr>
                        <tr><td><code>nullable()</code>, <code>unique()</code>, <code>default(scalar)</code></td><td>শেষ column-এর nullability, uniqueness ও scalar default modifier।</td></tr>
                    </tbody>
                </table>
                <p>API MySQL ও SQLite-এর জন্য driver-specific DDL তৈরি করে। Foreign key, composite index ও alter-table helper নেই; custom SQL ব্যবহার করলে identifier/value নিরাপত্তা নিজে বজায় রাখুন। Migration runner <code>tista_migrations</code> history রাখে; rollback সর্বশেষ batch-এর <code>down()</code> চালায়। MySQL-এর কিছু DDL transaction দিয়ে rollback করা যায় না।</p>
                <p>Default migration <code>users</code> table তৈরি করে; migration বা default seed command কোনো account তৈরি করে না।</p>
                <h3>Seeder</h3>
                <p><code>php artisan create:seeder UserSeeder</code> class scaffold করে, চালায় না। Seeder <code>TistaPHP\Database\Seeder</code> extend করে <code>run(): void</code> implement করে; constructor-এ database PDO inject হয় এবং <code>$this-&gt;pdo</code> পাওয়া যায়। Default <code>db:seed</code> <code>DatabaseSeeder</code> চালায়; <code>db:seed UserSeeder</code> শুধু নির্দিষ্ট class চালায়। Bundled sample user disabled থাকে।</p>
                <div class="code-block">
                    <div class="code-block-bar">
                        <span>Seeder</span>
                        <button type="button" data-copy>Copy</button>
                    </div>
                    <pre><code>public function run(): void
{
    $statement = $this-&gt;pdo-&gt;prepare(
        'INSERT INTO posts (title) VALUES (?)'
    );
    $statement-&gt;execute(['Seed post']);
}</code></pre>
                </div>
                <p>Base seeder-এর <code>call(string $seederClass): void</code> অন্য seeder চালায়। <code>createUser(array $user): void</code> name, username, email, password ও optional role নেয়; username/email validate ও duplicate-check করে, password কমপক্ষে 12 character চাই এবং hash সংরক্ষণ করে। বাস্তব credential source control-এ রাখবেন না।</p>
                <p class="doc-note"><strong>Admin Panel:</strong> <code>tista-php/framework-admin</code> package এবং তার installer এখনো প্রকাশিত/উপলভ্য নয়। তাই <code>install:admin</code> ইচ্ছাকৃতভাবে কোনো Composer dependency বা project file পরিবর্তন করে না এবং সফল installation-ও দাবি করে না।</p>
            </section>

            <section id="security" class="doc-section">
                <div class="doc-heading">
                    <span>10</span>
                    <h2>Security</h2>
                </div>
                <ul class="security-list">
                    <li>
                        <strong>PDO Prepared Statements:</strong>
                        Database values bind করুন, SQL-এ concatenate করবেন না।
                    </li>
                    <li>
                        <strong>Identifier Validation:</strong>
                        Table ও column names strict allowlist/grammar দিয়ে validate করুন।
                    </li>
                    <li>
                        <strong>Output Escaping:</strong>
                        HTML text ও quoted attribute-এ <code>e()</code> ব্যবহার করুন।
                    </li>
                    <li>
                        <strong>Password Security:</strong>
                        <code>password_hash()</code> ও <code>password_verify()</code> ব্যবহার করুন।
                    </li>
                    <li>
                        <strong>Session Security:</strong>
                        Successful login-এ session ID regenerate করুন।
                    </li>
                    <li>
                        <strong>CSRF:</strong>
                        Login ও state-changing form-এ <code>csrfField()</code> দিন এবং handler-এ
                        <code>verifyCsrf()</code> ফল যাচাই করুন; helper নিজে request block করে না।
                    </li>
                    <li>
                        <strong>Server Authorization:</strong>
                        UI hide করা authorization নয়—protected action-এ server check রাখুন।
                    </li>
                    <li>
                        <strong>Production:</strong>
                        <code>APP_DEBUG=false</code>, শক্তিশালী database credential, HTTPS ও secure session cookie ব্যবহার করুন;
                        <code>.env</code> এবং <code>vendor/</code> public করবেন না।
                    </li>
                </ul>
                <p>Bootstrap warning-কে exception করে এবং application error handler register করে। Development-এ <code>APP_DEBUG=true</code> হলে error details দেখাতে পারে; production-এ debug বন্ধ রাখুন। <code>dbquery()</code> ও <code>DB::raw()</code>-এর SQL string trusted code হতে হবে। Authentication middleware নেই—প্রতিটি sensitive action-এ authorization নিজে enforce করুন।</p>
            </section>

            <div class="docs-next">
                <span>পরের ধাপ</span>
                <a href="/docs#routing">Folder-based routing শুরু করুন <b>→</b></a>
            </div>
        </article>
    </div>
</main>

<?php getFooter('partials'); ?>
</body>
</html>
