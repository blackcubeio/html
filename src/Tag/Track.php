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
 * The track tag.
 *
 * @see https://html.spec.whatwg.org/multipage/media.html#the-track-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Track extends VoidTag
{
    public const SUBTITLES = 'subtitles';
    public const CAPTIONS = 'captions';
    public const DESCRIPTIONS = 'descriptions';
    public const CHAPTERS = 'chapters';
    public const METADATA = 'metadata';

    public function isDefault(): bool
    {
        return (bool) ($this->attributes['default'] ?? false);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-track-default
     */
    public function default(bool $default = true): static
    {
        return $this->attribute('default', $default);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-track-kind
     * @see self::SUBTITLES
     * @see self::CAPTIONS
     * @see self::DESCRIPTIONS
     * @see self::CHAPTERS
     * @see self::METADATA
     */
    public function kind(?string $kind): static
    {
        return $this->attribute('kind', $kind);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-track-label
     */
    public function label(?string $label): static
    {
        return $this->attribute('label', $label);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-track-src
     */
    public function src(string $src): static
    {
        return $this->attribute('src', $src);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-track-srclang
     */
    public function srclang(?string $srclang): static
    {
        return $this->attribute('srclang', $srclang);
    }

    protected function getName(): string
    {
        return 'track';
    }
}
