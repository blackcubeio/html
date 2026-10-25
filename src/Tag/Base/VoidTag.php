<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag\Base;

/**
 * Base for all void tags.
 * Void tags are immediately self-closed and have no content.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
abstract class VoidTag extends Tag
{
    public function __construct() {}

    /**
     * @deprecated Use the constructor instead.
     */
    public static function tag(): static
    {
        return new static();
    }

    protected function renderTag(): string
    {
        return '<' . $this->getName() . $this->renderAttributes() . '>';
    }
}
