<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html;

use Yiisoft\Html\NoEncodeStringableInterface;

/**
 * The `NoEncode` class is designed to wrap content that should not be encoded in HTML tags.
 * For example:
 *
 * ```php
 * // The following will produce "<b><i>hello</i></b>"
 * echo Html:b(NoEncode::string('<i>hello</i>'));
 * ```
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class NoEncode implements NoEncodeStringableInterface
{
    private function __construct(
        private string $string,
    ) {}

    public function __toString(): string
    {
        return $this->string;
    }

    public static function string(string $value): static
    {
        return new static($value);
    }
}
