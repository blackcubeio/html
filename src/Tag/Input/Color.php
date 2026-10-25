<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag\Input;

use Blackcube\Html\Tag\Base\InputTag;

/**
 * The color input tag.
 *
 * @see https://html.spec.whatwg.org/multipage/input.html#color-state-(type=color)
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Color extends InputTag
{
    protected function prepareAttributes(): void
    {
        $this->attributes['type'] = 'color';
    }
}
