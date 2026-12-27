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
    <meta name="description" content="Tista PHP - সহজ, lightweight PHP starter kit।">
    <title><?= e(config('app.name', 'Tista PHP')) ?> - Write PHP. Build Faster.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/css/site.css')) ?>">
    <script src="<?= e(asset('assets/js/site.js')) ?>" defer></script>
</head>
<body class="home-page">
<?php getHeader('partials'); ?>

<main>
    <section class="hero">
        <div class="hero-grid">
            <div class="hero-copy">
                <div class="eyebrow"><span class="eyebrow-dot"></span> PHP starter kit <span class="eyebrow-version">v0.1</span></div>
                <h1>লিখুন PHP।<br><span>দ্রুত তৈরি করুন।</span><br>নিয়ন্ত্রণ রাখুন।</h1>
                <p class="hero-lead">ওয়েবসাইট, অ্যাডমিন প্যানেল ও ছোট-মাঝারি অ্যাপ্লিকেশনের জন্য একটি সরল, lightweight PHP foundation—Laravel-এর জটিলতা ছাড়াই।</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="/docs">ডকুমেন্টেশন পড়ুন <span aria-hidden="true">→</span></a>
                    <a class="button button-secondary" href="#installation"><span class="terminal-icon" aria-hidden="true">&gt;_</span> শুরু করুন</a>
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
                        <div class="window-dots"><i></i><i></i><i></i></div>
                        <span>public/index.php</span>
                        <span class="code-language">PHP</span>
                    </div>
<pre><code><span class="code-comment">&lt;?php
// Canonical bootstrap
</span><span class="code-keyword">require_once</span> <span class="code-string">dirname(__DIR__)</span>
    . <span class="code-string">'/Bootstrap/bootstrap.php'</span>;

$users = <span class="code-class">DB</span>::<span class="code-method">table</span>(<span class="code-string">'users'</span>)
    -&gt;<span class="code-method">where</span>(<span class="code-string">'active'</span>, <span class="code-number">1</span>)
    -&gt;<span class="code-method">get</span>();

<span class="code-comment">&lt;!-- হোম পেজের HTML --&gt;</span>
&lt;h1&gt;<span class="code-method">&lt;?= e($title ?? '') ?&gt;</span>&lt;/h1&gt;</code></pre>
                    <div class="code-status"><span><i></i> Ready</span><span>UTF-8</span></div>
                </div>
                <div class="code-shadow-card"></div>
            </div>
        </div>
    </section>

    <section class="philosophy">
        <p><strong>Tista PHP কি?</strong> Laravel-এর বিকল্প নয়—একটি lightweight developer tool। আপনি চাইলে folder-based PHP page, চাইলে optional Controller ও migration ব্যবহার করতে পারবেন। Framework আপনাকে কোনো architecture-এ বাধ্য করবে না।</p>
    </section>

    <section class="feature-section section-shell" id="features">
        <div class="section-heading">
            <div>
                <span class="section-kicker">একটি সহজ foundation</span>
                <h2>দরকারি কাজগুলো সহজ করুন</h2>
            </div>
            <p>বেসিক Core-এ শুধু প্রয়োজনীয় engine। অতিরিক্ত package dependency নয়, আপনার Project-এর full control আপনার হাতে।</p>
        </div>

        <div class="feature-grid">
            <article class="feature-card featured-blue">
                <div class="feature-visual routing-visual">
                    <span>/</span><i></i><span>/about</span><i></i><span>/admin/users</span>
                    <div class="route-boxes"><b>index.php</b><b>index.php</b><b>index.php</b></div>
                </div>
                <div class="feature-copy">
                    <div class="feature-title"><span class="feature-icon">⌁</span><h3>Folder-based Routing</h3></div>
                    <p>প্রতিটি public folder-এর index.php তার entry page। Clean URL এবং predictable structure।</p>
                    <a href="/docs#routing">Routing guide <span>→</span></a>
                </div>
            </article>

            <article class="feature-card">
                <div class="feature-visual database-visual">
                    <div class="db-lines">
                        <span></span><span></span><span></span><span></span>
                    </div>
                    <div class="db-table"><b>users</b><small>id · name · status</small></div>
                </div>
                <div class="feature-copy">
                    <div class="feature-title"><span class="feature-icon">≋</span><h3>Database &amp; Query Builder</h3></div>
                    <p>PDO prepared statements, helper functions এবং chainable fluent query API।</p>
                    <a href="/docs#database">Database guide <span>→</span></a>
                </div>
            </article>

            <article class="feature-card">
                <div class="feature-visual auth-visual">
                    <div class="auth-lock">✓</div>
                    <div class="auth-lines"><span></span><span></span><span></span></div>
                </div>
                <div class="feature-copy">
                    <div class="feature-title"><span class="feature-icon">◎</span><h3>Authentication</h3></div>
                    <p>Session, password hashing, role check ও configurable table mapping।</p>
                    <a href="/docs#authentication">Auth guide <span>→</span></a>
                </div>
            </article>

            <article class="feature-card">
                <div class="feature-visual cli-visual">
                    <div class="cli-window"><b>$ php artisan create:page about</b><span>Created public/about/index.php</span></div>
                </div>
                <div class="feature-copy">
                    <div class="feature-title"><span class="feature-icon">&gt;_</span><h3>Artisan CLI</h3></div>
                    <p>Page, Controller, Migration ও Seeder তৈরি করুন সহজ Artisan commands দিয়ে।</p>
                    <a href="/docs#cli">CLI guide <span>→</span></a>
                </div>
            </article>
        </div>
    </section>

    <section class="installation-section section-shell" id="installation">
        <div class="installation-copy">
            <span class="section-kicker">মাত্র এক কমান্ডে শুরু</span>
            <h2>আপনার PHP project তৈরি করুন</h2>
            <p>Packagist release-এর আগেই GitHub VCS repository থেকে Composer দিয়ে project bootstrap করুন।</p>
        </div>
        <div class="install-terminal">
            <div class="terminal-toolbar"><span></span><span></span><span></span><b>Terminal</b></div>
            <div class="terminal-body">
                <div><span>$</span> composer create-project --repository='{"type":"vcs","url":"https://github.com/Dayal574/tista-php"}' --stability=dev tista-php/framework my-project dev-main</div>
                <div><span>$</span> cd my-project</div>
                <div><span>$</span> php artisan serve</div>
                <small>Running at http://127.0.0.1:8000</small>
            </div>
        </div>
    </section>
</main>

<?php getFooter('partials'); ?>
</body>
</html>
