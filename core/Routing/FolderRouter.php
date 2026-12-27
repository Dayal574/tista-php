<?php

declare(strict_types=1);

namespace TistaPHP\Routing;

use RuntimeException;

/**
 * Resolves clean folder URLs to public/index.php entry files.
 *
 * @file
 * @package TistaPHP\Routing
 * @since 0.1.0
 * @directive internal-only
 * @directive filesystem-public-root-only
 */
final class FolderRouter
{
    public function __construct(private readonly string $publicRoot)
    {
    }

    public function resolve(string $path): ?string
    {
        $publicRoot = realpath($this->publicRoot);
        if ($publicRoot === false) {
            throw new RuntimeException('Public directory not found.');
        }
        $path = rawurldecode($path);
        if ($path === '' || $path === '/') {
            $candidate = $publicRoot . DIRECTORY_SEPARATOR . 'index.php';
        } else {
            if (str_contains($path, "\0") || str_contains($path, '\\') ||
                preg_match('~(?:^|/)\.{1,2}(?:/|$)~', $path) ||
                str_contains($path, '.php')) {
                return null;
            }
            $candidate = $publicRoot . DIRECTORY_SEPARATOR .
                trim($path, '/') . DIRECTORY_SEPARATOR . 'index.php';
        }
        $real = realpath($candidate);
        if ($real === false || !is_file($real) || !$this->isWithin($real, $publicRoot)) {
            return null;
        }
        if (basename($real) !== 'index.php') {
            return null;
        }
        return $real;
    }

    private function isWithin(string $path, string $root): bool
    {
        $path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
        $root = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $root), DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR;
        return DIRECTORY_SEPARATOR === '\\'
            ? strncasecmp($path, $root, strlen($root)) === 0
            : str_starts_with($path, $root);
    }
}
