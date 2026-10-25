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
 * The br tag.
 *
 * @see https://www.w3.org/TR/html52/textlevel-semantics.html#the-br-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Br extends VoidTag
{
    protected function getName(): string
    {
        return 'br';
    }
}
