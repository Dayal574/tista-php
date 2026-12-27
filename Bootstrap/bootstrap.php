<?php

declare(strict_types=1);

/**
 * Canonical application bootstrap.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 * @directive public-api
 * @directive security-sensitive
 */

if (defined('APP_BOOTSTRAPPED')) {
    return;
}

define('APP_BOOTSTRAPPED', true);
define('BASEDIR', dirname(__DIR__));

$autoload = BASEDIR . '/vendor/autoload.php';
if (!is_file($autoload)) {
    throw new RuntimeException('Composer dependencies are missing. Run composer install first.');
}
require_once $autoload;

$envFile = BASEDIR . '/.env';
if (is_file($envFile) && class_exists('Dotenv\\Dotenv')) {
    Dotenv\Dotenv::createImmutable(BASEDIR)->safeLoad();
}

$appConfig = is_file(BASEDIR . '/config/app.php')
    ? require BASEDIR . '/config/app.php'
    : [];
$databaseConfig = is_file(BASEDIR . '/config/database.php')
    ? require BASEDIR . '/config/database.php'
    : ['default' => 'mysql', 'connections' => []];
$authConfig = is_file(BASEDIR . '/config/auth.php')
    ? require BASEDIR . '/config/auth.php'
    : [];

$GLOBALS['TISTA_DATABASE'] = new \TistaPHP\Database\Database($databaseConfig);
\TistaPHP\Database\DB::setDatabase($GLOBALS['TISTA_DATABASE']);
if (!class_exists('DB', false)) {
    class_alias(\TistaPHP\Database\DB::class, 'DB');
}

$GLOBALS['TISTA_CONFIG'] = array_replace_recursive(
    ['app' => $appConfig],
    ['database' => $databaseConfig],
    ['auth' => $authConfig]
);

$timezone = $appConfig['timezone'] ?? 'UTC';
if (is_string($timezone) && $timezone !== '') {
    date_default_timezone_set($timezone);
}

if (class_exists(\TistaPHP\Support\ErrorHandler::class)) {
    \TistaPHP\Support\ErrorHandler::register((bool) ($appConfig['debug'] ?? false));
}

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $sessionOptions = [
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => filter_var(
            env('SESSION_SECURE_COOKIE') ?: (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            FILTER_VALIDATE_BOOLEAN
        ),
        'httponly' => true,
        'samesite' => 'Lax',
    ];
    session_set_cookie_params($sessionOptions);
    session_start();
}
