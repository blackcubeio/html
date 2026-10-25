<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Blackcube\Html\Tag\Base\TableRowsContainerTag;

/**
 * The tbody tag.
 *
 * @see https://www.w3.org/TR/html52/tabular-data.html#the-tbody-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Tbody extends TableRowsContainerTag
{
    protected function getName(): string
    {
        return 'tbody';
    }
}
