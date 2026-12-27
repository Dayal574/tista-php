<?php

declare(strict_types=1);

namespace TistaPHP\Support;

use RuntimeException;

/**
 * Raised when an explicitly requested reusable file does not exist.
 *
 * @file
 * @package TistaPHP\Support
 * @since 0.1.0
 * @directive public-api
 */
final class PartialNotFoundException extends RuntimeException
{
}
