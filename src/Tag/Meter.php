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
 * The meter tag.
 *
 * @see https://html.spec.whatwg.org/multipage/form-elements.html#the-meter-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Meter extends NormalTag
{
    use TagContentTrait;

    public function min(float|int|null $value): static
    {
        $new = clone $this;
        $new->attributes['min'] = $value;
        return $new;
    }

    public function max(float|int|null $value): static
    {
        $new = clone $this;
        $new->attributes['max'] = $value;
        return $new;
    }

    public function value(float|int|null $value): static
    {
        $new = clone $this;
        $new->attributes['value'] = $value;
        return $new;
    }

    public function low(float|int|null $value): static
    {
        $new = clone $this;
        $new->attributes['low'] = $value;
        return $new;
    }

    public function high(float|int|null $value): static
    {
        $new = clone $this;
        $new->attributes['high'] = $value;
        return $new;
    }

    public function optimum(float|int|null $value): static
    {
        $new = clone $this;
        $new->attributes['optimum'] = $value;
        return $new;
    }

    protected function getName(): string
    {
        return 'meter';
    }
}
