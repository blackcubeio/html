# html — The `Html` facade

`Blackcube\Html\Html` (`src/Html.php:165`) is `Yiisoft\Html\Html` with its imports moved to `Blackcube\Html\Tag\*` and `Blackcube\Html\Widget\*`. `get_class_methods()` gives the same list for both (`tests/Model/HtmlCest.php::sameApiAsYiisoft`).

## 1. The swap

```php
use Blackcube\Html\Html;   // instead of Yiisoft\Html\Html
```

Nothing else changes in the calling code. Every factory returns the Blackcube tag: `Html::a(): Tag\A`, `Html::img(): Tag\Img`, `Html::input(): Tag\Input`, `Html::checkbox(): Tag\Input\Checkbox`, `Html::select(): Tag\Select`, `Html::ul(): Tag\Ul`, `Html::table(): Tag\Table`, `Html::video(): Tag\Video`, `Html::tag(): Tag\CustomTag`, `Html::html(): Tag\Html`, `Html::checkboxList(): Widget\CheckboxList\CheckboxList`, `Html::radioList(): Widget\RadioList\RadioList`.

## 2. Factories (signatures as in yiisoft 4.3)

| Method | Signature | Returns |
|---|---|---|
| `tag` / `normalTag` | `(string $name, $content = '', array $attributes = [])` | `CustomTag` |
| `voidTag` | `(string $name, array $attributes = [])` | `CustomTag` |
| `a` | `($content = '', ?string $url = null, array $attributes = [])` | `A` |
| `mailto` | `($content, ?string $mail = null, array $attributes = [])` | `A` |
| `img` | `(?string $url = null, ?string $alt = '', array $attributes = [])` | `Img` |
| `form` | `(?string $action = null, ?string $method = null, array $attributes = [])` | `Form` |
| `label` | `($content = '', ?string $for = null)` | `Label` |
| `input` | `(string $type, ?string $name = null, $value = null, array $attributes = [])` | `Input` |
| `textInput` / `hiddenInput` / `passwordInput` | `(?string $name = null, $value = null, array $attributes = [])` | `Input` |
| `buttonInput` | `(?string $label = 'Button', array $attributes = [])` | `Input` |
| `submitInput` | `(?string $label = 'Submit', array $attributes = [])` | `Input` |
| `resetInput` | `(?string $label = 'Reset', array $attributes = [])` | `Input` |
| `checkbox` / `radio` | `(?string $name = null, $value = null, array $attributes = [])` | `Checkbox` / `Radio` |
| `file` / `range` / `color` | same shape | `File` / `Range` / `Color` |
| `textarea` | `(?string $name = null, $value = null, array $attributes = [])` | `Textarea` |
| `select` | `(?string $name = null)` | `Select` |
| `option` | `($content = '', $value = null)` | `Option` |
| `optgroup` | `()` | `Optgroup` |
| `button` | `(string\|Stringable\|int\|float\|null $content = 'Button', array $attributes = [])` | `Button` |
| `submitButton` | `(string\|Stringable\|int\|float\|null $content = 'Submit', array $attributes = [])` | `Button` |
| `resetButton` | `(string\|Stringable\|int\|float\|null $content = 'Reset', array $attributes = [])` | `Button` |
| `checkboxList` / `radioList` | `(string $name)` | `CheckboxList` / `RadioList` |
| `ul` / `ol` / `table` / `thead` / `tbody` / `tfoot` / `tr` / `col` / `colgroup` / `datalist` / `fieldset` | `(array $attributes = [])` | the tag |
| `li` / `td` / `th` / `caption` / `div` / `span` / `p` / `h1`…`h6` / `em` / `strong` / `small` / `b` / `i` / `code` / `pre` / `body` / `article` / `section` / `nav` / `aside` / `hgroup` / `header` / `footer` / `address` / `legend` / `title` | `($content = '', array $attributes = [])` | the tag |
| `html` | `($content = '', ?string $lang = null, array $attributes = [])` | `Tag\Html` |
| `br` / `video` / `audio` / `picture` / `source` | `()` | the tag |
| `track` | `(?string $src = null)` | `Track` |
| `hr` / `meta` | `(array $attributes = [])` | the tag |
| `link` | `(?string $url = null, array $attributes = [])` | `Link` |
| `cssFile` | `(string $url, array $attributes = [])` | `Link` |
| `script` / `javaScriptFile` / `style` / `noscript` | content or url first | `Script` / `Style` / `Noscript` |
| `abbr` / `bdi` / `bdo` / `blockquote` / `canvas` / `cite` / `data` / `dd` / `del` / `details` / `dfn` / `dialog` / `dl` / `dt` / `figcaption` / `figure` / `head` / `ins` / `kbd` / `main` / `map` / `mark` / `meter` / `output` / `progress` / `q` / `rp` / `rt` / `ruby` / `s` / `samp` / `search` / `slot` / `sub` / `summary` / `sup` / `template` / `time` / `u` | `($content = '', array $attributes = [])` | the tag |
| `object` / `var` | `($content = '', array $attributes = [])` | `ObjectTag` / `VarTag` |
| `area` | `(?string $alt = null, array $attributes = [])` | `Area` |
| `base` | `(?string $url = null, array $attributes = [])` | `Base` |
| `embed` / `iframe` | `(?string $src = null, array $attributes = [])` | `Embed` / `Iframe` |
| `menu` | `(array $attributes = [])` | `Menu` |
| `wbr` | `()` | `Wbr` |

Exact signatures: `src/Html.php:322-2372`.

## 3. String helpers (ISO yiisoft, no tag involved)

`encode()`, `encodeAttribute()`, `encodeUnquotedAttribute()`, `escapeJavaScriptStringValue()`, `openTag()`, `closeTag()`, `renderTagAttributes()`, `addCssClass()` / `removeCssClass()` (by reference), `addCssStyle()` / `removeCssStyle()`, `cssStyleFromArray()`, `cssStyleToArray()`, `normalizeRegexpPattern()`, `getArrayableName()`, `getNonArrayableName()`, `generateId(string $prefix = 'i')` (`src/Html.php:192`, through `IdGenerator::generate()`, `src/IdGenerator.php:34`: prefix + `hrtime(true)` + counter).

`addCssClass()` takes conditional classes: in the array, a string key with a boolean value adds the class when the value is `true`. `addCssClass($attributes, ['active' => true, 'hidden' => false, 'plain'])` on `['class' => 'base']` gives `['class' => ['base', 'active', 'plain']]`.

`openTag('div', ['class' => 'x', 'data' => ['role' => 'test']])` → `<div class="x" data-role="test">`: `data`, `data-ng`, `ng`, `aria` arrays expand to one attribute per key; `class` and `aria-describedby` arrays join with a space (`DATA_ATTRIBUTES`, `ATTRIBUTES_WITH_CONCATENATED_VALUES`).

## 4. Measured

`tests/Model/HtmlCest.php`: `get_class_methods()` is the same list on both facades; a subclass of the facade still returns Blackcube tags. The HTML itself is yiisoft's, tested upstream.
