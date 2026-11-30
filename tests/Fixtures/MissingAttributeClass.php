<?php

/**
 * Part of Omega - Serializable Closure Package.
 * php version 8.4
 *
 * @link        https://omega-mvc.github.io
 * @author      Adriano Giovannini <agisoftt@gmail.com>
 * @copyright   Copyright (c) 2024 - 2025 Adriano Giovannini
 * @license     https://www.gnu.org/licenses/gpl-3.0-standalone.html     GPL-3.0-or-later
 * @version     1.0.0
 */

declare(strict_types=1);

namespace Tests\Fixtures;

/**
 * Attribute accepting arbitrary (including non-scalar) arguments.
 *
 * @phpstan-annotation class
 */
#[\Attribute(\Attribute::TARGET_ALL)]
final class MissingAttributeClass
{
    /** Creates the attribute with the given raw arguments. */
    public function __construct(
        public mixed $payload = null,
    ) {
    }
}
