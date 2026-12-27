<?php

declare(strict_types=1);

namespace TistaPHP\Http;

/**
 * Lightweight HTTP response helpers.
 *
 * @file
 * @package TistaPHP\Http
 * @since 0.1.0
 * @directive internal-only
 */
final class Response
{
    public function status(int $status): never
    {
        http_response_code($status);
        exit;
    }

    public function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
        exit;
    }
}
