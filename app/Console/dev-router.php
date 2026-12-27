<?php

declare(strict_types=1);

/**
 * PHP built-in server router for clean folder URLs.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 * @directive internal-only
 * @directive filesystem-public-root-only
 */

$documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
$publicRoot = is_string($documentRoot) && $documentRoot !== ''
    ? realpath($documentRoot)
    : false;
$normalizedRoot = $publicRoot === false
    ? false
    : rtrim(str_replace('/', DIRECTORY_SEPARATOR, $publicRoot), DIRECTORY_SEPARATOR);
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestPath = is_string($requestPath) ? $requestPath : '/';
$decodedPath = rawurldecode($requestPath);

if ($publicRoot === false ||
    str_contains($decodedPath, "\0") ||
    str_contains($decodedPath, '\\') ||
    str_starts_with($decodedPath, '//') ||
    preg_match('~(?:^|/)\.{1,2}(?:/|$)~', $decodedPath) ||
    preg_match('~(?:^|/)(?:partials|components|content)(?:/|$)~i', $decodedPath) ||
    preg_match('~(?:^|/)\.(?!well-known(?:/|$))~', $decodedPath) ||
    preg_match('/\.php(?:$|\/)/i', $decodedPath)) {
    http_response_code(404);
    echo 'Not Found';
    return true;
}

$file = $publicRoot . str_replace('/', DIRECTORY_SEPARATOR, $decodedPath);
$realFile = realpath($file);
if ($requestPath !== '/' && $realFile !== false && is_file($realFile) &&
    (DIRECTORY_SEPARATOR === '\\'
        ? strncasecmp(
            str_replace('/', DIRECTORY_SEPARATOR, $realFile),
            $normalizedRoot . DIRECTORY_SEPARATOR,
            strlen($normalizedRoot . DIRECTORY_SEPARATOR)
        ) === 0
        : str_starts_with(str_replace('/', DIRECTORY_SEPARATOR, $realFile), $normalizedRoot . DIRECTORY_SEPARATOR))) {
    return false;
}

$directory = $publicRoot . str_replace('/', DIRECTORY_SEPARATOR, rtrim($decodedPath, '/'));
$candidate = $decodedPath === '/'
    ? $publicRoot . DIRECTORY_SEPARATOR . 'index.php'
    : $directory . DIRECTORY_SEPARATOR . 'index.php';
$real = realpath($candidate);

if ($real !== false &&
    (DIRECTORY_SEPARATOR === '\\'
        ? strncasecmp(
            str_replace('/', DIRECTORY_SEPARATOR, $real),
            $normalizedRoot . DIRECTORY_SEPARATOR,
            strlen($normalizedRoot . DIRECTORY_SEPARATOR)
        ) === 0
        : str_starts_with(str_replace('/', DIRECTORY_SEPARATOR, $real), $normalizedRoot . DIRECTORY_SEPARATOR)) &&
    is_file($real) &&
    basename($real) === 'index.php') {
    $previousScriptFilename = $_SERVER['SCRIPT_FILENAME'] ?? null;
    $_SERVER['SCRIPT_FILENAME'] = $real;
    try {
        require $real;
    } finally {
        if ($previousScriptFilename === null) {
            unset($_SERVER['SCRIPT_FILENAME']);
        } else {
            $_SERVER['SCRIPT_FILENAME'] = $previousScriptFilename;
        }
    }
    return true;
}

http_response_code(404);
echo 'Not Found';
return true;
