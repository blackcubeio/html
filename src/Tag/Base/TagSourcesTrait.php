<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag\Base;

use Blackcube\Html\Tag\Source;

/**
 * Adds functionality for processing tag with children {@see Source} tags.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
trait TagSourcesTrait
{
    /**
     * @var Source[]
     */
    private array $sources = [];

    public function sources(Source ...$sources): static
    {
        $new = clone $this;
        $new->sources = $sources;
        return $new;
    }

    public function addSource(Source $source): static
    {
        $new = clone $this;
        $new->sources[] = $source;
        return $new;
    }
}
