<?php

declare(strict_types=1);

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Direct access denied.');
}

/** @directive output:included-php */

?>
<header class="site-header">
    <div class="nav-shell">
        <a class="brand" href="/" aria-label="Tista PHP home">
            <span class="brand-mark" aria-hidden="true">
                <b>T</b>
            </span>
            <span>Tista PHP</span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <nav class="main-nav" aria-label="Primary navigation">
            <a href="/docs">Documentation</a>
            <a href="/#features">Features</a>
            <a href="/docs#cli">CLI</a>
            <a href="/docs#installation">Installation</a>
            <a
                href="https://github.com/Dayal574/tista-php"
                target="_blank"
                rel="noreferrer"
            >
                GitHub
            </a>
        </nav>
        <a class="nav-cta" href="/docs#installation">
            Get started
            <span>→</span>
        </a>
    </div>
</header>
