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
 * The area tag.
 *
 * @see https://html.spec.whatwg.org/multipage/image-maps.html#the-area-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Area extends VoidTag
{
    public function alt(?string $text): static
    {
        $new = clone $this;
        $new->attributes['alt'] = $text;
        return $new;
    }

    public function coords(?string $coords): static
    {
        $new = clone $this;
        $new->attributes['coords'] = $coords;
        return $new;
    }

    public function download(?string $value): static
    {
        $new = clone $this;
        $new->attributes['download'] = $value;
        return $new;
    }

    public function href(?string $url): static
    {
        $new = clone $this;
        $new->attributes['href'] = $url;
        return $new;
    }

    public function hreflang(?string $lang): static
    {
        $new = clone $this;
        $new->attributes['hreflang'] = $lang;
        return $new;
    }

    public function referrerpolicy(?string $policy): static
    {
        $new = clone $this;
        $new->attributes['referrerpolicy'] = $policy;
        return $new;
    }

    public function rel(?string $rel): static
    {
        $new = clone $this;
        $new->attributes['rel'] = $rel;
        return $new;
    }

    public function shape(?string $shape): static
    {
        $new = clone $this;
        $new->attributes['shape'] = $shape;
        return $new;
    }

    public function target(?string $target): static
    {
        $new = clone $this;
        $new->attributes['target'] = $target;
        return $new;
    }

    public function type(?string $type): static
    {
        $new = clone $this;
        $new->attributes['type'] = $type;
        return $new;
    }

    protected function getName(): string
    {
        return 'area';
    }
}
