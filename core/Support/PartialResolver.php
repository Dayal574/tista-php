<?php

declare(strict_types=1);

namespace TistaPHP\Support;

use InvalidArgumentException;
use RuntimeException;

/**
 * Safely resolves and auto-generates reusable PHP templates.
 *
 * @file
 * @package TistaPHP\Support
 * @since 0.1.0
 * @directive internal-only
 * @directive filesystem-public-root-only
 * @directive no-overwrite
 */
final class PartialResolver
{
    public function __construct(private readonly string $publicRoot)
    {
    }

    private function isWithinRoot(string $path, string $root, bool $allowRoot = false): bool
    {
        $normalizedPath = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path), DIRECTORY_SEPARATOR);
        $normalizedRoot = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $root), DIRECTORY_SEPARATOR);
        $caseInsensitive = DIRECTORY_SEPARATOR === '\\';
        $equals = $caseInsensitive
            ? strcasecmp($normalizedPath, $normalizedRoot) === 0
            : $normalizedPath === $normalizedRoot;
        if ($equals) {
            return $allowRoot;
        }
        $prefix = $normalizedRoot . DIRECTORY_SEPARATOR;
        return $caseInsensitive
            ? strncasecmp($normalizedPath, $prefix, strlen($prefix)) === 0
            : str_starts_with($normalizedPath, $prefix);
    }

    public function resolve(string $type, string $name, ?string $directory = null): string
    {
        if (!in_array($type, ['partials', 'components', 'content'], true)) {
            throw new InvalidArgumentException('Invalid reusable file type.');
        }
        if (!preg_match('/^[A-Za-z0-9_-]+$/', $name)) {
            throw new InvalidArgumentException('Invalid reusable file name.');
        }
        $root = realpath($this->publicRoot);
        if ($root === false) {
            throw new RuntimeException('Public directory not found.');
        }

        if ($directory !== null) {
            $relative = str_replace('\\', '/', $directory);
            if ($relative === '' || str_starts_with($relative, '/') ||
                preg_match('/^[A-Za-z]:/', $relative) || str_contains($relative, "\0") ||
                preg_match('~(?:^|/)\.{1,2}(?:/|$)~', $relative) ||
                preg_match('/%2e|%00/i', $relative)) {
                throw new InvalidArgumentException('Invalid reusable directory.');
            }
            $candidate = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative)
                . DIRECTORY_SEPARATOR . $name . '.php';
            $real = realpath($candidate);
            if ($real === false || !is_file($real) || !$this->isWithinRoot($real, $root)) {
                throw new PartialNotFoundException('Partial not found: ' . $directory . '/' . $name . '.php');
            }
            return $real;
        }

        $script = $_SERVER['SCRIPT_FILENAME'] ?? '';
        $current = is_string($script) ? realpath(dirname($script)) : false;
        if ($current === false || !$this->isWithinRoot($current, $root, true)) {
            throw new RuntimeException('Invalid calling page directory.');
        }
        $pageDirectory = $current;
        while (true) {
            $candidate = $current . '/' . $type . '/' . $name . '.php';
            $real = realpath($candidate);
            if ($real !== false && is_file($real) && $this->isWithinRoot($real, $root)) {
                return $real;
            }
            if ($this->isWithinRoot($current, $root, true) &&
                (DIRECTORY_SEPARATOR === '\\'
                    ? strcasecmp($current, $root) === 0
                    : $current === $root)) {
                break;
            }
            $parent = dirname($current);
            if ($parent === $current || !$this->isWithinRoot($parent, $root, true)) {
                break;
            }
            $current = $parent;
        }

        $targetDirectory = $pageDirectory . '/' . $type;
        if (is_link($targetDirectory)) {
            throw new RuntimeException('Reusable directory cannot be a symlink.');
        }
        $targetReal = realpath($targetDirectory);
        if ($targetReal !== false && !$this->isWithinRoot($targetReal, $root)) {
            throw new RuntimeException('Reusable directory escaped the public root.');
        }
        if (!is_dir($targetDirectory) && !mkdir($targetDirectory, 0755, true) && !is_dir($targetDirectory)) {
            throw new RuntimeException('Unable to create reusable directory.');
        }
        $target = $targetDirectory . '/' . $name . '.php';
        if (is_link($target)) {
            throw new RuntimeException('Reusable target cannot be a symlink.');
        }
        if (!is_file($target)) {
            $template = "<?php\n\nif (!defined('APP_BOOTSTRAPPED')) {\n"
                . "    http_response_code(403);\n"
                . "    exit('Direct access denied.');\n"
                . "}\n\n"
                . "// Write your reusable markup here.\n";
            $handle = @fopen($target, 'x');
            if ($handle === false) {
                throw new RuntimeException('Unable to create reusable file.');
            }
            if (fwrite($handle, $template) === false) {
                fclose($handle);
                throw new RuntimeException('Unable to write reusable file.');
            }
            fclose($handle);
        }
        $real = realpath($target);
        if ($real === false || !$this->isWithinRoot($real, $root)) {
            throw new RuntimeException('Reusable file escaped the public root.');
        }
        return $real;
    }
}
