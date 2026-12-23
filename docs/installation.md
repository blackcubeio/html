# Installation

## Composer

```bash
composer require blackcube/html
```

## Requirements

- PHP ^8.2
- `yiisoft/html ^4.3`, which brings `yiisoft/arrays`, `yiisoft/json` and `yiisoft/strings`

The package has no other dependency, Blackcube or otherwise.

## Wiring

There is nothing to register. The package ships no configuration file and no DI definition: the facade and the
helpers are static classes, the tags and the widgets are created with `new` or through the facade.

## Moving code from yiisoft/html

The facade has the same methods as `Yiisoft\Html\Html` and returns the Blackcube tags. Code written for `yiisoft/html`
changes its imports only:

```php
use Blackcube\Html\Html;          // instead of Yiisoft\Html\Html
use Blackcube\Html\Tag\A;         // instead of Yiisoft\Html\Tag\A
```

Change the imports of a file together: the Blackcube bases accept the Blackcube tags as children. A
`Yiisoft\Html\Tag\Li` given to `Blackcube\Html\Tag\Ul::items()` throws a `TypeError`.

## Verifying the installation

```php
use Blackcube\Html\Html;

echo Html::a('Go', '/page')->addClass('link');
```

The output is `<a href="/page" class="link">Go</a>`.

## Tests

```bash
vendor/bin/codecept run
```

The tests in `tests/Model/` cover what the package adds to `yiisoft/html`: the facade exposes the same methods
(`HtmlCest`), subclasses keep their class (`TagCest`, `HtmlCest`), and the `Aurelia` helper (`AureliaCest`).
