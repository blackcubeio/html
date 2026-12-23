# Aurelia attributes

`Blackcube\Html\Aurelia` turns a PHP array into the attributes of an Aurelia 2 custom attribute or custom element. It
has two static methods and no state.

| Method | Returns | Used for |
|---|---|---|
| `attributesCustomAttribute(array $options)` | `string` | the value of a custom attribute placed on an existing tag |
| `attributesCustomElement(array $options)` | `array` | the attributes of a custom element |

## Keys

Both methods handle the keys the same way:

- a camelCase key becomes kebab-case: `fieldName` → `field-name`, `autoClose` → `auto-close`;
- a key that ends with a binding command keeps it: `url.bind` stays `url.bind`, `optionsData.bind` becomes
  `options-data.bind`. The commands recognised are `.bind`, `.one-way`, `.two-way`, `.one-time`, `.trigger`,
  `.capture`, `.ref` and `.attr`;
- an entry whose value is `null` is skipped.

## `attributesCustomAttribute()`

The result is a list of `key: value` parts joined with `; `, ending with `;`.

```php
use Blackcube\Html\Aurelia;
use Blackcube\Html\Html;

echo Aurelia::attributesCustomAttribute([
    'id' => 'myModal',
    'url.bind' => '/api/user/1',
    'autoClose' => true,
    'title.bind' => "it's",
    'skipped' => null,
]);
// id: myModal; url.bind: '/api/user/1'; auto-close: true; title.bind: 'it\'s';

echo Html::button('Edit')->attribute('bleet-modal', Aurelia::attributesCustomAttribute([
    'id' => 'myModal',
    'url.bind' => '/api/user/1',
]));
// <button type="button" bleet-modal="id: myModal; url.bind: &apos;/api/user/1&apos;;">Edit</button>
```

| Key | Value | Written as |
|---|---|---|
| plain | `bool` | `true` / `false` |
| plain | other | the value as a string, with `:` escaped as `\:` and `;` as `\;` |
| with a binding command | `bool` | `true` / `false` |
| with a binding command | `int`, `float` | the number, unquoted |
| with a binding command | string | the JSON-encoded string between single quotes, with `'` escaped as `\'` |

```php
echo Aurelia::attributesCustomAttribute([
    'url' => 'http://x;y',
    'reload.bind' => 2000,
    'ratio.bind' => 1.5,
    'duration' => 3000,
]);
// url: http\://x\;y; reload.bind: 2000; ratio.bind: 1.5; duration: 3000;
```

## `attributesCustomElement()`

The result is an array of attributes, to give to `Html::tag()` or to `attributes()` of a tag.

```php
echo Html::tag('bleet-editor', '', Aurelia::attributesCustomElement([
    'fieldName' => 'content',
    'options.bind' => ['theme' => 'snow'],
    'disabled' => false,
    'content.bind' => 'text',
    'skipped' => null,
]));
```

The array given to `Html::tag()` is:

```php
['field-name' => 'content', 'options.bind' => '{"theme":"snow"}', 'disabled' => 'false', 'content.bind' => "'text'"]
```

| Key | Value | Written as |
|---|---|---|
| plain | `bool` | `'true'` / `'false'` |
| plain | other | the value as a string, unescaped: the tag renderer encodes attributes |
| with a binding command | `bool` | `'true'` / `'false'` |
| with a binding command | array | its JSON, unquoted, with `'` escaped as `\'`: a binding expression |
| with a binding command | `int`, `float` | the number as a string, unquoted |
| with a binding command | string | the JSON-encoded string between single quotes, with `'` escaped as `\'`: a literal |

An array under a binding command is an expression Aurelia evaluates; a string under a binding command is a quoted
literal. `count.bind` with `5` gives `5`, with `'5'` gives `'5'`.

## Extending

The binding commands and the key conversion are `private` in `Aurelia`: see [extension.md](extension.md).
