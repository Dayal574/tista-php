<?php

declare(strict_types=1);

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Direct access denied.');
}

/** @directive output:included-php */

?>
<footer class="site-footer">
    <div class="footer-shell">
        <div class="footer-brand">
            <a class="brand" href="/">
                <span class="brand-mark">
                    <b>T</b>
                </span>
                <span>Tista PHP</span>
            </a>
            <p>Write PHP. Build Faster.<br>Stay in Control.</p>
        </div>
        <div class="footer-column">
            <h3>Documentation</h3>
            <a href="/docs#installation">Installation</a>
            <a href="/docs#routing">Routing</a>
            <a href="/docs#database">Database</a>
            <a href="/docs#cli">CLI</a>
        </div>
        <div class="footer-column">
            <h3>Framework</h3>
            <a href="/docs#authentication">Authentication</a>
            <a href="/docs#partials">Partials</a>
            <a href="/docs#security">Security</a>
            <a href="/docs#configuration">Configuration</a>
        </div>
        <div class="footer-column">
            <h3>Community</h3>
            <a href="https://github.com/Dayal574/tista-php" target="_blank" rel="noreferrer">GitHub</a>
            <a href="https://github.com/Dayal574/tista-php/issues" target="_blank" rel="noreferrer">Issues</a>
            <a href="https://packagist.org/packages/dayal/tistaphp" target="_blank" rel="noreferrer">Packagist</a>
        </div>
    </div>
    <div class="footer-bottom">
        <span>© <?= e((string) date('Y')) ?> Tista PHP</span>
        <div>
            <a href="/docs#security">Security</a>
            <a href="/docs#installation">Stable: v0.1.0</a>
        </div>
    </div>
</footer>
