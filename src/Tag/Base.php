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
 * The base tag.
 *
 * @see https://html.spec.whatwg.org/multipage/document-metadata.html#the-base-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Base extends VoidTag
{
    public function href(?string $url): static
    {
        $new = clone $this;
        $new->attributes['href'] = $url;
        return $new;
    }

    public function target(?string $target): static
    {
        $new = clone $this;
        $new->attributes['target'] = $target;
        return $new;
    }

    protected function getName(): string
    {
        return 'base';
    }
}
