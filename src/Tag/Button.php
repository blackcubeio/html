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
use Blackcube\Html\Tag\Base\TagContentTrait;

/**
 * The button tag.
 *
 * @see https://www.w3.org/TR/html52/sec-forms.html#the-button-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Button extends NormalTag
{
    use TagContentTrait;

    public static function button(string|Stringable|int|float|null $content = ''): static
    {
        $button = (new static())->content($content);
        $button->attributes['type'] = 'button';
        return $button;
    }

    public static function submit(string|Stringable|int|float|null $content = ''): static
    {
        $button = (new static())->content($content);
        $button->attributes['type'] = 'submit';
        return $button;
    }

    public static function reset(string|Stringable|int|float|null $content = ''): static
    {
        $button = (new static())->content($content);
        $button->attributes['type'] = 'reset';
        return $button;
    }

    /**
     * @see https://www.w3.org/TR/html52/sec-forms.html#element-attrdef-button-type
     */
    public function type(?string $type): static
    {
        $new = clone $this;
        $new->attributes['type'] = $type;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/sec-forms.html#element-attrdef-disabledformelements-disabled
     */
    public function disabled(bool $disabled = true): static
    {
        $new = clone $this;
        $new->attributes['disabled'] = $disabled;
        return $new;
    }

    protected function getName(): string
    {
        return 'button';
    }
}
