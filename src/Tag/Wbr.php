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
 * The wbr tag.
 *
 * @see https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-wbr-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Wbr extends VoidTag
{
    protected function getName(): string
    {
        return 'wbr';
    }
}
