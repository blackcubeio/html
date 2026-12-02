<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Stringable;
use Yiisoft\Arrays\ArrayHelper;
use Blackcube\Html\Tag\Base\NormalTag;
use Blackcube\Html\Tag\Base\TagContentTrait;

/**
 * The option tag.
 *
 * @see https://www.w3.org/TR/html52/sec-forms.html#the-option-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Option extends NormalTag
{
    use TagContentTrait;

    /**
     * @see https://www.w3.org/TR/html52/sec-forms.html#element-attrdef-option-value
     *
     * @param bool|float|int|string|Stringable|null $value Value of the option.
     */
    public function value(bool|float|int|string|Stringable|null $value): static
    {
        $new = clone $this;
        $new->attributes['value'] = $value;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/sec-forms.html#element-attrdef-option-selected
     *
     * @param bool $selected Whether option is selected.
     */
    public function selected(bool $selected = true): static
    {
        $new = clone $this;
        $new->attributes['selected'] = $selected;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/sec-forms.html#element-attrdef-option-disabled
     *
     * @param bool $disabled Whether option is disabled.
     */
    public function disabled(bool $disabled = true): static
    {
        $new = clone $this;
        $new->attributes['disabled'] = $disabled;
        return $new;
    }

    /**
     * @return string|null Get option value.
     */
    public function getValue(): ?string
    {
        $value = ArrayHelper::getValue($this->attributes, 'value');
        // @phpstan-ignore-next-line cast.string (The value attribute is expected to be a scalar, Stringable or null)
        return $value === null ? null : (string) $value;
    }

    protected function getName(): string
    {
        return 'option';
    }
}
