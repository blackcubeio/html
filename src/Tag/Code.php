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
 * The code tag.
 *
 * @see https://www.w3.org/TR/html52/textlevel-semantics.html#the-code-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Code extends NormalTag
{
    use TagContentTrait;

    protected function getName(): string
    {
        return 'code';
    }
}
