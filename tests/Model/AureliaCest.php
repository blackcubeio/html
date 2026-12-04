<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tests\Model;

use Blackcube\Html\Aurelia;
use Blackcube\Html\Tests\Support\ModelTester;

/**
 * Aurelia attributes: give options, look at the attribute string or the attribute array produced.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class AureliaCest
{
    public function customAttribute(ModelTester $I): void
    {
        $I->wantTo('build the value of a custom attribute');

        $value = Aurelia::attributesCustomAttribute([
            'id' => 'myModal',
            'url.bind' => '/api/user/1',
            'autoClose' => true,
            'skipped' => null,
        ]);

        $I->assertSame("id: myModal; url.bind: '/api/user/1'; auto-close: true;", $value);
    }

    public function customAttributeEscaping(ModelTester $I): void
    {
        $I->wantTo('escape the separators of a custom attribute value');

        $value = Aurelia::attributesCustomAttribute([
            'url' => 'http://x;y',
            'title.bind' => "it's",
        ]);

        $I->assertSame("url: http\\://x\\;y; title.bind: 'it\\'s';", $value);
    }

    public function customElement(ModelTester $I): void
    {
        $I->wantTo('build the attributes of a custom element');

        $attributes = Aurelia::attributesCustomElement([
            'fieldName' => 'content',
            'options.bind' => [
                'theme' => 'snow',
            ],
            'disabled' => false,
            'content.bind' => 'text',
            'skipped' => null,
        ]);

        $I->assertSame([
            'field-name' => 'content',
            'options.bind' => '{"theme":"snow"}',
            'disabled' => 'false',
            'content.bind' => "'text'",
        ], $attributes);
    }

    public function boundNumber(ModelTester $I): void
    {
        $I->wantTo('write a bound number as a number, not as a string');

        $value = Aurelia::attributesCustomAttribute([
            'content' => 'Done',
            'reload.bind' => 2000,
            'ratio.bind' => 1.5,
            'duration' => 3000,
        ]);

        $I->assertSame('content: Done; reload.bind: 2000; ratio.bind: 1.5; duration: 3000;', $value);

        $attributes = Aurelia::attributesCustomElement([
            'count.bind' => 5,
            'ratio.bind' => 1.5,
            'label.bind' => '5',
        ]);

        $I->assertSame([
            'count.bind' => '5',
            'ratio.bind' => '1.5',
            'label.bind' => "'5'",
        ], $attributes);
    }
}
