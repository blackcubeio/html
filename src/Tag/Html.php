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
 * The html tag.
 *
 * @see https://html.spec.whatwg.org/multipage/semantics.html#the-html-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Html extends NormalTag
{
    use TagContentTrait;

    public function lang(?string $lang): static
    {
        $new = clone $this;
        $new->attributes['lang'] = $lang;
        return $new;
    }

    protected function getName(): string
    {
        return 'html';
    }
}
