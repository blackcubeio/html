<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Stringable;
use Blackcube\Html\Tag\Base\NormalTag;

/**
 * The style tag.
 *
 * @see https://www.w3.org/TR/html52/document-metadata.html#the-style-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Style extends NormalTag
{
    private string $content = '';

    /**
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

    public function media(?string $media): static
    {
        $new = clone $this;
        $new->attributes['media'] = $media;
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
        return 'style';
    }

    /**
     * @return string Obtain tag content.
     */
    protected function generateContent(): string
    {
        return $this->content;
    }
}
