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
 * The object tag.
 *
 * @see https://html.spec.whatwg.org/multipage/embedded-content.html#the-object-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class ObjectTag extends NormalTag
{
    use TagContentTrait;

    public function data(?string $url): static
    {
        $new = clone $this;
        $new->attributes['data'] = $url;
        return $new;
    }

    public function form(?string $id): static
    {
        $new = clone $this;
        $new->attributes['form'] = $id;
        return $new;
    }

    public function name(?string $name): static
    {
        $new = clone $this;
        $new->attributes['name'] = $name;
        return $new;
    }

    public function type(?string $type): static
    {
        $new = clone $this;
        $new->attributes['type'] = $type;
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

    protected function getName(): string
    {
        return 'object';
    }
}
