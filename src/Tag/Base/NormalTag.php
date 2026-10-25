<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag\Base;

/**
 * Base for all normal tags. Normal tags are the ones that have both opening tag and closing tag.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
abstract class NormalTag extends Tag
{
    public function __construct() {}

    /**
     * @deprecated Use the constructor instead.
     */
    public static function tag(): static
    {
        return new static();
    }

    /**
     * @return string Opening tag.
     */
    public function open(): string
    {
        return '<' . $this->getName() . $this->renderAttributes() . '>' . $this->prepend();
    }

    /**
     * @return string Closing tag.
     */
    public function close(): string
    {
        return '</' . $this->getName() . '>';
    }

    protected function renderTag(): string
    {
        return $this->open() . $this->generateContent() . $this->close();
    }

    protected function prepend(): string
    {
        return '';
    }

    abstract protected function generateContent(): string;
}
