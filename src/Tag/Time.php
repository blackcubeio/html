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
 * The time tag.
 *
 * @see https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-time-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Time extends NormalTag
{
    use TagContentTrait;

    public function datetime(?string $datetime): static
    {
        $new = clone $this;
        $new->attributes['datetime'] = $datetime;
        return $new;
    }

    protected function getName(): string
    {
        return 'time';
    }
}
