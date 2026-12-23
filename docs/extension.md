# Extension

No class of the package is `final`. A tag, a base, a widget, the facade or a helper can be subclassed by an
application or by a package built on top of this one.

## Subclassing a tag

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
// <a href="/page" target="_blank" rel="noopener noreferrer">Go</a>
```

- Every inherited setter returns `static`: `(new Link())->href('/page')` is a `Link`.
- `$attributes` is `protected` in `Tag\Base\Tag`: a subclass reads and writes it directly.
- A new setter follows the same pattern: clone, change the clone, return it.

## Render hooks

`render()` returns `before()`, then the tag, then `after()`. The tag itself is built by `renderTag()`; its attributes
are rendered after a call to `prepareAttributes()`. A `NormalTag` inserts `prepend()` right after its opening tag.

| Hook | Declared in | Default |
|---|---|---|
| `prepareAttributes(): void` | `Tag` | nothing |
| `before(): string` | `Tag` | `''` |
| `after(): string` | `Tag` | `''` |
| `prepend(): string` | `NormalTag` | `''` |
| `generateContent(): string` | `NormalTag` (abstract), `TagContentTrait` | the encoded content |
| `getName(): string` | `Tag` (abstract) | implemented by each tag: its name |

All of them are `protected`. `render()`, and `open()` / `close()` of `NormalTag` and `CustomTag`, are `public` and can
be overridden too.

A semantic layer adds its classes in `prepareAttributes()`:

```php
namespace App\Html;

use Blackcube\Html\Html;
use Blackcube\Html\Tag\Button;

class PrimaryButton extends Button
{
    protected function prepareAttributes(): void
    {
        parent::prepareAttributes();
        Html::addCssClass($this->attributes, 'btn-primary');
    }
}

echo (new PrimaryButton())->content('Save')->addClass('w-full');
// <button class="w-full btn-primary">Save</button>
```

```php
namespace App\Html;

use Blackcube\Html\Tag\Div;

class Card extends Div
{
    protected function before(): string
    {
        return '<!-- card -->';
    }

    protected function prepend(): string
    {
        return '<span class="card-corner"></span>';
    }
}

echo (new Card())->content('Body');
// <!-- card --><div><span class="card-corner"></span>Body</div>
```

Some tags use these hooks themselves: `Checkbox` and `Radio` (`prepareAttributes()`, `before()`, `after()`),
`Select` (`prepareAttributes()`, `before()`), `Input\File` (`prepareAttributes()`, `before()`), `Input\Range`
(`prepareAttributes()`, `after()`), `Input\Color` (`prepareAttributes()`), `Script` (`after()`), `Form` and
`Fieldset` (`prepend()`). A subclass of these tags calls the parent method in its override.

## Static factories

The static factories that build their own class use `new static()`. Called on a subclass, they return the subclass:

| Factory | Returns |
|---|---|
| `Input::hidden()`, `Input::text()`, `Input::password()`, `Input::button()`, `Input::submitButton()`, `Input::resetButton()` | `static` |
| `NoEncode::string()` | `static` |

```php
namespace App\Html;

use Blackcube\Html\Tag\Input;

class AppInput extends Input
{
}

echo AppInput::hidden('token', 'abc');    // an AppInput: <input type="hidden" name="token" value="abc">
```

The factories that build another class keep that class: `Input::checkbox()` returns an `Input\Checkbox`, also when
called on `AppInput`. The facade does the same: `Html::a()` returns a `Blackcube\Html\Tag\A`. To get your own tag from
a facade method, extend the facade.

## Extending the facade

`Html` is a class of static methods without state. A subclass adds factories, or redeclares one with the same
signature and a return type that is a subclass of the original one:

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

echo Html::a('Go', '/page')->external();
// <a href="/page" target="_blank" rel="noopener noreferrer">Go</a>
```

The methods not redeclared keep returning the Blackcube tags: `Html::ul()` on this subclass is a
`Blackcube\Html\Tag\Ul`. A new factory needs a name the facade does not use: `Html::link()`, for instance, already
builds the `<link>` tag.

## Extending a widget

`ButtonGroup`, `CheckboxList` and `RadioList` can be subclassed; their setters return `static`, so a subclass keeps
its class through the configuration. Their state is `private`: a subclass works through the public setters and
`render()`.

## What stays private

The package keeps the visibility of `yiisoft/html`. Besides `$attributes`, the state of the tags is `private`:

- the content, `encode` and `doubleEncode` flags of `TagContentTrait`;
- the items of `ListTag`, the rows of `TableRowsContainerTag`, the sources of `TagSourcesTrait`, the tracks and the
  fallback of `MediaTag`;
- the label and uncheck settings of `BooleanInputTag`;
- the items, prompt and values of `Select`;
- the name and the void / normal type of `CustomTag`;
- the state of the widgets.

A subclass reaches this state only through the public setters and what the class renders.

`NoEncode::__construct()` is `private`: `NoEncode::string()` is the way to create one, from a subclass as well.

In `Aurelia`, the list of binding commands (`BINDING_COMMANDS`) and the methods that read a key
(`extractBindingCommand()`, `getBaseName()`, `camelToKebab()`) are `private`, and the two public methods call them
through `self::`. A new binding command is added to the constant in this package.
