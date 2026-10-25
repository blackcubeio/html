<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag\Base;

use Blackcube\Html\Tag\Tr;

/**
 * Base for table row containers such as "thead", "tbody" and "tfoot".
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
abstract class TableRowsContainerTag extends NormalTag
{
    /**
     * @var Tr[]
     */
    private array $rows = [];

    /**
     * @param Tr ...$rows One or more rows ({@see Tr}).
     */
    public function rows(Tr ...$rows): static
    {
        $new = clone $this;
        $new->rows = $rows;
        return $new;
    }

    /**
     * @param Tr ...$rows One or more rows ({@see Tr}).
     */
    public function addRows(Tr ...$rows): static
    {
        $new = clone $this;
        $new->rows = array_merge($new->rows, $rows);
        return $new;
    }

    protected function generateContent(): string
    {
        return $this->rows
            ? "\n" . implode("\n", $this->rows) . "\n"
            : '';
    }
}
