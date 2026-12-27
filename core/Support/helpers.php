<?php

declare(strict_types=1);

/**
 * Core function-oriented developer API.
 *
 * @file
 * @package TistaPHP\Support
 * @since 0.1.0
 *
 * @directive public-api
 */

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        $config = $GLOBALS['TISTA_CONFIG'] ?? [];
        $segments = explode('.', $key);
        $value = $config;
        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }
}

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, $_ENV)) {
            return $_ENV[$key];
        }
        if (array_key_exists($key, $_SERVER)) {
            return $_SERVER[$key];
        }
        $value = getenv($key);
        return $value === false ? $default : $value;
    }
}

if (!function_exists('e')) {
    /**
     * Escape scalar data for HTML text and quoted attribute contexts.
     *
     * @param mixed $value Scalar, Stringable, or null value.
     * @throws InvalidArgumentException For unsupported values.
     * @directive public-api
     * @directive security-sensitive
     */
    function e(mixed $value): string
    {
        if ($value !== null && !is_scalar($value) && !($value instanceof Stringable)) {
            throw new InvalidArgumentException(
                'HTML output escaping expects a scalar, Stringable, or null value.'
            );
        }
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $base = rtrim((string) config('app.url', ''), '/');
        if ($path === '') {
            return $base !== '' ? $base : '/';
        }
        if (preg_match('/[\r\n\0\\\\]/', $path) ||
            preg_match('/^(?:[a-z][a-z0-9+.-]*:|\/\/)/i', $path) ||
            preg_match('~(?:^|/)\.\.(?:/|$)~', rawurldecode(parse_url($path, PHP_URL_PATH) ?: ''))) {
            throw new InvalidArgumentException('Invalid relative URL path.');
        }
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        if ($path === '' || preg_match('/[\r\n\0\\\\]/', $path) ||
            preg_match('/^(?:[a-z][a-z0-9+.-]*:|\/\/)/i', $path) ||
            preg_match('~(?:^|/)\.\.(?:/|$)~', rawurldecode(parse_url($path, PHP_URL_PATH) ?: ''))) {
            throw new InvalidArgumentException('Invalid asset path.');
        }
        $assetBase = config('app.asset_url');
        if (is_string($assetBase) && $assetBase !== '') {
            return rtrim($assetBase, '/') . '/' . ltrim($path, '/');
        }
        return url(ltrim($path, '/'));
    }
}

if (!function_exists('redirect')) {
    function redirect(string $to, int $status = 302): never
    {
        if (!in_array($status, [300, 301, 302, 303, 307, 308], true)) {
            throw new InvalidArgumentException('Redirect status must be a 3xx status.');
        }
        if (preg_match('/[\r\n\0\\\\]/', $to)) {
            throw new InvalidArgumentException('Redirect URL contains invalid control characters.');
        }
        if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $to)) {
            $destination = parse_url($to);
            $origin = parse_url((string) config('app.url', ''));
            if (!is_array($destination) || !is_array($origin) ||
                strtolower((string) ($destination['scheme'] ?? '')) !== strtolower((string) ($origin['scheme'] ?? '')) ||
                strtolower((string) ($destination['host'] ?? '')) !== strtolower((string) ($origin['host'] ?? '')) ||
                ($destination['port'] ?? null) !== ($origin['port'] ?? null)) {
                throw new InvalidArgumentException('External redirects are not allowed.');
            }
        } elseif (str_starts_with($to, '//') ||
            preg_match('~(?:^|/)\.\.(?:/|$)~', rawurldecode(parse_url($to, PHP_URL_PATH) ?: ''))) {
            throw new InvalidArgumentException('Redirect destination must be same-origin and traversal-free.');
        }
        header('Location: ' . $to, true, $status);
        exit;
    }
}

if (!function_exists('requestMethod')) {
    function requestMethod(): string
    {
        $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        return preg_match('/^[A-Z]+$/', $method) ? $method : 'GET';
    }
}

if (!function_exists('requestPath')) {
    function requestPath(): string
    {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $path = parse_url($uri, PHP_URL_PATH);
        $path = is_string($path) ? $path : '/';
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('input')) {
    function input(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, $_POST)) {
            return $_POST[$key];
        }
        return $_GET[$key] ?? $default;
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = null): mixed
    {
        $normalized = strtolower($key);
        if (str_contains($normalized, 'password') ||
            str_contains($normalized, 'secret') ||
            str_contains($normalized, 'token') ||
            str_contains($normalized, 'authorization')) {
            return $default;
        }
        $old = $_SESSION['_old_input'] ?? [];
        return is_array($old) && array_key_exists($key, $old) ? $old[$key] : $default;
    }
}

if (!function_exists('csrfToken')) {
    function csrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new RuntimeException('An active session is required for CSRF protection.');
        }
        if (!isset($_SESSION['_tista_csrf']) || !is_string($_SESSION['_tista_csrf'])) {
            $_SESSION['_tista_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_tista_csrf'];
    }
}

if (!function_exists('csrfField')) {
    function csrfField(): string
    {
        return '<input type="hidden" name="_token" value="' . e(csrfToken()) . '">';
    }
}

if (!function_exists('verifyCsrf')) {
    function verifyCsrf(?string $token = null): bool
    {
        $expected = $_SESSION['_tista_csrf'] ?? null;
        $provided = $token ?? (isset($_POST['_token']) && is_string($_POST['_token']) ? $_POST['_token'] : null);
        return is_string($expected) && is_string($provided) && hash_equals($expected, $provided);
    }
}

if (!function_exists('tistaPartial')) {
    function tistaPartial(string $type, string $name, ?string $directory = null): void
    {
        $root = defined('BASEDIR') ? BASEDIR : dirname(__DIR__, 2);
        $resolver = new \TistaPHP\Support\PartialResolver($root . '/public');
        $file = $resolver->resolve($type, $name, $directory);
        require $file;
    }
}

if (!function_exists('getHeader')) {
    function getHeader(?string $directory = null): void
    {
        tistaPartial('partials', 'header', $directory);
    }
}

if (!function_exists('getFooter')) {
    function getFooter(?string $directory = null): void
    {
        tistaPartial('partials', 'footer', $directory);
    }
}

if (!function_exists('getSidebar')) {
    function getSidebar(?string $directory = null): void
    {
        tistaPartial('partials', 'sidebar', $directory);
    }
}

if (!function_exists('getPartial')) {
    function getPartial(string $directory, string $name): void
    {
        tistaPartial('partials', $name, $directory);
    }
}

if (!function_exists('getComponent')) {
    function getComponent(string $directory, string $name): void
    {
        tistaPartial('components', $name, $directory);
    }
}

if (!function_exists('getContent')) {
    function getContent(string $directory, string $name): void
    {
        tistaPartial('content', $name, $directory);
    }
}
