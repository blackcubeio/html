<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Widget\CheckboxList;

use BackedEnum;
use Closure;
use Stringable;
use Yiisoft\Arrays\ArrayHelper;
use Blackcube\Html\Html;
use Yiisoft\Html\NoEncodeStringableInterface;
use Blackcube\Html\Tag\Input;

use function is_array;

/**
 * `CheckboxList` represents a list of checkboxes and their corresponding labels.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class CheckboxList implements NoEncodeStringableInterface
{
    private ?string $containerTag = 'div';
    /**
     * @var array<string, mixed>
     */
    private array $containerAttributes = [];

    private ?string $checkboxWrapTag = null;
    /**
     * @var array<string, mixed>
     */
    private array $checkboxWrapAttributes = [];

    /**
     * @var array<string, mixed>
     */
    private array $checkboxAttributes = [];
    /**
     * @var array<string, mixed>
     */
    private array $checkboxLabelAttributes = [];
    private bool $checkboxLabelWrap = true;
    private string|Stringable $beforeCheckbox = '';
    private string|Stringable $afterCheckbox = '';

    /**
     * @var array<string, mixed>[]
     */
    private array $individualInputAttributes = [];

    private ?string $uncheckValue = null;
    private string $separator = "\n";
    private bool $encodeLabels = true;

    /**
     * @var string[]
     */
    private array $items = [];

    /**
     * @var list<string>
     */
    private array $values = [];

    /**
     * @var (Closure(CheckboxItem): string)|null
     */
    private ?Closure $itemFormatter = null;

    public function __construct(
        private string $name,
    ) {}

    public function __toString(): string
    {
        return $this->render();
    }

    /**
     * @deprecated Use the constructor instead.
     */
    public static function create(string $name): static
    {
        return new static($name);
    }

    public function name(string $name): static
    {
        $new = clone $this;
        $new->name = $name;
        return $new;
    }

    public function withoutContainer(): static
    {
        $new = clone $this;
        $new->containerTag = null;
        return $new;
    }

    public function containerTag(?string $name): static
    {
        $new = clone $this;
        $new->containerTag = $name;
        return $new;
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function containerAttributes(array $attributes): static
    {
        $new = clone $this;
        $new->containerAttributes = $attributes;
        return $new;
    }

    public function checkboxWrapTag(?string $name): static
    {
        $new = clone $this;
        $new->checkboxWrapTag = $name;
        return $new;
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function checkboxWrapAttributes(array $attributes): static
    {
        $new = clone $this;
        $new->checkboxWrapAttributes = $attributes;
        return $new;
    }

    public function checkboxWrapClass(?string ...$class): static
    {
        $new = clone $this;
        $new->checkboxWrapAttributes['class'] = array_filter($class, static fn($c) => $c !== null);
        return $new;
    }

    public function addCheckboxWrapClass(?string ...$class): static
    {
        $new = clone $this;
        Html::addCssClass(
            $new->checkboxWrapAttributes,
            array_filter($class, static fn($c) => $c !== null),
        );
        return $new;
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function addCheckboxAttributes(array $attributes): static
    {
        $new = clone $this;
        $new->checkboxAttributes = array_merge($new->checkboxAttributes, $attributes);
        return $new;
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function checkboxAttributes(array $attributes): static
    {
        $new = clone $this;
        $new->checkboxAttributes = $attributes;
        return $new;
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function addCheckboxLabelAttributes(array $attributes): static
    {
        $new = clone $this;
        $new->checkboxLabelAttributes = array_merge($new->checkboxLabelAttributes, $attributes);
        return $new;
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function checkboxLabelAttributes(array $attributes): static
    {
        $new = clone $this;
        $new->checkboxLabelAttributes = $attributes;
        return $new;
    }

    public function checkboxLabelWrap(bool $wrap): static
    {
        $new = clone $this;
        $new->checkboxLabelWrap = $wrap;
        return $new;
    }

    /**
     * @param string|Stringable $content Content to be rendered before each checkbox input.
     */
    public function beforeCheckbox(string|Stringable $content): static
    {
        $new = clone $this;
        $new->beforeCheckbox = $content;
        return $new;
    }

    /**
     * @param string|Stringable $content Content to be rendered after each checkbox input.
     */
    public function afterCheckbox(string|Stringable $content): static
    {
        $new = clone $this;
        $new->afterCheckbox = $content;
        return $new;
    }

    /**
     * @param array[] $attributes
     */
    /**
     * @param array<string, mixed>[] $attributes
     */
    public function addIndividualInputAttributes(array $attributes): static
    {
        $new = clone $this;
        $new->individualInputAttributes = array_replace($new->individualInputAttributes, $attributes);
        return $new;
    }

    /**
     * @param array[] $attributes
     */
    /**
     * @param array<string, mixed>[] $attributes
     */
    public function individualInputAttributes(array $attributes): static
    {
        $new = clone $this;
        $new->individualInputAttributes = $attributes;
        return $new;
    }

    /**
     * @param string[] $items
     * @param bool $encodeLabels Whether labels should be encoded.
     */
    public function items(array $items, bool $encodeLabels = true): static
    {
        $new = clone $this;
        $new->items = $items;
        $new->encodeLabels = $encodeLabels;
        return $new;
    }

    /**
     * Fills items from an array provided. Array values are used for both input labels and input values.
     *
     * @param bool[]|float[]|int[]|string[]|Stringable[] $values
     * @param bool $encodeLabels Whether labels should be encoded.
     */
    public function itemsFromValues(array $values, bool $encodeLabels = true): static
    {
        $values = array_map('\strval', $values);

        return $this->items(
            array_combine($values, $values),
            $encodeLabels,
        );
    }

    public function value(bool|string|int|float|Stringable|BackedEnum ...$value): static
    {
        $new = clone $this;
        $new->values = array_map(
            static fn($v): string => (string) ($v instanceof BackedEnum ? $v->value : $v),
            array_values($value),
        );
        return $new;
    }

    /**
     * @param iterable<int, Stringable|scalar|BackedEnum> $values
     */
    public function values(iterable $values): static
    {
        $values = is_array($values) ? $values : iterator_to_array($values);
        return $this->value(...$values);
    }

    /**
     * @see https://www.w3.org/TR/html52/sec-forms.html#element-attrdef-formelements-form
     */
    public function form(?string $formId): static
    {
        $new = clone $this;
        $new->checkboxAttributes['form'] = $formId;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/sec-forms.html#the-readonly-attribute
     */
    public function readonly(bool $readonly = true): static
    {
        $new = clone $this;
        $new->checkboxAttributes['readonly'] = $readonly;
        return $new;
    }

    /**
     * @see https://www.w3.org/TR/html52/sec-forms.html#element-attrdef-disabledformelements-disabled
     */
    public function disabled(bool $disabled = true): static
    {
        $new = clone $this;
        $new->checkboxAttributes['disabled'] = $disabled;
        return $new;
    }

    public function uncheckValue(bool|float|int|string|Stringable|null $value): static
    {
        $new = clone $this;
        $new->uncheckValue = $value === null ? null : (string) $value;
        return $new;
    }

    public function separator(string $separator): static
    {
        $new = clone $this;
        $new->separator = $separator;
        return $new;
    }

    /**
     * @param (Closure(CheckboxItem): string)|null $formatter
     */
    public function itemFormatter(?Closure $formatter): static
    {
        $new = clone $this;
        $new->itemFormatter = $formatter;
        return $new;
    }

    public function render(): string
    {
        $name = Html::getArrayableName($this->name);

        if ($this->checkboxWrapTag === null) {
            $beforeCheckbox = '';
            $afterCheckbox = '';
        } else {
            $beforeCheckbox = Html::openTag($this->checkboxWrapTag, $this->checkboxWrapAttributes) . "\n";
            $afterCheckbox = "\n" . Html::closeTag($this->checkboxWrapTag);
        }

        $lines = [];
        $index = 0;
        foreach ($this->items as $value => $label) {
            $item = new CheckboxItem(
                $index,
                $name,
                $value,
                ArrayHelper::isIn($value, $this->values),
                array_merge(
                    $this->checkboxAttributes,
                    $this->individualInputAttributes[$value] ?? [],
                    ['name' => $name, 'value' => $value],
                ),
                $label,
                $this->encodeLabels,
                $this->checkboxLabelAttributes,
                $this->checkboxLabelWrap,
            );
            $lines[] = $beforeCheckbox . $this->formatItem($item) . $afterCheckbox;
            $index++;
        }

        $html = [];
        if ($this->uncheckValue !== null) {
            $html[] = $this->renderUncheckInput($this->uncheckValue);
        }
        if (!empty($this->containerTag)) {
            $html[] = Html::openTag($this->containerTag, $this->containerAttributes);
        }
        if ($lines) {
            $html[] = implode($this->separator, $lines);
        }
        if (!empty($this->containerTag)) {
            $html[] = Html::closeTag($this->containerTag);
        }

        return implode("\n", $html);
    }

    private function renderUncheckInput(string $uncheckValue): string
    {
        return
            Input::hidden(
                Html::getNonArrayableName($this->name),
                $uncheckValue,
            )
                ->addAttributes(
                    array_merge(
                        [
                            // Make sure disabled input is not sending any value
                            'disabled' => $this->checkboxAttributes['disabled'] ?? null,
                            'form' => $this->checkboxAttributes['form'] ?? null,
                        ],
                        $this->individualInputAttributes[$uncheckValue] ?? [],
                    ),
                )
                ->render();
    }

    private function formatItem(CheckboxItem $item): string
    {
        if ($this->itemFormatter !== null) {
            return ($this->itemFormatter)($item);
        }

        $checkbox = Html::checkbox($item->name, $item->value, $item->checkboxAttributes)
            ->checked($item->checked)
            ->label($item->label, $item->labelAttributes, $item->labelWrap)
            ->labelEncode($item->encodeLabel)
            ->beforeInput($this->beforeCheckbox)
            ->afterInput($this->afterCheckbox);

        return $checkbox->render();
    }
}
