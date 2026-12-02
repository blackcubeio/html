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
 * The dfn tag.
 *
 * @see https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-dfn-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Dfn extends NormalTag
{
    use TagContentTrait;

    protected function getName(): string
    {
        return 'dfn';
    }
}
