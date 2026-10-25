<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Blackcube\Html\Tag\Base\MediaTag;

/**
 * The video tag.
 *
 * @see https://html.spec.whatwg.org/multipage/media.html#the-video-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Video extends MediaTag
{
    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-video-poster
     */
    public function poster(?string $poster): static
    {
        return $this->attribute('poster', $poster);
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
        return 'video';
    }
}
