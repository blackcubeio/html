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

use function implode;
use function is_array;

/**
 * The textarea tag.
 *
 * @see https://www.w3.org/TR/html52/sec-forms.html#the-textarea-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Textarea extends NormalTag
{
    use TagContentTrait;

    public function name(?string $name): static
    {
        $new = clone $this;
        $new->attributes['name'] = $name;
        return $new;
    }

    public function rows(?int $count): static
    {
        $new = clone $this;
        $new->attributes['rows'] = $count;
        return $new;
    }

    public function columns(?int $count): static
    {
        $new = clone $this;
        $new->attributes['cols'] = $count;
        return $new;
    }

    /**
     * @param string|string[]|Stringable|int|float|null $value
     */
    public function value(string|Stringable|int|float|array|null $value): static
    {
        $content = is_array($value)
            ? implode("\n", $value)
            : (string) $value;
        return $this->content($content);
    }

    /**
     * @see https://www.w3.org/TR/html52/sec-forms.html#element-attrdef-formelements-form
     */
    public function form(?string $formId): static
    {
        $new = clone $this;
        $new->attributes['form'] = $formId;
        return $new;
    }

    protected function getName(): string
    {
        return 'textarea';
    }
}
