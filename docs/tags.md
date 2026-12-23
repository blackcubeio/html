# Tags

Each HTML tag is a class of `Blackcube\Html\Tag`, with the methods of its `yiisoft/html` counterpart. Every setter
works on a clone and returns `static`.

## Building a tag

A tag is created with its constructor, which takes no argument, or through the facade:

```php
use Blackcube\Html\Html;
use Blackcube\Html\Tag\A;

echo (new A())->href('/page')->target('_blank')->content('Go');
echo Html::a('Go', '/page')->target('_blank');
// <a href="/page" target="_blank">Go</a>
```

The tags also keep the static `tag()` method of `yiisoft/html`, marked `@deprecated` there and here: use the
constructor.

A tag is rendered by `render()`; `__toString()` calls it, so `echo` or `<?= ?>` is enough in a view.

## Families and bases

The tags extend the bases of `Blackcube\Html\Tag\Base`:

| Base | Tags |
|---|---|
| `NormalTag` + `TagContentTrait` | `A`, `Abbr`, `Address`, `Article`, `Aside`, `B`, `Bdi`, `Bdo`, `Blockquote`, `Body`, `Button`, `Canvas`, `Caption`, `Cite`, `Code`, `Data`, `Datalist`, `Dd`, `Del`, `Details`, `Dfn`, `Dialog`, `Div`, `Dl`, `Dt`, `Em`, `Fieldset`, `Figcaption`, `Figure`, `Footer`, `Form`, `H1`…`H6`, `Head`, `Header`, `Hgroup`, `Html`, `I`, `Ins`, `Kbd`, `Label`, `Legend`, `Li`, `Main`, `Map`, `Mark`, `Meter`, `Nav`, `Noscript`, `ObjectTag`, `Option`, `Output`, `P`, `Pre`, `Progress`, `Q`, `Rp`, `Rt`, `Ruby`, `S`, `Samp`, `Search`, `Section`, `Slot`, `Small`, `Span`, `Strong`, `Sub`, `Summary`, `Sup`, `Template`, `Textarea`, `Time`, `Title`, `U`, `VarTag` |
| `NormalTag`, own content | `Colgroup`, `Iframe`, `Optgroup`, `Picture` (+ `TagSourcesTrait`), `Script`, `Select`, `Style`, `Table`, `Tr` |
| `VoidTag` | `Area`, `Base`, `Br`, `Col`, `Embed`, `Hr`, `Img`, `Link`, `Meta`, `Source`, `Track`, `Wbr` |
| `InputTag` (extends `VoidTag`) | `Input`, `Input\Color`, `Input\File`, `Input\Range` |
| `BooleanInputTag` (extends `InputTag`) | `Input\Checkbox`, `Input\Radio` |
| `TableCellTag` (extends `NormalTag`) | `Td`, `Th` |
| `ListTag` (extends `NormalTag`) | `Menu`, `Ol`, `Ul` |
| `TableRowsContainerTag` (extends `NormalTag`) | `Tbody`, `Tfoot`, `Thead` |
| `MediaTag` + `TagSourcesTrait` (extends `NormalTag`) | `Audio`, `Video` |
| `Tag` | `CustomTag` |

`Tag` is the root of all of them. The bases that hold child tags type them with the Blackcube classes:

| Method | Accepts |
|---|---|
| `ListTag::items(Li ...$items)` | `Blackcube\Html\Tag\Li` |
| `TableRowsContainerTag::rows(Tr ...$rows)` | `Blackcube\Html\Tag\Tr` |
| `TagSourcesTrait::sources(Source ...$sources)` | `Blackcube\Html\Tag\Source` |
| `MediaTag::tracks(Track ...$tracks)` | `Blackcube\Html\Tag\Track` |

```php
use Blackcube\Html\Tag\Li;
use Blackcube\Html\Tag\Ul;

echo (new Ul())->items((new Li())->content('one'), (new Li())->content('two'));
echo (new Ul())->strings(['one', 'two']);    // same output
```

## Attributes

Every tag inherits these methods from `Tag`:

| Method | Effect |
|---|---|
| `attribute(string $name, mixed $value)` | Sets one attribute. |
| `attributes(array $attributes)` | Replaces all the attributes. |
| `addAttributes(array $attributes)` | Merges; a name already set is replaced. |
| `unionAttributes(array $attributes)` | Merges; a name already set is kept. |
| `id(?string $id)` | Sets the `id`; an empty string throws a `LogicException`. |
| `class(...$class)` | Replaces the classes. |
| `addClass(...$class)` | Adds classes. |
| `addStyle(array\|string $style, bool $overwrite = true)`, `removeStyle(string\|array $properties)` | Change the `style` attribute. |

```php
echo Html::div()
    ->id('box')
    ->class('a', 'b')
    ->addClass('c')
    ->attribute('data-role', 'x')
    ->addStyle(['width' => '10px']);
// <div id="box" class="a b c" data-role="x" style="width: 10px;"></div>
```

The attributes are rendered with the rules of `Html::renderTagAttributes()`, see [html.md](html.md).

## Content and encoding

The tags that use `TagContentTrait` take their content through:

| Method | Effect |
|---|---|
| `content(...$content)` | Replaces the content. |
| `addContent(...$content)` | Appends to the content. |
| `encode(?bool $encode)` | `null` (default): everything is encoded except the objects that implement `NoEncodeStringableInterface`; `true`: everything is encoded; `false`: nothing is. |
| `doubleEncode(bool $doubleEncode)` | Whether entities already encoded are encoded again; `true` by default. |

Tags, widgets and `NoEncode` implement `Yiisoft\Html\NoEncodeStringableInterface`, so they are inserted as they are:

```php
use Blackcube\Html\NoEncode;

echo Html::p('<b>bold</b>');                        // <p>&lt;b&gt;bold&lt;/b&gt;</p>
echo Html::p('<b>bold</b>')->encode(false);         // <p><b>bold</b></p>
echo Html::p(NoEncode::string('<b>bold</b>'));      // <p><b>bold</b></p>
echo Html::p(Html::a('Go', '/page'));               // <p><a href="/page">Go</a></p>
```

`NoEncode::string(string $value)` is the only way to create a `NoEncode`: its constructor is private.

## `CustomTag`

`CustomTag` renders a tag of any name. Its constructor takes the name:

```php
use Blackcube\Html\Tag\CustomTag;

echo (new CustomTag('bleet-dialog'))->content('x');        // <bleet-dialog>x</bleet-dialog>
echo Html::tag('figure', 'x', ['class' => 'f']);           // <figure class="f">x</figure>
echo Html::tag('br');                                       // <br>
echo Html::tag('my-element')->void();                       // <my-element>
```

By default the name decides whether the tag is void: `area`, `base`, `br`, `col`, `command`, `embed`, `hr`, `img`,
`input`, `keygen`, `link`, `meta`, `param`, `source`, `track` and `wbr` render without content and closing tag.
`normal()` and `void()` force one form or the other. `open()` and `close()` return the opening and closing tags alone.

## Inputs

`Input` has static factories:

| Factory | Returns |
|---|---|
| `Input::hidden($name, $value)`, `Input::text()`, `Input::password()` | `static` |
| `Input::button($label)`, `Input::submitButton()`, `Input::resetButton()` | `static` |
| `Input::file()` | `Input\File` |
| `Input::checkbox()`, `Input::radio()` | `Input\Checkbox`, `Input\Radio` |
| `Input::range()`, `Input::color()` | `Input\Range`, `Input\Color` |

```php
use Blackcube\Html\Tag\Input;

echo Input::hidden('token', 'abc');
// <input type="hidden" name="token" value="abc">
```

`InputTag` gives every input `name()`, `value()`, `form()`, `readonly()`, `required()` and `disabled()`.
`Checkbox` and `Radio` add `checked()`, `label()`, `sideLabel()`, `labelEncode()`, `uncheckValue()`, `beforeInput()`
and `afterInput()`. With `uncheckValue()`, a hidden input carrying that value is rendered before the checkbox:

```php
echo Input::checkbox('agree', '1')->label('I agree')->uncheckValue('0');
// <input type="hidden" name="agree" value="0"><label><input name="agree" value="1" type="checkbox"> I agree</label>
```

`Select` takes its options with `optionsData()`, `options()` or `items()`, and the selected values with `value()` or
`values()`:

```php
echo Html::select('color')->optionsData(['r' => 'Red', 'b' => 'Blue'])->value('b');
// <select name="color">
// <option value="r">Red</option>
// <option value="b" selected>Blue</option>
// </select>
```

## Widgets

The widgets render a group of tags. They are created with their constructor or through the facade, configured with
setters that clone and return `static`, and rendered with `render()` or as a string.

| Widget | Constructor | Facade |
|---|---|---|
| `Widget\ButtonGroup` | `new ButtonGroup()` | none |
| `Widget\CheckboxList\CheckboxList` | `new CheckboxList(string $name)` | `Html::checkboxList($name)` |
| `Widget\RadioList\RadioList` | `new RadioList(string $name)` | `Html::radioList($name)` |

Their static `create()` is marked `@deprecated`, as in `yiisoft/html`: use the constructor.

```php
use Blackcube\Html\Widget\ButtonGroup;

echo (new ButtonGroup())->buttons(Html::submitButton('Save'), Html::resetButton('Reset'));
// <div>
// <button type="submit">Save</button>
// <button type="reset">Reset</button>
// </div>

echo Html::checkboxList('colors')->items(['r' => 'Red', 'b' => 'Blue'])->value('b');
// <div>
// <label><input name="colors[]" value="r" type="checkbox"> Red</label>
// <label><input name="colors[]" value="b" checked type="checkbox"> Blue</label>
// </div>
```

`CheckboxList::itemFormatter()` and `RadioList::itemFormatter()` take a closure that receives a `CheckboxItem` or a
`RadioItem` (the index, the name, the value, whether it is checked, the attributes and the label of the item) and
returns the HTML of that item.
