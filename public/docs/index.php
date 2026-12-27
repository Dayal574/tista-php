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
    <meta name="description" content="Tista PHP installation, configuration and usage documentation.">
    <title>Documentation - Tista PHP</title>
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
            <span class="section-kicker">Tista PHP Documentation</span>
            <h1>Installation, configuration &amp; usage</h1>
            <p>Project setup থেকে database, routing, authentication এবং CLI পর্যন্ত সম্পূর্ণ guide।</p>
        </div>
    </section>

    <div class="docs-layout">
        <aside class="docs-sidebar" aria-label="Documentation sections">
            <nav>
                <span>Getting started</span>
                <a class="active" href="#installation">Installation</a>
                <a href="#requirements">Requirements</a>
                <a href="#configuration">Configuration</a>
                <span>Core</span>
                <a href="#routing">Folder routing</a>
                <a href="#database">Database</a>
                <a href="#partials">Partials</a>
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
                <p class="lead">Tista PHP lightweight PHP project starter-kit। Package এখনও Packagist বা Composer registry-তে publish না হলেও, official package flow এবং বর্তমান repository থেকে local setup নিচে দেওয়া হলো।</p>

                <h3>Public Composer installation</h3>
                <p>Package release করার পর নিচের command দিয়ে নতুন project তৈরি হবে:</p>
                <div class="code-block">
                    <div class="code-block-bar"><span>Terminal</span><button type="button" data-copy>Copy</button></div>
<pre><code>composer create-project tista-php/framework my-project
cd my-project
php artisan serve</code></pre>
                </div>
                <p class="doc-note"><strong>বর্তমান অবস্থা:</strong> Package এখনও public registry-তে publish হয়নি। তাই উপরের command এখনও publish হওয়ার আগে সাধারণত `Could not find package` দেখাবে।</p>

                <h3>Packagist প্রকাশের আগে Composer দিয়ে install</h3>
                <p>Packagist ছাড়া GitHub VCS repository থেকেও Composer project তৈরি করতে পারেন:</p>
                <div class="code-block">
                    <div class="code-block-bar"><span>Terminal</span><button type="button" data-copy>Copy</button></div>
<pre><code>composer create-project --repository='{"type":"vcs","url":"https://github.com/Dayal574/tista-php"}' --stability=dev tista-php/framework my-project dev-main
cd my-project
Copy-Item .env.example .env
# .env-এ database configure করুন; MySQL হলে database আগে তৈরি করুন।
php artisan migrate
php artisan serve</code></pre>
                </div>
                <p class="doc-note">এটি public GitHub repository ও <code>main</code> branch-এর জন্য। Composer package resolution ব্যর্থ হলে নিচের Git clone পদ্ধতি ব্যবহার করুন।</p>
                <p>Project-এর <code>composer.json</code> local path package <code>tista-php/framework-core</code> require করে; <code>composer install</code> এটি <code>vendor/tista-php/framework-core</code>-এ install করে। Application bootstrap থাকে project root-এর <code>Bootstrap/bootstrap.php</code>-এ। Core package এখনো Packagist-এ publish হয়নি। Root <code>artisan</code> launcher, CLI implementation, এবং development router থাকে application-এর <code>app/Console</code>-এ; framework install-এর আগেও help ও scaffold commands চালানো যায়। Database commands-এর জন্য <code>composer install</code> প্রয়োজন।</p>

                <h3>Repository থেকে local installation</h3>
                <p>বর্তমান source থেকে ব্যবহার করতে repository clone করে dependencies install করুন:</p>
                <div class="code-block">
                    <div class="code-block-bar"><span>Terminal</span><button type="button" data-copy>Copy</button></div>
<pre><code>git clone https://github.com/Dayal574/tista-php.git
cd tista-php
composer install
Copy-Item .env.example .env
php artisan migrate
php artisan serve</code></pre>
                </div>
                <p>ব্রাউজারে খুলুন: <a href="http://127.0.0.1:8000" target="_blank" rel="noreferrer">http://127.0.0.1:8000</a></p>

                <h3>Packagist package publish করার প্রস্তুতি</h3>
                <p>Maintainer package publish করলে নিশ্চিত করবেন:</p>
                <ol>
                    <li><code>composer.json</code>-এ package name <code>tista-php/framework</code></li>
                    <li>PHP requirement <code>^8.4</code></li>
                    <li>GitHub repository Composer বা Packagist webhook দিয়ে যুক্ত</li>
                    <li>Semantic version tag，例如 <code>v0.1.0</code></li>
                </ol>
            </section>

            <section id="requirements" class="doc-section">
                <div class="doc-heading">
                    <span>02</span>
                    <h2>Requirements</h2>
                </div>
                <div class="requirement-grid">
                    <div><strong>PHP</strong><span>8.4 বা তার পরের</span></div>
                    <div><strong>Composer</strong><span>2.x recommended</span></div>
                    <div><strong>Database</strong><span>MySQL / MariaDB; SQLite for local tests</span></div>
                    <div><strong>Server</strong><span>Apache, Nginx বা PHP server</span></div>
                </div>
                <p>PHP-তে সংশ্লিষ্ট PDO extension চালু থাকতে হবে: MySQL-এর জন্য <code>pdo_mysql</code>, SQLite-এর জন্য <code>pdo_sqlite</code>। স্থানীয় integration suite SQLite ব্যবহার করে; MySQL/MariaDB production configuration আলাদাভাবে যাচাই করুন।</p>

                <h3>Apache / Nginx document root</h3>
                <p>সবসময় project root নয়—project-এর <code>public/</code> folder document root হবে।</p>
                <div class="code-block">
                    <div class="code-block-bar"><span>Apache / Nginx</span><button type="button" data-copy>Copy</button></div>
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
                    <div class="code-block-bar"><span>.env</span><button type="button" data-copy>Copy</button></div>
<pre><code>APP_NAME="Tista PHP"
APP_URL=http://127.0.0.1:8000
APP_ENV=local
APP_DEBUG=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tista
DB_USERNAME=root
DB_PASSWORD=</code></pre>
                </div>
                <p><code>config/app.php</code>, <code>config/database.php</code>, <code>config/auth.php</code> এবং <code>config/modules.php</code>-এ application mapping manage করা হয়।</p>
                <p>MySQL/MariaDB ব্যবহার করলে <code>DB_DATABASE</code>-এ দেওয়া empty schema আগে তৈরি করুন। SQLite-এর জন্য <code>DB_CONNECTION=sqlite</code> এবং <code>DB_DATABASE=database/database.sqlite</code> দিন; PDO database file তৈরি করবে। এরপর <code>php artisan migrate</code> চালান।</p>

                <h3>Configuration helper</h3>
                <div class="code-block">
                    <div class="code-block-bar"><span>PHP</span><button type="button" data-copy>Copy</button></div>
<pre><code>$name = config('app.name', 'Tista PHP');
$database = config('database.default', 'mysql');</code></pre>
                </div>
            </section>

            <section id="routing" class="doc-section">
                <div class="doc-heading">
                    <span>04</span>
                    <h2>Folder-based Routing</h2>
                </div>
                <p>প্রতিটি public directory-এর <code>index.php</code> URL entry point। Browser সরাসরি PHP file access করবে না।</p>
                <div class="route-table">
                    <div><code>/</code><span>public/index.php</span></div>
                    <div><code>/about</code><span>public/about/index.php</span></div>
                    <div><code>/admin/users</code><span>public/admin/users/index.php</span></div>
                </div>
                <div class="code-block">
                    <div class="code-block-bar"><span>PHP page</span><button type="button" data-copy>Copy</button></div>
<pre><code>&lt;?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/Bootstrap/bootstrap.php';
?&gt;
&lt;h1&gt;&lt;?= e('Welcome') ?&gt;&lt;/h1&gt;</code></pre>
                </div>
            </section>

            <section id="database" class="doc-section">
                <div class="doc-heading">
                    <span>05</span>
                    <h2>Database</h2>
                </div>
                <p>PDO prepared statements ব্যবহার করে function বা optional fluent Query Builder—যেকোনো একটি বা দুটোই ব্যবহার করা যায়।</p>
                <h3>Function helpers</h3>
                <div class="code-block">
                    <div class="code-block-bar"><span>PHP</span><button type="button" data-copy>Copy</button></div>
<pre><code>$user = getRow('users', ['id' =&gt; 10]);
$users = getAll('users', ['status' =&gt; 1]);

insert('users', [
    'name' =&gt; 'Tista',
    'username' =&gt; 'dayal',
    'password' =&gt; password_hash('secret', PASSWORD_DEFAULT),
]);

update('users', ['name' =&gt; 'Updated'], ['id' =&gt; 10]);
delete('users', 10);</code></pre>
                </div>
                <h3>Fluent Query Builder</h3>
                <div class="code-block">
                    <div class="code-block-bar"><span>PHP</span><button type="button" data-copy>Copy</button></div>
<pre><code>$users = DB::table('users')
    ->select('id', 'name')
    ->where('active', 1)
    ->orderBy('name', 'ASC')
    ->get();

$user = DB::table('users')->where('id', 10)->first();</code></pre>
                </div>
            </section>

            <section id="partials" class="doc-section">
                <div class="doc-heading">
                    <span>06</span>
                    <h2>Partials &amp; escaping</h2>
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
            </section>

            <section id="authentication" class="doc-section">
                <div class="doc-heading">
                    <span>07</span>
                    <h2>Authentication</h2>
                </div>
                <div class="code-block">
                    <div class="code-block-bar"><span>PHP</span><button type="button" data-copy>Copy</button></div>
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
                <p><code>has_login()</code> শুধু authentication দেখায়। Server-side authorization-এর জন্য আলাদা <code>has_role()</code> বা permission check প্রয়োজন।</p>
            </section>

            <section id="cli" class="doc-section">
                <div class="doc-heading">
                    <span>08</span>
                    <h2>Artisan CLI</h2>
                </div>
                <div class="command-list">
                    <div><code>php artisan serve</code><span>Local development server</span></div>
                    <div><code>php artisan create:page about --layout --static</code><span>Page ও assets scaffold</span></div>
                    <div><code>php artisan create:controller UserController --resource</code><span>Resource controller scaffold</span></div>
                    <div><code>php artisan create:model User</code><span>Plain optional model</span></div>
                    <div><code>php artisan create:migration create_posts_table</code><span>Timestamped migration</span></div>
                    <div><code>php artisan migrate</code><span>Pending migration run</span></div>
                    <div><code>php artisan migrate:status</code><span>Pending / applied status</span></div>
                    <div><code>php artisan migrate:rollback</code><span>শেষ batch rollback</span></div>
                    <div><code>php artisan db:seed</code><span>Default seeder</span></div>
                    <div><code>php artisan db:seed UserSeeder</code><span>Run only UserSeeder</span></div>
                    <div><code>php artisan optimize:clear</code><span>Tista PHP cache clear</span></div>
                </div>
                <p><code>app/Controllers/Controller.php</code> হলো optional abstract base controller। <code>php artisan create:controller</code> দিয়ে তৈরি controller এটি extend করে। Folder-based routing ব্যবহার করতে controller লাগবে না।</p>
                <h3>Driver-independent migration</h3>
                <p><code>php artisan create:migration create_posts_table</code> চালালে table name-সহ Laravel-style anonymous migration scaffold তৈরি হয়। নতুন migration-এ raw PDO/SQLite/MySQL SQL লেখার প্রয়োজন নেই; <code>Migration</code> extend করে <code>$this-&gt;schema</code> ও <code>Blueprint</code> ব্যবহার করুন। Framework connection ও schema নিজে যুক্ত করে, তাই <code>up()</code>/<code>down()</code>-এ কোনো argument লাগে না। Backend driver অনুযায়ী DDL তৈরি করবে।</p>
                <div class="code-block">
                    <div class="code-block-bar"><span>Migration</span><button type="button" data-copy>Copy</button></div>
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
                <p>Column type হিসেবে <code>id</code>, <code>string</code>, <code>text</code>, <code>integer</code>, <code>bigInteger</code>, <code>boolean</code>, <code>timestamp</code> ও <code>timestamps</code> আছে। Column modifier: <code>nullable()</code>, <code>unique()</code>, এবং scalar <code>default(value)</code>।</p>
                <p>Repository-তে থাকা default migration <code>users</code> table (id, name, username, email, password hash, role, status ও timestamps) তৈরি করে; <code>php artisan migrate</code> চালালে migration runner <code>tista_migrations</code> tracking table-ও তৈরি করে। Migration বা default seeder কোনো user account তৈরি করে না। Seeder একটি named class এবং এর <code>run(): void</code> method-এ কোনো PDO argument লাগে না—framework database connection নিজে inject করে। <code>database/seeders/UserSeeder.php</code>-এ <code>$this-&gt;createUser([...])</code> ব্যবহার করে user তৈরির PHP example comment হিসেবে আছে। নিজের user তথ্য দিয়ে উদাহরণটি সম্পাদনা ও uncomment করে <code>php artisan db:seed UserSeeder</code> চালালেই কেবল user তৈরি হবে। Base helper validation, password hashing ও duplicate protection সামলায়। Seed data বা password <code>.env</code>-এ রাখবেন না এবং আসল credentials source control-এ commit করবেন না।</p>
                <p class="doc-note"><strong>Admin Panel:</strong> <code>tista-php/framework-admin</code> package এবং তার installer এখনো প্রকাশিত/উপলভ্য নয়। তাই <code>install:admin</code> ইচ্ছাকৃতভাবে কোনো Composer dependency বা project file পরিবর্তন করে না এবং সফল installation-ও দাবি করে না।</p>
                <p>Migration প্রতিটি operation-কে transaction-এ চালানোর চেষ্টা করে; MySQL-এর কিছু DDL statement transaction দিয়ে rollback করা যায় না। Rollback সঠিকভাবে কাজ করতে প্রতিটি migration-এর <code>down()</code> method যাচাই করুন।</p>
            </section>

            <section id="security" class="doc-section">
                <div class="doc-heading">
                    <span>09</span>
                    <h2>Security</h2>
                </div>
                <ul class="security-list">
                    <li><strong>PDO Prepared Statements:</strong> Database values bind করুন, SQL-এ concatenate করবেন না।</li>
                    <li><strong>Identifier Validation:</strong> Table ও column names strict allowlist/grammar দিয়ে validate করুন।</li>
                    <li><strong>Output Escaping:</strong> HTML text ও quoted attribute-এ <code>e()</code> ব্যবহার করুন।</li>
                    <li><strong>Password Security:</strong> <code>password_hash()</code> ও <code>password_verify()</code> ব্যবহার করুন।</li>
                    <li><strong>Session Security:</strong> Successful login-এ session ID regenerate করুন।</li>
                    <li><strong>CSRF:</strong> Login ও state-changing form-এ CSRF protection থাকুন।</li>
                    <li><strong>Server Authorization:</strong> UI hide করা authorization নয়—protected action-এ server check রাখুন।</li>
                </ul>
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
