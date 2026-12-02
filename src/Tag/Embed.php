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
 * The embed tag.
 *
 * @see https://html.spec.whatwg.org/multipage/embedded-content.html#the-embed-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Embed extends VoidTag
{
    public function src(?string $url): static
    {
        $new = clone $this;
        $new->attributes['src'] = $url;
        return $new;
    }

    public function type(?string $type): static
    {
        $new = clone $this;
        $new->attributes['type'] = $type;
        return $new;
    }

    public function width(int|string|null $width): static
    {
        $new = clone $this;
        $new->attributes['width'] = $width;
        return $new;
    }

    public function height(int|string|null $height): static
    {
        $new = clone $this;
        $new->attributes['height'] = $height;
        return $new;
    }

    protected function getName(): string
    {
        return 'embed';
    }
}
