<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tests\Model;

use Blackcube\Html\Tag\A;
use Blackcube\Html\Tag\Input;
use Blackcube\Html\Tests\Support\ModelTester;

/**
 * Tag extension: a subclass keeps its class through the fluent calls and the static factories.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class TagCest
{
    public function extendedTagKeepsItsClass(ModelTester $I): void
    {
        $I->wantTo('extend a tag and keep my class through the fluent calls');

        $link = new class () extends A {
        };

        $extended = $link->href('/page')->target('_blank')->content('Go');

        $I->assertInstanceOf($link::class, $extended);
        $I->assertSame('<a href="/page" target="_blank">Go</a>', $extended->render());
    }

    public function staticFactoryBuildsTheSubclass(ModelTester $I): void
    {
        $I->wantTo('get my subclass back from an inherited static factory');

        $input = new class () extends Input {
        };

        $hidden = $input::hidden('token', 'abc');

        $I->assertInstanceOf($input::class, $hidden);
        $I->assertSame('<input type="hidden" name="token" value="abc">', $hidden->render());
    }
}
