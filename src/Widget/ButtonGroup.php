<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Widget;

use InvalidArgumentException;
use Blackcube\Html\Html;
use Yiisoft\Html\NoEncodeStringableInterface;
use Blackcube\Html\Tag\Button;

use function is_array;
use function is_string;

/**
 * `ButtonGroup` represents a group of buttons.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class ButtonGroup implements NoEncodeStringableInterface
{
    private ?string $containerTag = 'div';
    /**
     * @var array<string, mixed>
     */
    private array $containerAttributes = [];

    /**
     * @var Button[]
     */
    private array $buttons = [];
    /**
     * @var array<string, mixed>
     */
    private array $buttonAttributes = [];
    private string $separator = "\n";

    public function __construct() {}

    public function __toString(): string
    {
        return $this->render();
    }

    /**
     * @deprecated Use the constructor instead.
     */
    public static function create(): static
    {
        return new static();
    }

    public function withoutContainer(): static
    {
        return $this->containerTag(null);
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

    public function buttons(Button ...$buttons): static
    {
        $new = clone $this;
        $new->buttons = $buttons;
        return $new;
    }

    /**
     * @param mixed[] $data Array of buttons. Each button is an array with label as first element and additional
     * name-value pairs as attributes of button.
     *
     * Example:
     * ```php
     * [
     *     ['Reset', 'type' => 'reset', 'class' => 'default'],
     *     ['Send', 'type' => 'submit', 'class' => 'primary'],
     * ]
     * ```
     * @param bool $encode Whether button content should be HTML-encoded.
     */
    public function buttonsData(array $data, bool $encode = true): static
    {
        $buttons = [];
        foreach ($data as $row) {
            if (!is_array($row) || !isset($row[0]) || !is_string($row[0])) {
                throw new InvalidArgumentException(
                    'Invalid buttons data. A data row must be array with label as first element '
                    . 'and additional name-value pairs as attributes of button.',
                );
            }
            $label = $row[0];
            unset($row[0]);
            // @phpstan-ignore-next-line argument.type (The row is validated above, so remaining keys are button attributes)
            $buttons[] = Html::button($label, $row)->encode($encode);
        }
        return $this->buttons(...$buttons);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function addButtonAttributes(array $attributes): static
    {
        $new = clone $this;
        $new->buttonAttributes = array_merge($new->buttonAttributes, $attributes);
        return $new;
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function buttonAttributes(array $attributes): static
    {
        $new = clone $this;
        $new->buttonAttributes = $attributes;
        return $new;
    }

    public function disabled(?bool $disabled = true): static
    {
        $new = clone $this;
        $new->buttonAttributes['disabled'] = $disabled;
        return $new;
    }

    /**
     * Specifies the form element the buttons belongs to. The value of this attribute must be the ID attribute of a form
     * element in the same document.
     *
     * @param string|null $id ID of a form.
     *
     * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#attr-fae-form
     */
    public function form(?string $id): static
    {
        $new = clone $this;
        $new->buttonAttributes['form'] = $id;
        return $new;
    }

    public function separator(string $separator): static
    {
        $new = clone $this;
        $new->separator = $separator;
        return $new;
    }

    public function render(): string
    {
        if (empty($this->buttons)) {
            return '';
        }

        if (empty($this->buttonAttributes)) {
            $lines = $this->buttons;
        } else {
            $lines = [];
            foreach ($this->buttons as $button) {
                $lines[] = $button->unionAttributes($this->buttonAttributes);
            }
        }

        $html = [];
        if (!empty($this->containerTag)) {
            $html[] = Html::openTag($this->containerTag, $this->containerAttributes);
        }
        $html[] = implode($this->separator, $lines);
        if (!empty($this->containerTag)) {
            $html[] = Html::closeTag($this->containerTag);
        }

        return implode("\n", $html);
    }
}
