<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag\Base;

/**
 * Base for table cell tags such as "td" and "th".
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
abstract class TableCellTag extends NormalTag
{
    use TagContentTrait;

    /**
     * Number of columns that the cell is to span.
     */
    public function colSpan(?int $number): static
    {
        $new = clone $this;
        $new->attributes['colspan'] = $number;
        return $new;
    }

    /**
     * Number of rows that the cell is to span.
     */
    public function rowSpan(?int $number): static
    {
        $new = clone $this;
        $new->attributes['rowspan'] = $number;
        return $new;
    }
}
