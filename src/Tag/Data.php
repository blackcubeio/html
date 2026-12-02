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
 * The data tag.
 *
 * @see https://html.spec.whatwg.org/multipage/text-level-semantics.html#the-data-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Data extends NormalTag
{
    use TagContentTrait;

    public function value(?string $value): static
    {
        $new = clone $this;
        $new->attributes['value'] = $value;
        return $new;
    }

    protected function getName(): string
    {
        return 'data';
    }
}
