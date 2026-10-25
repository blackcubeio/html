<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Blackcube\Html\Tag\Base\NormalTag;
use Blackcube\Html\Tag\Base\TagSourcesTrait;

/**
 * The picture tag.
 *
 * @see https://html.spec.whatwg.org/multipage/embedded-content.html#the-picture-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Picture extends NormalTag
{
    use TagSourcesTrait;

    private ?Img $image = null;

    public function image(?Img $image): static
    {
        $new = clone $this;
        $new->image = $image;
        return $new;
    }

    protected function generateContent(): string
    {
        $items = $this->sources;

        if ($this->image !== null) {
            $items[] = $this->image;
        }

        return $items ? "\n" . implode("\n", $items) . "\n" : '';
    }

    protected function getName(): string
    {
        return 'picture';
    }
}
