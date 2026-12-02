<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Blackcube\Html\Tag\Base\ListTag;

/**
 * The menu tag.
 *
 * @see https://html.spec.whatwg.org/multipage/grouping-content.html#the-menu-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Menu extends ListTag
{
    protected function getName(): string
    {
        return 'menu';
    }
}
