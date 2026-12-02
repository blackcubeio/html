<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Widget\RadioList;

use Stringable;

/**
 * An item of the radio list.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class RadioItem
{
    /**
     * @param array<string, mixed> $radioAttributes
     * @param array<string, mixed> $labelAttributes
     */
    public function __construct(
        public int $index,
        public string $name,
        public bool|float|int|string|Stringable|null $value,
        public bool $checked,
        public array $radioAttributes,
        public string $label,
        public bool $encodeLabel,
        public array $labelAttributes,
        public bool $labelWrap,
    ) {}
}
