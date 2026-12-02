<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Blackcube\Html\Tag\Base\NormalTag;
use Blackcube\Html\Tag\Base\TagContentTrait;

/**
 * The figcaption tag.
 *
 * @see https://html.spec.whatwg.org/multipage/grouping-content.html#the-figcaption-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Figcaption extends NormalTag
{
    use TagContentTrait;

    protected function getName(): string
    {
        return 'figcaption';
    }
}
