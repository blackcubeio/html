# Documentation — blackcube/html

The tags, the widgets and the `Html` facade of `yiisoft/html` 4.3, redeclared without `final` so that an application
or a package can extend them, and `Aurelia`, a helper that builds Aurelia 2 attributes from a PHP array.

## What this package gives you

```
┌──────────────────────────────────────────────────────────────────────┐
│  Html                     the facade: 150 static methods,            │
│                           the same list as Yiisoft\Html\Html         │
├──────────────────────────────────────────────────────────────────────┤
│  Tag\*                    113 tags: A, Div, Img, Select, CustomTag…  │
│  Tag\Input\*              Checkbox, Color, File, Radio, Range        │
│  Tag\Base\*               the bases the tags extend                  │
├──────────────────────────────────────────────────────────────────────┤
│  Widget\ButtonGroup       a group of buttons                         │
│  Widget\CheckboxList\*    CheckboxList; CheckboxItem, the item data  │
│  Widget\RadioList\*       RadioList; RadioItem, the item data        │
├──────────────────────────────────────────────────────────────────────┤
│  Aurelia                  Aurelia 2 custom attribute / element       │
│  NoEncode                 a string rendered without encoding         │
│  IdGenerator              the ids of Html::generateId()              │
└──────────────────────────────────────────────────────────────────────┘
```

Every class lives in the `Blackcube\Html` namespace. None of them is `final`. The package carries no semantics: no
colour, no size, no CSS class.

## Contents

| File | Topic |
|---|---|
| [installation.md](installation.md) | Composer install, requirements, what needs no wiring |
| [html.md](html.md) | The facade: the `use` swap, the factories, the string helpers, `generateId()` |
| [tags.md](tags.md) | Tag families and their bases, building a tag, attributes, content and encoding, `CustomTag`, inputs, widgets |
| [aurelia.md](aurelia.md) | `attributesCustomAttribute()` and `attributesCustomElement()`: keys, binding commands, values |
| [extension.md](extension.md) | Subclassing a tag, the render hooks, the static factories, the facade, the widgets; what stays private |

## When to use what

| You want… | Use |
|---|---|
| The code written for `yiisoft/html`, with tags you can extend | `use Blackcube\Html\Html;` instead of `use Yiisoft\Html\Html;`, see [html.md](html.md) |
| A tag built as an object | `new A()`, `new Div()`…, see [tags.md](tags.md) |
| A tag whose name is not in the list (custom element) | `Html::tag($name)` or `new CustomTag($name)` |
| A string inserted as is in the content of a tag | `NoEncode::string($html)` |
| The value of an Aurelia 2 custom attribute | `Aurelia::attributesCustomAttribute([...])`, see [aurelia.md](aurelia.md) |
| The attributes of an Aurelia 2 custom element | `Aurelia::attributesCustomElement([...])` |
| A tag with your own behaviour | a subclass of the tag, see [extension.md](extension.md) |

## Conventions

- **Immutable objects.** Every setter of a tag or a widget works on a clone and returns it; the instance it is called
  on is left unchanged.
- **`static` returns.** Setters return `static` and the factories of a class use `new static()`: a subclass keeps its
  class through the calls.
- **Blackcube tags together.** The bases type their children with the Blackcube classes: a `Ul` takes Blackcube `Li`
  items, not `Yiisoft\Html\Tag\Li`.
- **Same interface for encoding.** Tags, widgets and `NoEncode` implement `Yiisoft\Html\NoEncodeStringableInterface`,
  the only yiisoft type the package keeps: placed in the content of a tag, they are not encoded, and neither are the
  tags of `yiisoft/html`.

## License

BSD-3-Clause, see `LICENSE.md`. The tags, the widgets and the facade are the work of the Yii Software team, released
under the BSD-3-Clause License in `yiisoft/html`, redeclared here without `final` and with `static` return types.
