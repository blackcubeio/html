<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tests\Model;

use Blackcube\Html\Html;
use Blackcube\Html\Tag\P;
use Blackcube\Html\Tests\Support\ModelTester;
use Yiisoft\Html\Html as YiisoftHtml;

/**
 * Html facade: same API as yiisoft/html, open to extension.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class HtmlCest
{
    public function sameApiAsYiisoft(ModelTester $I): void
    {
        $I->wantTo('check that the facade exposes exactly the methods of yiisoft/html');

        $I->assertSame(get_class_methods(YiisoftHtml::class), get_class_methods(Html::class));
    }

    public function extendedFacadeKeepsWorking(ModelTester $I): void
    {
        $I->wantTo('extend the facade and still get Blackcube tags');

        $facade = new class () extends Html {
        };

        $I->assertInstanceOf(P::class, $facade::p('text'));
        $I->assertSame('<p>text</p>', $facade::p('text')->render());
    }
}
