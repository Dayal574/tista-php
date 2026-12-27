<?php

declare(strict_types=1);

namespace TistaPHP\Support;

use ErrorException;
use Throwable;

/**
 * Converts PHP warnings into exceptions and avoids production trace disclosure.
 *
 * @file
 * @package TistaPHP\Support
 * @since 0.1.0
 * @directive internal-only
 * @directive security-sensitive
 */
final class ErrorHandler
{
    public static function register(bool $debug): void
    {
        set_error_handler(static function (
            int $severity,
            string $message,
            string $file,
            int $line
        ): bool {
            if ((error_reporting() & $severity) === 0) {
                return false;
            }
            throw new ErrorException($message, 0, $severity, $file, $line);
        });

        set_exception_handler(static function (Throwable $exception) use ($debug): void {
            error_log(sprintf(
                '[Tista PHP] Uncaught %s at %s:%d',
                $exception::class,
                basename($exception->getFile()),
                $exception->getLine()
            ));
            if (PHP_SAPI === 'cli') {
                fwrite(STDERR, $debug ? $exception->getMessage() : 'Unhandled application error.');
                fwrite(STDERR, PHP_EOL);
                exit(1);
            }
            if (!headers_sent()) {
                http_response_code(500);
                header('Content-Type: text/html; charset=UTF-8');
            }
            echo $debug
                ? '<h1>Application error</h1><pre>' . htmlspecialchars(
                    $exception->getMessage(),
                    ENT_QUOTES | ENT_SUBSTITUTE,
                    'UTF-8'
                ) . '</pre>'
                : 'An unexpected error occurred.';
        });
    }
}
