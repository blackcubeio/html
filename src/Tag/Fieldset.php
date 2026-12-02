<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Stringable;
use Blackcube\Html\Html;
use Blackcube\Html\Tag\Base\NormalTag;
use Blackcube\Html\Tag\Base\TagContentTrait;

/**
 * The fieldset tag.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Fieldset extends NormalTag
{
    use TagContentTrait;

    private ?Legend $legend = null;

    /**
     * @param array<string, mixed> $attributes
     */
    public function legend(string|Stringable|null $content, array $attributes = []): static
    {
        $new = clone $this;
        $new->legend = $content === null ? null : Html::legend($content, $attributes);
        return $new;
    }

    public function legendTag(?Legend $legend): static
    {
        $new = clone $this;
        $new->legend = $legend;
        return $new;
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/form-elements.html#attr-fieldset-disabled
     *
     * @param bool|null $disabled Whether fieldset is disabled.
     */
    public function disabled(?bool $disabled = true): static
    {
        $new = clone $this;
        $new->attributes['disabled'] = $disabled;
        return $new;
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#attr-fae-form
     */
    public function form(?string $formId): static
    {
        $new = clone $this;
        $new->attributes['form'] = $formId;
        return $new;
    }

    /**
     * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#attr-fe-name
     */
    public function name(?string $name): static
    {
        $new = clone $this;
        $new->attributes['name'] = $name;
        return $new;
    }

    protected function prepend(): string
    {
        if ($this->legend === null) {
            return '';
        }

        return "\n" . $this->legend->render() . "\n";
    }

    protected function getName(): string
    {
        return 'fieldset';
    }
}
