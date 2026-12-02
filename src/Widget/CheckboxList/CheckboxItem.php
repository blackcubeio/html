<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Widget\CheckboxList;

use Stringable;

/**
 * An item of the checkbox list.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class CheckboxItem
{
    /**
     * @param array<string, mixed> $checkboxAttributes
     * @param array<string, mixed> $labelAttributes
     */
    public function __construct(
        public int $index,
        public string $name,
        public bool|float|int|string|Stringable|null $value,
        public bool $checked,
        public array $checkboxAttributes,
        public string $label,
        public bool $encodeLabel,
        public array $labelAttributes,
        public bool $labelWrap,
    ) {}
}
