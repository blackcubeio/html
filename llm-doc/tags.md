# html — Tags

## 1. Families and bases

| Base (`Tag\Base\*`) | Tags |
|---|---|
| `NormalTag` + `TagContentTrait` | `A`, `Address`, `Article`, `Aside`, `B`, `Body`, `Button`, `Caption`, `Code`, `Datalist`, `Div`, `Em`, `Fieldset`, `Footer`, `Form`, `H1`…`H6`, `Header`, `Hgroup`, `Html`, `I`, `Label`, `Legend`, `Li`, `Nav`, `Noscript`, `Option`, `P`, `Pre`, `Section`, `Small`, `Span`, `Strong`, `Textarea`, `Title` |
| `NormalTag` (own content) | `Colgroup`, `Optgroup`, `Picture` (+ `TagSourcesTrait`), `Script`, `Select`, `Style`, `Table`, `Tr` |
| `VoidTag` | `Br`, `Col`, `Hr`, `Img`, `Link`, `Meta`, `Source`, `Track` |
| `InputTag` (extends `VoidTag`) | `Input`, `Input\Color`, `Input\File`, `Input\Range` |
| `TableCellTag` (extends `NormalTag`) | `Td`, `Th` |
| `Tag` | `CustomTag` |

| Base (`Tag\Base\*`) | Extends | Tags |
|---|---|---|
| `ListTag` | `NormalTag` | `Ol`, `Ul` |
| `TableRowsContainerTag` | `NormalTag` | `Tbody`, `Tfoot`, `Thead` |
| `MediaTag` + `TagSourcesTrait` | `NormalTag` | `Audio`, `Video` |
| `BooleanInputTag` | `InputTag` | `Input\Checkbox`, `Input\Radio` |

All eleven bases live in `Blackcube\Html\Tag\Base`, without `final`. Five of them type a concrete tag: `ListTag::items(Li ...$items)` (`src/Tag/Base/ListTag.php:33`), `TableRowsContainerTag::rows(Tr ...$rows)` (`:32`), `TagSourcesTrait::sources(Source ...$sources)` (`:29`), `MediaTag::tracks(Track ...$tracks)` (`:69`), `BooleanInputTag` builds its uncheck input with `Input::hidden()` — those are the Blackcube tags; a yiisoft `Li` is not accepted by a Blackcube `Ul`.

## 2. Building a tag

- `new A()`, `new Img()`… — the constructor takes no argument (`src/Tag/Base/NormalTag.php:22`, `VoidTag.php:23`); `X::tag()` still works but is `@deprecated` upstream.
- `CustomTag`: `Html::tag('figure', $content, $attributes)`, `Html::normalTag()`, `Html::voidTag()`; the tag name decides whether it closes.
- Facade: `Html::a('Go', '/page')`, `Html::img('/logo.png', 'Logo')`, `Html::input('text', 'login', 'philippe')`… (see `html.md`).

## 3. Attributes (`Tag\Base\Tag`)

`attribute($name, $value)`, `attributes([...])` (replace), `addAttributes([...])` (merge), `unionAttributes([...])`, `id()`, `class(...)` (replace), `addClass(...)`, `addStyle()`, `removeStyle()`. All return `static`. `$attributes` is `protected array` (`src/Tag/Base/Tag.php:27`): a subclass reads and writes it directly in its hooks.

Rendering: `render()` = `before()` . `renderTag()` . `after()` (`src/Tag/Base/Tag.php:161`); `renderAttributes()` calls `prepareAttributes()` first (`:171-177`).

## 4. Content (`Tag\Base\TagContentTrait`)

`content(...$content)` (replace), `addContent(...$content)`, `encode(?bool)` — `null` encodes everything but `NoEncodeStringableInterface` objects, `true` encodes all, `false` nothing — `doubleEncode(bool)`. A tag object implements `NoEncodeStringableInterface`, so `Html::p(Html::a('Go', '/p'))` is not encoded. The state of the trait is `private`.

## 5. Own methods, ISO yiisoft

Each tag keeps its yiisoft methods with `static` return: `A::href()/url()/mailto()/nofollow()/rel()/target()`; `Img::src()/alt()/width()/height()/srcset()`; `Input::type()/name()/value()/…` and its factories `hidden()`, `text()`, `password()`, `file()`, `checkbox()`, `radio()`, `range()`, `color()`… (`src/Tag/Input.php:40-…`); `Select::name()/value()/values()/items()/options()/optionsData()/prompt()/promptOption()/disabled()/multiple()/required()/size()/unselectValue()` (`src/Tag/Select.php:51-251`); `Tr::cells()/addCells()/dataStrings()/headerStrings()` (`src/Tag/Tr.php:36-88`); `Source::src()/type()/srcset()/sizes()/media()/width()/height()` (`src/Tag/Source.php:29-81`); `Option::value()/selected()/disabled()/getValue()`; `Form::action()/method()/post()/get()/csrf()/…`; `MediaTag::fallback()/tracks()/src()/preload()/muted()/loop()/autoplay()/controls()`.

The factories that return another tag keep that tag as type: `Input::checkbox(): Checkbox` (`src/Tag/Input.php:111`) — a subclass of `Input` gets a `Checkbox`, not a subclass of it.

## 6. Measured

- `tests/Model/TagCest.php`: an anonymous subclass of `A` stays itself after `href()->target()->content()`; an anonymous subclass of `Input` gets itself from `hidden()`.
