# html — Extension

## 1. Extend a tag (application or package side)

```php
namespace App\Html;

use Blackcube\Html\Tag\A;

class Link extends A
{
    public function external(): static
    {
        $new = clone $this;
        $new->attributes['target'] = '_blank';
        $new->attributes['rel'] = 'noopener noreferrer';
        return $new;
    }
}

echo (new Link())->href('/page')->external()->content('Go');
```

- Every yiisoft method returns `static`: `(new Link())->href('/page')` is a `Link`.
- `$attributes` is `protected` on `Tag\Base\Tag` (`src/Tag/Base/Tag.php:30`): read and write it in your methods, as yiisoft does.
- Render hooks, `protected`: `prepareAttributes()` (called before the attributes are rendered, `src/Tag/Base/Tag.php:175`), `before()` / `after()` (around the tag, `:177-182`), `prepend()` (right after the opening tag, `src/Tag/Base/NormalTag.php:53`). A semantic layer adds its classes in `prepareAttributes()`; `render()` itself is overridable too, nothing is `final`.
- Measured: `tests/Model/TagCest.php::extendedTagKeepsItsClass`.

## 2. Static factories

`Input::hidden()`, `Input::text()`, `Input::password()`… (`src/Tag/Input.php:40-…`), `NoEncode::string()` (`src/NoEncode.php:39`), `ButtonGroup::create()`, `CheckboxList::create()`, `RadioList::create()` use `new static()`: `AppInput::hidden('token')` is an `AppInput`. The factories that return **another** class keep it: `Input::checkbox(): Checkbox` (`src/Tag/Input.php:111`), `Html::a(): A` — to get your own `Link` from a facade, extend the facade (section 3) and redeclare the method.

Measured on an anonymous subclass of `Input` (`tests/Model/TagCest.php::staticFactoryBuildsTheSubclass`, `:39-50`): `$input::hidden('token', 'abc')` → the subclass, `<input type="hidden" name="token" value="abc">`. `NoEncode::string()` on a subclass is not measured.

## 3. Extend the facade

```php
namespace App\Html;

use Blackcube\Html\Html as BlackcubeHtml;
use Stringable;

class Html extends BlackcubeHtml
{
    public static function a(string|Stringable|int|float|null $content = '', ?string $url = null, array $attributes = []): Link
    {
        $tag = (new Link())->attributes($attributes);
        if ($content !== '') {
            $tag = $tag->content($content);
        }
        if ($url !== null) {
            $tag = $tag->url($url);
        }
        return $tag;
    }
}

echo Html::a('Go', '/page')->external();   // App\Html\Link
```

`Html` is a class of static methods without state (two `private const`): subclassing adds factories or redeclares one; a redeclared factory keeps the parent signature and may narrow the return type to a subclass of the parent's (`Link extends A`). The inherited ones keep returning the Blackcube tags (`tests/Model/HtmlCest.php::extendedFacadeKeepsWorking`). `Html::link()` already exists (`<link>` tag, `src/Html.php:479`): a new factory needs another name.

## 4. Extend a widget

`ButtonGroup`, `CheckboxList`, `RadioList` are open; their setters return `static` and `create()` uses `new static()`. Their state is `private` (ISO yiisoft): a subclass works through the public setters and `render()`.

## 5. What does not extend

- Nothing is `final`, bases included: what yiisoft locks is open here.
- `private` state (ISO yiisoft): the content of `TagContentTrait`, the items of `ListTag`, the rows of `TableRowsContainerTag`, the options of `Select`… A subclass reads them only through what the class renders.
- `NoEncode::__construct()` is `private`: `NoEncode::string()` is the only way in, and it works from a subclass (section 2).
- `Aurelia`: `BINDING_COMMANDS`, `extractBindingCommand()`, `getBaseName()`, `camelToKebab()` are `private`; a new binding command means editing the constant in this package.
