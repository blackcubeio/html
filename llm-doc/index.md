# blackcube/html — LLM index

**Role:** the tags, widgets and `Html` facade of `yiisoft/html` 4.3, redeclared without `final` so that an application or a package can extend them; plus `Aurelia`, the helper that turns a PHP array into Aurelia 2 custom attribute / custom element attributes. No semantics: no colour, no size, no CSS class.

## Package card

| | |
|---|---|
| Namespace | `Blackcube\Html` |
| Tags | `Tag\*` (113 classes, `CustomTag` included), `Tag\Input\*` (`Checkbox`, `Color`, `File`, `Radio`, `Range`) |
| Bases | `Tag\Base\*`, all eleven: `Tag`, `NormalTag`, `VoidTag`, `InputTag`, `TableCellTag`, `TagContentTrait`, `ListTag`, `TableRowsContainerTag`, `TagSourcesTrait`, `MediaTag`, `BooleanInputTag` |
| Kept from yiisoft | the interface `Yiisoft\Html\NoEncodeStringableInterface`, nothing else |
| Facade | `Html` (`src/Html.php:165`), same 150 static methods as `Yiisoft\Html\Html`, returns Blackcube tags |
| Widgets | `Widget\ButtonGroup`, `Widget\CheckboxList\CheckboxList` + `CheckboxItem`, `Widget\RadioList\RadioList` + `RadioItem` |
| Helpers | `Aurelia`, `NoEncode`, `IdGenerator` |
| Requires | PHP ^8.2, `yiisoft/html` ^4.3 (brings `yiisoft/arrays`, `yiisoft/json`, `yiisoft/strings`) |
| Yii config | none |
| License | BSD-3-Clause; the code is yiisoft's, redeclared |

## Rules

- A tag is built with `new X()` (`tag()` is `@deprecated` upstream, `src/Tag/Base/NormalTag.php:27`) or through the facade. Every setter clones (`$new = clone $this`) and returns `static`: a subclass keeps its class through the chain.
- Static factories use `new static()`: `Input::hidden()` (`src/Tag/Input.php:40`), `NoEncode::string()` (`src/NoEncode.php:39`), `ButtonGroup::create()`, `CheckboxList::create()`, `RadioList::create()`. Called on a subclass, they return the subclass.
- Rendering is ISO yiisoft: same method names, same signatures, same HTML; it is tested upstream. The tests here cover what the package adds: extension (`tests/Model/TagCest.php`, `HtmlCest.php`) and `Aurelia` (`AureliaCest.php`).
- The bases type the Blackcube tags: `ListTag::items(Li ...)` (`src/Tag/Base/ListTag.php:33`), `TableRowsContainerTag::rows(Tr ...)` (`:32`), `TagSourcesTrait::sources(Source ...)` (`:29`), `MediaTag::tracks(Track ...)` (`:50`), `BooleanInputTag` renders its uncheck input with `Input::hidden()`. A yiisoft `Li` is not accepted by a Blackcube `Ul`.
- Nothing is `final` in `src/`: every method of every base is overridable. The render hooks are `prepareAttributes()`, `before()`, `after()` (`src/Tag/Base/Tag.php:175-182`), `prepend()` (`src/Tag/Base/NormalTag.php:53`), `getName()`, `generateContent()`. See `extension.md`.
- The mirrored files keep the yiisoft form (`!empty`, several `return`, inline arrays…) so that a version bump of yiisoft/html is ported by diffing `vendor/yiisoft/html/src` against `src`. The 11 files the checkers flag are acted in `docs/blackcube/PROJECT_BYPASS.md`; do not restyle them.
- `Aurelia` is the single source of Aurelia attributes on the PHP side; the same class exists today in `Blackcube\Form` and `Blackcube\Bleet`, to be removed when those packages move onto this one.

## Parts

| File | Content | Read when |
|---|---|---|
| `tags.md` | Tag families and their base, constructor, content/encoding, attributes; the five redeclared bases; `CustomTag`; the `Input` family and its factories. | before building or extending a tag |
| `html.md` | The facade: the `use` swap, what each method returns, the string helpers (`encode`, `openTag`, `renderTagAttributes`, `addCssClass`…), `generateId()`. | before using the facade |
| `aurelia.md` | `attributesCustomAttribute()` / `attributesCustomElement()`: key conversion, binding commands, value encoding and escaping, skipped values, differences between the two. | before posting Aurelia attributes from PHP |
| `extension.md` | What extends (subclass of a tag, of the facade, of a widget; static factories), what does not (`private` state), the hooks. | before extending |
