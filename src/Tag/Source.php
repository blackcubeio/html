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
 * The source tag.
 *
 * @see https://html.spec.whatwg.org/multipage/embedded-content.html#the-source-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Source extends VoidTag
{
    /**
     * @see https://html.spec.whatwg.org/multipage/embedded-content.html#attr-source-type
     */
    public function type(?string $type): static
    {
        return $this->attribute('type', $type);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/embedded-content.html#attr-source-src
     */
    public function src(?string $src): static
    {
        return $this->attribute('src', $src);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/embedded-content.html#attr-source-srcset
     */
    public function srcset(?string ...$srcsets): static
    {
        $items = array_diff($srcsets, [null]);

        return $this->attribute('srcset', $items ? implode(',', $items) : null);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/embedded-content.html#attr-source-sizes
     */
    public function sizes(?string ...$sizes): static
    {
        $items = array_diff($sizes, [null]);

        return $this->attribute('sizes', $items ? implode(',', $items) : null);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/embedded-content.html#attr-source-media
     */
    public function media(?string $media): static
    {
        return $this->attribute('media', $media);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/embedded-content-other.html#attr-dim-width
     */
    public function width(int|string|null $width): static
    {
        return $this->attribute('width', $width);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/embedded-content-other.html#attr-dim-height
     */
    public function height(int|string|null $height): static
    {
        return $this->attribute('height', $height);
    }

    protected function getName(): string
    {
        return 'source';
    }
}
