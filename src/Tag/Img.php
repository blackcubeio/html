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
 * The img tag.
 *
 * @see https://www.w3.org/TR/html52/semantics-embedded-content.html#the-img-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Img extends VoidTag
{
    public function url(?string $url): static
    {
        return $this->src($url);
    }

    public function src(?string $url): static
    {
        $new = clone $this;
        $new->attributes['src'] = $url;
        return $new;
    }

    public function srcset(?string ...$items): static
    {
        $items = array_filter($items, static fn($item) => $item !== null);

        $new = clone $this;
        $new->attributes['srcset'] = $items ? implode(',', $items) : null;
        return $new;
    }

    /**
     * @param array<string, string> $data
     */
    public function srcsetData(array $data): static
    {
        $new = clone $this;

        $items = [];
        foreach ($data as $descriptor => $url) {
            $items[] = $url . ' ' . $descriptor;
        }
        $new->attributes['srcset'] = $items ? implode(',', $items) : null;

        return $new;
    }

    public function alt(?string $text): static
    {
        $new = clone $this;
        $new->attributes['alt'] = $text;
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

    public function size(int|string|null $width, int|string|null $height): static
    {
        $new = clone $this;
        $new->attributes['width'] = $width;
        $new->attributes['height'] = $height;
        return $new;
    }

    public function loading(?string $loading): static
    {
        $new = clone $this;
        $new->attributes['loading'] = $loading;
        return $new;
    }

    protected function getName(): string
    {
        return 'img';
    }
}
