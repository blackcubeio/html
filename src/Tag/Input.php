<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Stringable;
use Blackcube\Html\Tag\Base\InputTag;
use Blackcube\Html\Tag\Input\Checkbox;
use Blackcube\Html\Tag\Input\Color;
use Blackcube\Html\Tag\Input\File;
use Blackcube\Html\Tag\Input\Radio;
use Blackcube\Html\Tag\Input\Range;

/**
 * HTML input.
 *
 * @see https://www.w3.org/TR/html52/sec-forms.html#the-input-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Input extends InputTag
{
    /**
     * Hidden input.
     *
     * @see https://www.w3.org/TR/html52/sec-forms.html#hidden-state-typehidden
     *
     * @param string|null $name Name of the input.
     * @param bool|float|int|string|Stringable|null $value Value of the input.
     */
    public static function hidden(?string $name = null, bool|float|int|string|Stringable|null $value = null): static
    {
        $input = new static();
        $input->attributes['type'] = 'hidden';
        $input->attributes['name'] = $name;
        $input->attributes['value'] = $value;
        return $input;
    }

    /**
     * Text input.
     *
     * @see https://www.w3.org/TR/html52/sec-forms.html#text-typetext-state-and-search-state-typesearch
     *
     * @param string|null $name Name of the input.
     * @param bool|float|int|string|Stringable|null $value Value of the input.
     */
    public static function text(?string $name = null, bool|float|int|string|Stringable|null $value = null): static
    {
        $input = new static();
        $input->attributes['type'] = 'text';
        $input->attributes['name'] = $name;
        $input->attributes['value'] = $value;
        return $input;
    }

    /**
     * Password input.
     *
     * @see https://www.w3.org/TR/html52/sec-forms.html#password-state-typepassword
     *
     * @param string|null $name Name of the input.
     * @param bool|float|int|string|Stringable|null $value Value of the input.
     */
    public static function password(?string $name = null, bool|float|int|string|Stringable|null $value = null): static
    {
        $input = new static();
        $input->attributes['type'] = 'password';
        $input->attributes['name'] = $name;
        $input->attributes['value'] = $value;
        return $input;
    }

    /**
     * File input.
     *
     * @see https://www.w3.org/TR/html52/sec-forms.html#file-upload-state-typefile
     *
     * @param string|null $name Name of the input.
     * @param bool|float|int|string|Stringable|null $value Value of the input.
     */
    public static function file(?string $name = null, bool|float|int|string|Stringable|null $value = null): File
    {
        $input = new File();
        if ($name !== null) {
            $input = $input->name($name);
        }
        if ($value !== null) {
            $input = $input->value($value);
        }
        return $input;
    }

    /**
     * Checkbox input.
     *
     * @see https://www.w3.org/TR/html52/sec-forms.html#checkbox-state-typecheckbox
     *
     * @param string|null $name Name of the input.
     * @param bool|float|int|string|Stringable|null $value Value of the input.
     */
    public static function checkbox(?string $name = null, bool|float|int|string|Stringable|null $value = null): Checkbox
    {
        $input = new Checkbox();
        if ($name !== null) {
            $input = $input->name($name);
        }
        if ($value !== null) {
            $input = $input->value($value);
        }
        return $input;
    }

    /**
     * Radio input.
     *
     * @see https://www.w3.org/TR/html52/sec-forms.html#radio-button-state-typeradio
     *
     * @param string|null $name Name of the input.
     * @param bool|float|int|string|Stringable|null $value Value of the input.
     */
    public static function radio(?string $name = null, bool|float|int|string|Stringable|null $value = null): Radio
    {
        $input = new Radio();
        if ($name !== null) {
            $input = $input->name($name);
        }
        if ($value !== null) {
            $input = $input->value($value);
        }
        return $input;
    }

    /**
     * Range.
     *
     * @see https://html.spec.whatwg.org/multipage/input.html#range-state-(type=range)
     *
     * @param string|null $name Name of the input.
     * @param float|int|string|Stringable|null $value Value of the input.
     */
    public static function range(?string $name = null, float|int|string|Stringable|null $value = null): Range
    {
        $input = new Range();
        if ($name !== null) {
            $input = $input->name($name);
        }
        if ($value !== null) {
            $input = $input->value($value);
        }
        return $input;
    }

    /**
     * Color.
     *
     * @see https://html.spec.whatwg.org/multipage/input.html#color-state-(type=color)
     *
     * @param string|null $name Name of the input.
     * @param string|Stringable|null $value Value of the input.
     */
    public static function color(?string $name = null, string|Stringable|null $value = null): Color
    {
        $input = new Color();
        if ($name !== null) {
            $input = $input->name($name);
        }
        if ($value !== null) {
            $input = $input->value($value);
        }
        return $input;
    }

    /**
     * Button.
     *
     * @see https://www.w3.org/TR/html52/sec-forms.html#button-state-typebutton
     *
     * @param string|null $label Button label.
     */
    public static function button(?string $label = null): static
    {
        $input = new static();
        $input->attributes['type'] = 'button';
        $input->attributes['value'] = $label;
        return $input;
    }

    /**
     * Submit button.
     *
     * @see https://www.w3.org/TR/html52/sec-forms.html#submit-button-state-typesubmit
     *
     * @param string|null $label Button label.
     */
    public static function submitButton(?string $label = null): static
    {
        $input = new static();
        $input->attributes['type'] = 'submit';
        $input->attributes['value'] = $label;
        return $input;
    }

    /**
     * Reset button.
     *
     * @see https://www.w3.org/TR/html52/sec-forms.html#reset-button-state-typereset
     *
     * @param string|null $label Button label.
     */
    public static function resetButton(?string $label = null): static
    {
        $input = new static();
        $input->attributes['type'] = 'reset';
        $input->attributes['value'] = $label;
        return $input;
    }

    /**
     * Input with the type specified.
     *
     * @see https://www.w3.org/TR/html52/sec-forms.html#element-attrdef-input-type
     *
     * @param string|null $type Type of the input.
     */
    public function type(?string $type): static
    {
        $new = clone $this;
        $new->attributes['type'] = $type;
        return $new;
    }
}
