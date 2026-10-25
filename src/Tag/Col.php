<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Blackcube\Html\Tag\Base\VoidTag;

/**
 * The col tag.
 *
 * @see https://www.w3.org/TR/html52/tabular-data.html#the-col-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Col extends VoidTag
{
    /**
     * @param int|null $number The number of consecutive columns the `<col>` element spans.
     */
    public function span(?int $number): static
    {
        $new = clone $this;
        $new->attributes['span'] = $number;
        return $new;
    }

    protected function getName(): string
    {
        return 'col';
    }
}
