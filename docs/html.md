# The `Html` facade

`Blackcube\Html\Html` is a class of static methods. It has the same methods as `Yiisoft\Html\Html` 4.3, with the same
parameters, and its factories return the tags and widgets of this package.

```php
use Blackcube\Html\Html;

echo Html::a('Go', '/page')->addClass('link');
echo Html::ul()->strings(['one', 'two']);
echo Html::checkboxList('colors')->items(['r' => 'Red', 'b' => 'Blue'])->value('b');
echo Html::openTag('div', ['class' => 'card']);
```

## Factories

A factory creates a tag, sets what its arguments give, and returns it. The tag is then configured with its own
methods, see [tags.md](tags.md).

| Method | Signature | Returns |
|---|---|---|
| `tag`, `normalTag` | `(string $name, $content = '', array $attributes = [])` | `CustomTag` |
| `voidTag` | `(string $name, array $attributes = [])` | `CustomTag` |
| `a` | `($content = '', ?string $url = null, array $attributes = [])` | `A` |
| `mailto` | `($content, ?string $mail = null, array $attributes = [])` | `A` |
| `img` | `(?string $url = null, ?string $alt = '', array $attributes = [])` | `Img` |
| `form` | `(?string $action = null, ?string $method = null, array $attributes = [])` | `Form` |
| `label` | `($content = '', ?string $for = null)` | `Label` |
| `input` | `(string $type, ?string $name = null, $value = null, array $attributes = [])` | `Input` |
| `textInput`, `hiddenInput`, `passwordInput` | `(?string $name = null, $value = null, array $attributes = [])` | `Input` |
| `buttonInput`, `submitInput`, `resetInput` | `(?string $label = 'Button' / 'Submit' / 'Reset', array $attributes = [])` | `Input` |
| `checkbox`, `radio`, `file`, `range`, `color` | `(?string $name = null, $value = null, array $attributes = [])` | `Tag\Input\Checkbox`, `Radio`, `File`, `Range`, `Color` |
| `textarea` | `(?string $name = null, $value = null, array $attributes = [])` | `Textarea` |
| `select` | `(?string $name = null)` | `Select` |
| `option` | `($content = '', $value = null)` | `Option` |
| `optgroup` | `()` | `Optgroup` |
| `button`, `submitButton`, `resetButton` | `($content = 'Button' / 'Submit' / 'Reset', array $attributes = [])` | `Button` |
| `checkboxList`, `radioList` | `(string $name)` | `CheckboxList`, `RadioList` |
| `ul`, `ol`, `menu`, `table`, `thead`, `tbody`, `tfoot`, `tr`, `col`, `colgroup`, `datalist`, `fieldset`, `hr`, `meta` | `(array $attributes = [])` | the tag |
| `br`, `video`, `audio`, `picture`, `source`, `wbr` | `()` | the tag |
| `track` | `(?string $src = null)` | `Track` |
| `html` | `($content = '', ?string $lang = null, array $attributes = [])` | `Tag\Html` |
| `link` | `(?string $url = null, array $attributes = [])` | `Link` |
| `cssFile` | `(string $url, array $attributes = [])` | `Link` |
| `javaScriptFile` | `(string $url, array $attributes = [])` | `Script` |
| `script`, `style` | `($content = '', array $attributes = [])` | `Script`, `Style` |
| `noscript` | `($content = '')` | `Noscript` |
| `area` | `(?string $alt = null, array $attributes = [])` | `Area` |
| `base` | `(?string $url = null, array $attributes = [])` | `Base` |
| `embed`, `iframe` | `(?string $src = null, array $attributes = [])` | `Embed`, `Iframe` |
| `object`, `var` | `($content = '', array $attributes = [])` | `ObjectTag`, `VarTag` |
| every other tag: `div`, `span`, `p`, `h1`…`h6`, `li`, `td`, `th`, `dl`, `dt`, `dd`, `section`, `title`, `legend`… | `($content = '', array $attributes = [])` | the tag |

`$content` accepts `string|Stringable|int|float|null`, except for `script()` and `style()`: `string|Stringable`. The
exact signatures, with the type of each `$value`, are in `src/Html.php`.

## String helpers

These methods return strings or work on an attribute array; no tag object is involved.

| Method | Effect |
|---|---|
| `encode($content, bool $doubleEncode = true, string $encoding = 'UTF-8')` | Encodes special characters for the content of a tag. |
| `encodeAttribute()`, `encodeUnquotedAttribute()` | Encode a value for a quoted or unquoted attribute. |
| `escapeJavaScriptStringValue($value)` | Escapes a value for a JavaScript string. |
| `openTag(string $name, array $attributes = [])`, `closeTag(string $name)` | The opening and closing tags as strings. |
| `renderTagAttributes(array $attributes)` | The attributes as a string, with a leading space. |
| `addCssClass(array &$attributes, $class)`, `removeCssClass(array &$attributes, $class)` | Change the `class` entry of an attribute array, by reference. |
| `addCssStyle(array &$attributes, $style, bool $overwrite = true)`, `removeCssStyle(array &$attributes, $properties)` | Change the `style` entry, by reference. |
| `cssStyleFromArray(array $style)`, `cssStyleToArray($style)` | Convert a style between its array and string forms. |
| `normalizeRegexpPattern(string $regexp, ?string $delimiter = null)` | A PHP regular expression made usable in a `pattern` attribute. |
| `getArrayableName(string $name)`, `getNonArrayableName(string $name)` | Add or remove the trailing `[]` of a field name. |

Attribute arrays are rendered with these rules:

- `data`, `data-ng`, `ng` and `aria` given as arrays expand to one attribute per key;
- `class` and `aria-describedby` given as arrays are joined with a space;
- `true` renders the attribute without a value, `null` and `false` omit it.

```php
echo Html::openTag('div', ['class' => ['a', 'b'], 'data' => ['role' => 'test']]);
// <div class="a b" data-role="test">

echo Html::renderTagAttributes(['disabled' => true, 'title' => null, 'aria' => ['label' => 'Close']]);
//  disabled aria-label="Close"
```

`addCssClass()` takes conditional classes: a string key with a boolean value adds the key when the value is `true`.

```php
$attributes = ['class' => 'base'];
Html::addCssClass($attributes, ['active' => true, 'hidden' => false, 'plain']);
// $attributes === ['class' => ['base', 'active', 'plain']]
```

## `generateId()`

`Html::generateId(string $prefix = 'i'): string` returns `IdGenerator::generate($prefix)`: the prefix, the value of
`hrtime(true)`, then a counter. Setting `IdGenerator::$useSeed` to `false` drops the `hrtime()` part, which gives
predictable ids, for instance in tests:

```php
use Blackcube\Html\IdGenerator;

IdGenerator::$useSeed = false;
echo Html::generateId();            // i1
echo Html::generateId();            // i2
echo Html::generateId('field-');    // field-1
```

## Extending the facade

`Html` can be subclassed: see [extension.md](extension.md).
