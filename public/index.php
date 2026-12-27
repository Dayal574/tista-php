<?php

declare(strict_types=1);

/**
 * Default public home entry page.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 * @directive public-api
 */

require_once dirname(__DIR__) . '/Bootstrap/bootstrap.php';

?>
<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta
        name="description"
        content="Tista PHP হলো PHP 8.4+ ভিত্তিক lightweight starter framework—folder-based pages, PDO database helpers, migrations, authentication helpers ও Artisan CLI-সহ।"
    >
    <title><?= e(config('app.name', 'Tista PHP')) ?> - Write PHP. Build Faster.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="<?= e(asset('assets/css/site.css')) ?>">
    <script src="<?= e(asset('assets/js/site.js')) ?>" defer></script>
</head>
<body class="home-page">
<?php getHeader('partials'); ?>

<main>
    <section class="hero">
        <div class="hero-grid">
            <div class="hero-copy">
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    PHP starter kit
                    <span class="eyebrow-version">stable v0.1.0</span>
                </div>
                <h1>
                    লিখুন PHP।<br>
                    <span>দ্রুত তৈরি করুন।</span><br>
                    নিয়ন্ত্রণ রাখুন।
                </h1>
                <p class="hero-lead">
                    PHP 8.4+ দিয়ে website, dashboard ও ছোট-মাঝারি application তৈরির একটি স্পষ্ট foundation।
                    Folder-based page, native PHP, দরকারি database tools—কোনো route registry বা ORM বাধ্যতামূলক নয়।
                </p>
                <div class="hero-actions">
                    <a class="button button-primary" href="/docs">
                        ডকুমেন্টেশন পড়ুন
                        <span aria-hidden="true">→</span>
                    </a>
                    <a class="button button-secondary" href="#installation">
                        <span class="terminal-icon" aria-hidden="true">&gt;_</span>
                        শুরু করুন
                    </a>
                </div>
                <div class="hero-note">
                    <span>PHP 8.4+</span>
                    <span>PDO &amp; MySQL / SQLite</span>
                    <span>Composer</span>
                </div>
            </div>

            <div class="hero-code" aria-label="Tista PHP code example">
                <div class="code-window">
                    <div class="code-toolbar">
                        <div class="window-dots">
                            <i></i>
                            <i></i>
                            <i></i>
                        </div>
                        <span>public/index.php</span>
                        <span class="code-language">PHP</span>
                    </div>
                    <pre><code><span class="code-keyword">&lt;?php</span>
<span class="code-keyword">require_once</span> <span class="code-string">dirname(__DIR__)</span>
    . <span class="code-string">'/Bootstrap/bootstrap.php'</span>;

$posts = <span class="code-class">DB</span>::<span class="code-method">table</span>(<span class="code-string">'posts'</span>)
    -&gt;<span class="code-method">where</span>(<span class="code-string">'published'</span>, <span class="code-number">1</span>)
    -&gt;<span class="code-method">latest</span>()
    -&gt;<span class="code-method">get</span>();
?&gt;
&lt;h1&gt;<span class="code-method">&lt;?= e(config('app.name')) ?&gt;</span>&lt;/h1&gt;</code></pre>
                    <div class="code-status">
                        <span><i></i> Ready</span>
                        <span>UTF-8</span>
                    </div>
                </div>
                <div class="code-shadow-card"></div>
            </div>
        </div>
    </section>

    <section class="philosophy">
        <p>
            <strong>Tista PHP কী?</strong>
            এটি Laravel-এর বিকল্প বা পূর্ণাঙ্গ MVC/ORM stack নয়—এটি একটি lightweight starter framework।
            সরাসরি PHP page দিয়ে শুরু করুন, প্রয়োজন হলে Controller, Model, Service, migration ও Query Builder যোগ করুন;
            architecture-এর সিদ্ধান্ত আপনার application-এর হাতে থাকে।
        </p>
    </section>

    <section class="feature-section section-shell" id="features">
        <div class="section-heading">
            <div>
                <span class="section-kicker">একটি সহজ foundation</span>
                <h2>দরকারি কাজগুলো সহজ করুন</h2>
            </div>
            <p>
                একটি application bootstrap-এর সঙ্গে দরকারি routing, database, session/auth helper, reusable template ও CLI tooling—
                বাকি architecture এবং dependency আপনার নিয়ন্ত্রণে।
            </p>
        </div>

        <div class="feature-grid">
            <article class="feature-card featured-blue">
                <div class="feature-visual routing-visual">
                    <span>/</span>
                    <i></i>
                    <span>/about</span>
                    <i></i>
                    <span>/admin/users</span>
                    <div class="route-boxes">
                        <b>index.php</b>
                        <b>index.php</b>
                        <b>index.php</b>
                    </div>
                </div>
                <div class="feature-copy">
                    <div class="feature-title">
                        <span class="feature-icon">⌁</span>
                        <h3>Folder-based Routing</h3>
                    </div>
                    <p>
                        <code>public/about/index.php</code> সরাসরি <code>/about</code> page।
                        আলাদা route registry ছাড়াই URL ও file structure একসঙ্গে বোঝা যায়।
                    </p>
                    <a href="/docs#routing">
                        Routing guide
                        <span>→</span>
                    </a>
                </div>
            </article>

            <article class="feature-card">
                <div class="feature-visual database-visual">
                    <div class="db-lines">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <div class="db-table">
                        <b>users</b>
                        <small>id · name · status</small>
                    </div>
                </div>
                <div class="feature-copy">
                    <div class="feature-title">
                        <span class="feature-icon">≋</span>
                        <h3>Database &amp; Query Builder</h3>
                    </div>
                    <p>
                        MySQL/MariaDB ও SQLite-এ PDO prepared statements।
                        CRUD helper বা chainable Query Builder ব্যবহার করুন—এটি ORM নয়।
                    </p>
                    <a href="/docs#database">
                        Database guide
                        <span>→</span>
                    </a>
                </div>
            </article>

            <article class="feature-card">
                <div class="feature-visual auth-visual">
                    <div class="auth-lock">✓</div>
                    <div class="auth-lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
                <div class="feature-copy">
                    <div class="feature-title">
                        <span class="feature-icon">◎</span>
                        <h3>Authentication</h3>
                    </div>
                    <p>
                        Session-backed login, password verification, rate limit এবং configurable table/column mapping।
                        Protected page-এ authorization আপনাকেই check করতে হবে।
                    </p>
                    <a href="/docs#authentication">
                        Auth guide
                        <span>→</span>
                    </a>
                </div>
            </article>

            <article class="feature-card">
                <div class="feature-visual cli-visual">
                    <div class="cli-window">
                        <b>$ php artisan create:page about</b>
                        <span>Created public/about/index.php</span>
                    </div>
                </div>
                <div class="feature-copy">
                    <div class="feature-title">
                        <span class="feature-icon">&gt;_</span>
                        <h3>Artisan CLI</h3>
                    </div>
                    <p>
                        Page, Controller, Model, Migration ও Seeder scaffold করুন;
                        migration চালান ও database seed করুন CLI দিয়ে।
                    </p>
                    <a href="/docs#cli">
                        CLI guide
                        <span>→</span>
                    </a>
                </div>
            </article>
        </div>
    </section>

    <section class="home-detail-section section-shell" id="why-tista">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Design philosophy</span>
                <h2>কম convention, পরিষ্কার control</h2>
            </div>
            <p>
                প্রথমে PHP-র স্বাভাবিক workflow; প্রকল্প বড় হলে একই application-এ ধাপে ধাপে সংগঠন যোগ করুন।
                কোনো layer ব্যবহার করতে বাধ্য করা হয় না।
            </p>
        </div>
        <div class="detail-card-grid">
            <article class="detail-card">
                <span>01 / PHP first</span>
                <h3>একটি page মানেই একটি PHP file</h3>
                <p>
                    Route table, controller dispatcher বা dependency container ছাড়াই <code>public/</code>-এ page তৈরি করুন।
                    দরকার হলে পরে নিজের routing বা controller convention যোগ করুন।
                </p>
            </article>
            <article class="detail-card">
                <span>02 / Choose your tools</span>
                <h3>Function-first, OOP optional</h3>
                <p>
                    দ্রুত CRUD-এর জন্য global helper; জটিল query-র জন্য fluent Query Builder;
                    application logic-এর জন্য নিজের class। ORM বা model inheritance নেই।
                </p>
            </article>
            <article class="detail-card">
                <span>03 / Small core</span>
                <h3>Framework ও application আলাদা</h3>
                <p>
                    Framework core Composer dependency হিসেবে <code>vendor/</code>-এ থাকে।
                    App-এর config, routes/pages, CLI এবং business logic আপনার project-এ থাকে।
                </p>
            </article>
        </div>
    </section>

    <section class="home-structure section-shell" id="structure">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Project map</span>
                <h2>কোথায় কী থাকবে</h2>
            </div>
            <p>
                ওয়েব থেকে সরাসরি কেবল <code>public/</code> serve করুন।
                Bootstrap, credentials, database এবং framework dependency web root-এর বাইরে থাকে।
            </p>
        </div>
        <div class="home-structure-grid">
            <pre class="structure-tree"><code>my-app/
├── Bootstrap/bootstrap.php
├── app/
│   ├── Console/       Artisan ও dev router
│   ├── Controllers/   ঐচ্ছিক controller
│   ├── Models/        ঐচ্ছিক plain class
│   └── Services/      application logic
├── config/            app, database, auth
├── database/
│   ├── migrations/
│   └── seeders/
├── public/            document root ও PHP pages
├── storage/           runtime data ও cache
├── vendor/            Composer dependencies
├── .env.example
└── artisan</code></pre>
            <div class="structure-notes">
                <article>
                    <h3>Bootstrap &amp; config</h3>
                    <p>
                        <code>Bootstrap/bootstrap.php</code> Composer autoload, environment, config,
                        database facade ও session setup করে।
                    </p>
                </article>
                <article>
                    <h3>Pages &amp; templates</h3>
                    <p>
                        <code>public/</code>-এর folder structure clean URL তৈরি করে।
                        Shared header, footer, component ও content template এখানে রাখা যায়।
                    </p>
                </article>
                <article>
                    <h3>Database &amp; runtime</h3>
                    <p>
                        Schema change <code>database/migrations/</code>-এ, seed class <code>database/seeders/</code>-এ;
                        cache ও module metadata <code>storage/</code>-এ।
                    </p>
                </article>
                <a href="/docs#structure">
                    সম্পূর্ণ project structure দেখুন
                    <span>→</span>
                </a>
            </div>
        </div>
    </section>

    <section class="home-capabilities section-shell" id="capabilities">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Built-in toolkit</span>
                <h2>দৈনন্দিন কাজের জন্য যা আছে</h2>
            </div>
            <p>
                Starter-এর প্রতিটি অংশ bootstrap এবং Composer core-এর সঙ্গে কাজ করে;
                প্রয়োজনের বাইরে package বা convention চাপিয়ে দেয় না।
            </p>
        </div>
        <div class="capability-list">
            <article>
                <b>Configuration</b>
                <p>
                    <code>.env</code> ও <code>config/*.php</code>;
                    <code>env()</code> এবং <code>config()</code> দিয়ে মান পড়ুন।
                </p>
            </article>
            <article>
                <b>Request &amp; response helpers</b>
                <p>
                    Request method/path/input, redirect, URL/asset generation, HTML escaping,
                    old input ও CSRF token helper।
                </p>
            </article>
            <article>
                <b>Database lifecycle</b>
                <p>
                    PDO connection, prepared CRUD helpers, transaction, Query Builder,
                    migration history ও named seeder।
                </p>
            </article>
            <article>
                <b>Page scaffolding</b>
                <p>
                    CLI দিয়ে nested page, optional layout/assets, controller/model,
                    migration ও seeder scaffold করুন।
                </p>
            </article>
            <article>
                <b>Deployment examples</b>
                <p>
                    PHP built-in development server, Apache rewrite rules এবং Nginx configuration example।
                    Production-এ document root হবে <code>public/</code>।
                </p>
            </article>
            <article>
                <b>Test suite</b>
                <p>
                    <code>composer test</code> দিয়ে SQLite integration suite চালান;
                    MySQL ও production server deployment-এ আলাদাভাবে যাচাই করুন।
                </p>
            </article>
        </div>
        <p class="capability-note">
            <strong>ইচ্ছাকৃত সীমা:</strong>
            full router/controller dispatcher, ORM, automatic validation, authorization middleware/policy,
            flash-message system এবং Admin Panel এখানে নেই।
            <a href="/docs#security">নিরাপত্তা ও সীমাবদ্ধতা</a> দেখুন।
        </p>
    </section>

    <section class="installation-section section-shell" id="installation">
        <div class="installation-copy">
            <span class="section-kicker">শুরু করুন · stable v0.1.0</span>
            <h2>Composer দিয়ে project তৈরি করুন</h2>
            <p>
                PHP 8.4+, Composer 2 এবং MySQL/MariaDB বা SQLite প্রস্তুত রাখুন।
                Environment file কপি করে database configure করার পর migration চালান।
            </p>
            <p class="install-platform-note">
                Windows PowerShell-এ <code>Copy-Item .env.example .env</code>;
                macOS/Linux-এ <code>cp .env.example .env</code> ব্যবহার করুন।
            </p>
            <a class="text-link" href="/docs#installation">
                সম্পূর্ণ installation guide
                <span>→</span>
            </a>
        </div>
        <div class="install-terminal">
            <div class="terminal-toolbar"><span></span><span></span><span></span><b>Terminal</b></div>
            <div class="terminal-body">
                <div>
                    <span>$</span>
                    composer create-project dayal/tistaphp my-app
                </div>
                <div>
                    <span>$</span>
                    cd my-app
                </div>
                <div>
                    <span>$</span>
                    composer install
                </div>
                <div>
                    <span>$</span>
                    php artisan migrate
                </div>
                <div>
                    <span>$</span>
                    php artisan serve
                </div>
                <small>Running at http://127.0.0.1:8000</small>
            </div>
        </div>
    </section>

    <section class="home-next section-shell">
        <div>
            <span class="section-kicker">Next step</span>
            <h2>নিজের মতো করে গড়ুন</h2>
            <p>Installation থেকে helper parameter, migration API ও CLI command—ব্যবহারের আগে পূর্ণ নির্দেশিকা দেখে নিন।</p>
        </div>
        <a class="button button-primary" href="/docs">
            সম্পূর্ণ Documentation
            <span aria-hidden="true">→</span>
        </a>
    </section>
</main>

<?php getFooter('partials'); ?>
</body>
</html>
