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
 * The meta tag.
 *
 * @see https://www.w3.org/TR/html52/document-metadata.html#the-meta-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Meta extends VoidTag
{
    /**
     * @see https://www.w3.org/TR/html52/document-metadata.html#standard-metadata-names
     */
    public static function data(string $name, string $content): static
    {
        $tag = new static();
        $tag->attributes['name'] = $name;
        $tag->attributes['content'] = $content;
        return $tag;
    }

    /**
     * @see https://www.w3.org/TR/html52/document-metadata.html#pragma-directives
     */
    public static function pragmaDirective(string $name, string $content): static
    {
        $tag = new static();
        $tag->attributes['http-equiv'] = $name;
        $tag->attributes['content'] = $content;
        return $tag;
    }

    /**
     * @see https://www.w3.org/TR/html52/document-metadata.html#specifying-the-documents-character-encoding
     */
    public static function documentEncoding(string $encoding): static
    {
        $tag = new static();
        $tag->attributes['charset'] = $encoding;
        return $tag;
    }

    /**
     * @see https://www.w3.org/TR/html52/document-metadata.html#description
     */
    public static function description(string $content): static
    {
        $tag = new static();
        $tag->attributes['name'] = 'description';
        $tag->attributes['content'] = $content;
        return $tag;
    }

    /**
     * Metadata name
     */
    public function name(?string $name): static
    {
        $new = clone $this;
        $new->attributes['name'] = $name;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/document-metadata.html#dom-htmlmetaelement-httpequiv
     */
    public function httpEquiv(?string $name): static
    {
        $new = clone $this;
        $new->attributes['http-equiv'] = $name;
        return $new;
    }

    /**
     * Value of the element
     */
    public function content(?string $content): static
    {
        $new = clone $this;
        $new->attributes['content'] = $content;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/document-metadata.html#element-attrdef-meta-charset
     */
    public function charset(?string $charset): static
    {
        $new = clone $this;
        $new->attributes['charset'] = $charset;
        return $new;
    }

    protected function getName(): string
    {
        return 'meta';
    }
}
