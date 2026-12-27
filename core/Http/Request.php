<?php

declare(strict_types=1);

namespace TistaPHP\Http;

/**
 * Lightweight HTTP request accessor.
 *
 * @file
 * @package TistaPHP\Http
 * @since 0.1.0
 * @directive internal-only
 */
final class Request
{
    public function method(): string
    {
        return requestMethod();
    }

    public function path(): string
    {
        return requestPath();
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return input($key, $default);
    }
}
