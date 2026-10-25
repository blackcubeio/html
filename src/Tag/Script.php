<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use LogicException;
use Stringable;
use Blackcube\Html\Tag\Base\NormalTag;

use function get_debug_type;
use function is_string;
use function sprintf;

/**
 * The script tag.
 *
 * @see https://www.w3.org/TR/html52/semantics-scripting.html#the-script-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Script extends NormalTag
{
    private string $content = '';
    private ?Noscript $noscript = null;

    /**
     * @see https://www.w3.org/TR/html52/semantics-scripting.html#script-content-restrictions
     *
     * @param string|Stringable $content Tag content.
     */
    public function content(string|Stringable $content): static
    {
        $new = clone $this;
        $new->content = (string) $content;
        return $new;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    /**
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Global_attributes/nonce
     */
    public function nonce(?string $nonce): static
    {
        $new = clone $this;

        if ($nonce === null) {
            unset($new->attributes['nonce']);
        } else {
            $new->attributes['nonce'] = $nonce;
        }

        return $new;
    }

    public function getNonce(): ?string
    {
        $nonce = $this->attributes['nonce'] ?? null;

        if (is_string($nonce) || $nonce === null) {
            return $nonce;
        }

        throw new LogicException(
            sprintf(
                'Nonce should be string or null. Got %s.',
                get_debug_type($nonce),
            ),
        );
    }

    /**
     * Alias for {@see src}
     */
    public function url(?string $url): static
    {
        return $this->src($url);
    }

    /**
     * @see https://www.w3.org/TR/html52/semantics-scripting.html#element-attrdef-script-src
     */
    public function src(?string $url): static
    {
        $new = clone $this;
        $new->attributes['src'] = $url;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/semantics-scripting.html#element-attrdef-script-type
     */
    public function type(?string $type): static
    {
        $new = clone $this;
        $new->attributes['type'] = $type;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/semantics-scripting.html#element-attrdef-script-charset
     */
    public function charset(?string $charset): static
    {
        $new = clone $this;
        $new->attributes['charset'] = $charset;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/semantics-scripting.html#element-attrdef-script-async
     */
    public function async(bool $async = true): static
    {
        $new = clone $this;
        $new->attributes['async'] = $async;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/semantics-scripting.html#element-attrdef-script-defer
     */
    public function defer(bool $defer = true): static
    {
        $new = clone $this;
        $new->attributes['defer'] = $defer;
        return $new;
    }

    public function noscript(string|Stringable|null $content): static
    {
        $new = clone $this;
        $new->noscript = $content === null ? null : (new Noscript())->content($content);
        return $new;
    }

    public function noscriptTag(?Noscript $noscript): static
    {
        $new = clone $this;
        $new->noscript = $noscript;
        return $new;
    }

    protected function getName(): string
    {
        return 'script';
    }

    /**
     * @return string Obtain tag content.
     */
    protected function generateContent(): string
    {
        return $this->content;
    }

    protected function after(): string
    {
        return $this->noscript !== null ? (string) $this->noscript : '';
    }
}
