<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag\Input;

use Blackcube\Html\Tag\Base\BooleanInputTag;

/**
 * The radio input tag.
 *
 * @see https://www.w3.org/TR/html52/sec-forms.html#radio-button-state-typeradio
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Radio extends BooleanInputTag
{
    protected function getType(): string
    {
        return 'radio';
    }
}
