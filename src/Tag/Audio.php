<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Blackcube\Html\Tag\Base\MediaTag;

/**
 * The audio tag.
 *
 * @see https://html.spec.whatwg.org/multipage/media.html#the-audio-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Audio extends MediaTag
{
    protected function getName(): string
    {
        return 'audio';
    }
}
