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
 * The a tag.
 *
 * @see https://www.w3.org/TR/html52/textlevel-semantics.html#the-a-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class A extends NormalTag
{
    use TagContentTrait;

    /**
     * @see https://www.w3.org/TR/html52/links.html#element-attrdef-a-href
     */
    public function href(?string $href): static
    {
        $new = clone $this;
        $new->attributes['href'] = $href;
        return $new;
    }

    /**
     * Alias for {@see href}
     */
    public function url(?string $url): static
    {
        return $this->href($url);
    }

    public function mailto(?string $mail): static
    {
        return $this->href($mail === null ? null : 'mailto:' . $mail);
    }

    public function nofollow(): static
    {
        return $this->rel('nofollow');
    }

    /**
     * @see https://www.w3.org/TR/html52/links.html#element-attrdef-a-rel
     */
    public function rel(?string $rel): static
    {
        $new = clone $this;
        $new->attributes['rel'] = $rel;
        return $new;
    }

    /**
     * Default browsing context for hyperlink navigation
     *
     * @see https://www.w3.org/TR/html52/browsers.html#valid-browsing-context-names-or-keywords
     */
    public function target(?string $contextName): static
    {
        $new = clone $this;
        $new->attributes['target'] = $contextName;
        return $new;
    }

    protected function getName(): string
    {
        return 'a';
    }
}
