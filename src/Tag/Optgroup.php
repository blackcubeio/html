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

use function in_array;

/**
 * The optgroup tag.
 *
 * @see https://www.w3.org/TR/html52/sec-forms.html#the-optgroup-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Optgroup extends NormalTag
{
    /**
     * @var Option[]
     */
    private array $options = [];
    /**
     * @var string[]
     */
    private array $selection = [];

    public function options(Option ...$options): static
    {
        $new = clone $this;
        $new->options = $options;
        return $new;
    }

    /**
     * Options as a set of value-content pairs.
     *
     * @param (string|Stringable|int|float|null)[] $data Value-content set of options.
     * @param bool $encode Whether to encode option content.
     * @param array<string, mixed>[] $optionsAttributes Array of option attribute sets indexed by option values from {@see $data}.
     */
    public function optionsData(array $data, bool $encode = true, array $optionsAttributes = []): static
    {
        $options = [];
        foreach ($data as $value => $content) {
            $options[] = (new Option())
                ->attributes($optionsAttributes[$value] ?? [])
                ->value($value)
                ->content($content)
                ->encode($encode);
        }
        return $this->options(...$options);
    }

    /**
     * @see https://www.w3.org/TR/html52/sec-forms.html#element-attrdef-optgroup-label
     */
    public function label(?string $label): static
    {
        $new = clone $this;
        $new->attributes['label'] = $label;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/sec-forms.html#element-attrdef-optgroup-disabled
     */
    public function disabled(bool $disabled = true): static
    {
        $new = clone $this;
        $new->attributes['disabled'] = $disabled;
        return $new;
    }

    /**
     * @param bool|float|int|string|Stringable|null ...$value Values of options that are selected.
     */
    public function selection(bool|float|int|string|Stringable|null ...$value): static
    {
        $new = clone $this;
        $new->selection = array_map('\strval', $value);
        return $new;
    }

    protected function generateContent(): string
    {
        $options = array_map(
            fn(Option $option) => $option->selected(in_array($option->getValue(), $this->selection, true)),
            $this->options,
        );

        return $options
            ? "\n" . implode("\n", $options) . "\n"
            : '';
    }

    protected function getName(): string
    {
        return 'optgroup';
    }
}
