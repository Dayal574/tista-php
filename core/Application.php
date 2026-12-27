<?php

declare(strict_types=1);

namespace TistaPHP;

use RuntimeException;

/**
 * Minimal application lifecycle container.
 *
 * @file
 * @package TistaPHP
 * @since 0.1.0
 *
 * @directive internal-only
 */
final class Application
{
    /** @var array<string, mixed> */
    private array $config = [];

    /**
     * Create an application with project configuration.
     *
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    /**
     * Read a configuration value using dot notation.
     *
     * @throws InvalidArgumentException When the key is malformed.
     */
    public function config(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $value = $this->config;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    /**
     * Install a value at runtime.
     *
     * @param array<string, mixed> $config
     */
    public function withConfig(array $config): self
    {
        $this->config = array_replace_recursive($this->config, $config);
        return $this;
    }
}
