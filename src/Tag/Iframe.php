<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Blackcube\Html\Tag\Base\NormalTag;

/**
 * The iframe tag.
 *
 * @see https://html.spec.whatwg.org/multipage/iframe-embed-object.html#the-iframe-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Iframe extends NormalTag
{
    public function src(?string $url): static
    {
        $new = clone $this;
        $new->attributes['src'] = $url;
        return $new;
    }

    protected function getName(): string
    {
        return 'iframe';
    }

    protected function generateContent(): string
    {
        return '';
    }
}
