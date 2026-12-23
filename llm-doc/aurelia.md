# html — `Aurelia`

`Blackcube\Html\Aurelia` (`src/Aurelia.php:23`): two static methods, no state but a cached `Inflector`.

## 1. `attributesCustomAttribute(array $options): string` (`:45`)

Value of a custom attribute on an existing tag: `<button bleet-modal="id: myModal; url.bind: '/api/user/1';">`.

```php
Html::button('Edit')->attribute('bleet-modal', Aurelia::attributesCustomAttribute([
    'id' => 'myModal',
    'url.bind' => '/api/user/1',
    'autoClose' => true,
    'title.bind' => "it's",
    'skipped' => null,
]));
// "id: myModal; url.bind: '/api/user/1'; auto-close: true; title.bind: 'it\'s';"
```

| Key | Value | Result |
|---|---|---|
| plain, camelCase | string | key to kebab-case; `:` → `\:`, `;` → `\;` |
| plain | bool | `true` / `false` |
| with binding command (`.bind`, `.one-way`, `.two-way`, `.one-time`, `.trigger`, `.capture`, `.ref`, `.attr` — `BINDING_COMMANDS`, `:25`) | bool | `true` / `false` |
| with binding command | `int`, `float` | `Json::encode()`, not quoted (`:58-59`) |
| with binding command | anything else | `Json::encode()` without its outer quotes, `'` → `\'`, wrapped in single quotes |
| any | `null` | skipped |

Parts are joined with `; ` and the string ends with `;`.

## 2. `attributesCustomElement(array $options): array` (`:88`)

Attributes of a dedicated custom element: `Html::tag('bleet-dialog', '', Aurelia::attributesCustomElement([...]))->encode(false)`.

```php
Aurelia::attributesCustomElement([
    'fieldName' => 'content',
    'options.bind' => ['theme' => 'snow'],
    'disabled' => false,
    'content.bind' => 'text',
    'skipped' => null,
]);
// ['field-name' => 'content', 'options.bind' => '{"theme":"snow"}', 'disabled' => 'false', 'content.bind' => "'text'"]
```

Same key handling; differences with the custom attribute form: plain string values are not escaped (the tag renderer encodes them), and with a binding command an **array** value becomes its JSON with `'` → `\'` (not quoted, `:101-104`) — an array is a binding expression, a string a quoted literal.

## 3. Key conversion

`camelToKebab()` (`:142`) = `Yiisoft\Strings\Inflector::pascalCaseToId($input, '-')`: `fieldName` → `field-name`, `autoClose` → `auto-close`. The binding command is detected by suffix (`extractBindingCommand()`, `:126`), the base name converted, the suffix put back: `url.bind` stays `url.bind`, `optionsData.bind` → `options-data.bind`.

## 4. Measured

`tests/Model/AureliaCest.php`: the §2 example is asserted character by character (`customElement`, `:51-71`); the §1 example is asserted in two parts, `customAttribute` (`:25-37`, without `title.bind`) and `customAttributeEscaping` (`:39-49`, `title.bind` and an escaped plain value); `boundNumber` asserts bound numbers (`int`, `float`) on both methods.
