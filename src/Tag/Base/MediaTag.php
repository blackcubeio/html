<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag\Base;

use Stringable;
use Blackcube\Html\Tag\Track;

/**
 * Base for media tags such as "audio" and "video".
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
abstract class MediaTag extends NormalTag
{
    use TagSourcesTrait;

    public const PRELOAD_NONE = 'none';
    public const PRELOAD_METADATA = 'metadata';
    public const PRELOAD_AUTO = 'auto';
    public const CROSSORIGIN_ANONYMOUS = 'anonymous';
    public const CROSSORIGIN_CREDENTIALS = 'use-credentials';

    private ?string $fallback = null;

    /**
     * @var Track[]
     */
    private array $tracks = [];

    /**
     * Content for browser that doesn't support media tags.
     */
    public function fallback(string|Stringable|null $fallback): static
    {
        $new = clone $this;
        $new->fallback = $fallback === null ? null : (string) $fallback;
        return $new;
    }

    public function tracks(Track ...$tracks): static
    {
        $new = clone $this;
        $new->tracks = $tracks;
        return $new;
    }

    public function addTrack(Track $track): static
    {
        $new = clone $this;
        $new->tracks[] = $track;
        return $new;
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-media-src
     */
    public function src(?string $src): static
    {
        return $this->attribute('src', $src);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-media-crossorigin
     */
    public function crossOrigin(?string $value): static
    {
        return $this->attribute('crossorigin', $value);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-media-preload
     */
    public function preload(?string $preload): static
    {
        return $this->attribute('preload', $preload);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-media-muted
     */
    public function muted(bool $muted = true): static
    {
        return $this->attribute('muted', $muted);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-media-loop
     */
    public function loop(bool $loop = true): static
    {
        return $this->attribute('loop', $loop);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-media-autoplay
     */
    public function autoplay(bool $autoplay = true): static
    {
        return $this->attribute('autoplay', $autoplay);
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/media.html#attr-media-autoplay
     */
    public function controls(bool $controls = true): static
    {
        return $this->attribute('controls', $controls);
    }

    protected function generateContent(): string
    {
        $items = $this->sources;

        $hasDefaultTrack = false;
        foreach ($this->tracks as $track) {
            $isDefault = $track->isDefault();
            if ($hasDefaultTrack && $isDefault) {
                $items[] = $track->default(false);
            } else {
                $items[] = $track;
                if (!$hasDefaultTrack) {
                    $hasDefaultTrack = $isDefault;
                }
            }
        }

        if ($this->fallback) {
            $items[] = $this->fallback;
        }

        return $items ? "\n" . implode("\n", $items) . "\n" : '';
    }
}
