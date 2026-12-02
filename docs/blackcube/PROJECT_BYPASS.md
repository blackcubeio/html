# PROJECT_BYPASS — blackcube/html

Checker findings acted by Philippe. One line per entry:
`<file> - <lineStart> - <linesCount> - <reason>`.

The files below mirror `yiisoft/html` 4.3 (`vendor/yiisoft/html/src`), redeclared
without `final` and with `static` returns, nothing else changed. They keep the
yiisoft form on purpose: a version bump of yiisoft/html is ported by diffing the
two trees. Decided on 2026-10-23.

- src/Html.php - 1 - 2818 - mirror of yiisoft/html kept ISO to diff version bumps
- src/IdGenerator.php - 1 - 51 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Tag/Base/BooleanInputTag.php - 1 - 208 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Tag/Base/Tag.php - 1 - 200 - mirror of yiisoft/html kept ISO to diff version bumps; the checker reads the method class() as a class declaration
- src/Tag/Fieldset.php - 1 - 93 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Tag/Img.php - 1 - 103 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Tag/Input/File.php - 1 - 126 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Tag/Input/Range.php - 1 - 165 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Tag/Select.php - 1 - 318 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Widget/ButtonGroup.php - 1 - 196 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Widget/CheckboxList/CheckboxList.php - 1 - 442 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Widget/RadioList/RadioList.php - 1 - 421 - mirror of yiisoft/html kept ISO to diff version bumps
