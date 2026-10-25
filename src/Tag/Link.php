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
 * The link tag.
 *
 * @see https://www.w3.org/TR/html52/document-metadata.html#the-link-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Link extends VoidTag
{
    public static function toCssFile(string $url): static
    {
        $link = new static();
        $link->attributes['rel'] = 'stylesheet';
        $link->attributes['href'] = $url;
        return $link;
    }

    /**
     * Alias for {@see href}
     */
    public function url(?string $url): static
    {
        return $this->href($url);
    }

    /**
     * @see https://www.w3.org/TR/html52/document-metadata.html#element-attrdef-link-href
     */
    public function href(?string $url): static
    {
        $new = clone $this;
        $new->attributes['href'] = $url;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/document-metadata.html#element-attrdef-link-rel
     */
    public function rel(?string $rel): static
    {
        $new = clone $this;
        $new->attributes['rel'] = $rel;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/document-metadata.html#element-attrdef-link-type
     */
    public function type(?string $type): static
    {
        $new = clone $this;
        $new->attributes['type'] = $type;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/document-metadata.html#element-attrdef-link-title
     */
    public function title(?string $title): static
    {
        $new = clone $this;
        $new->attributes['title'] = $title;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/document-metadata.html#element-attrdef-link-crossorigin
     */
    public function crossOrigin(?string $value): static
    {
        $new = clone $this;
        $new->attributes['crossorigin'] = $value;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/preload/#as-attribute
     */
    public function as(?string $value): static
    {
        $new = clone $this;
        $new->attributes['as'] = $value;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/preload/#link-type-preload
     * @see https://www.w3.org/TR/preload/#as-attribute
     */
    public function preload(string $url, ?string $as = null): static
    {
        $new = clone $this;
        $new->attributes['rel'] = 'preload';
        $new->attributes['href'] = $url;
        if ($as !== null) {
            $new->attributes['as'] = $as;
        }
        return $new;
    }

    protected function getName(): string
    {
        return 'link';
    }
}
