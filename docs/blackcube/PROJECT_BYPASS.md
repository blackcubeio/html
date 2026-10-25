# PROJECT_BYPASS — blackcube/html

Checker findings acted by Philippe. One line per entry:
`<file> - <lineStart> - <linesCount> - <reason>`.

The files below mirror `yiisoft/html` 4.2 (`vendor/yiisoft/html/src`), redeclared
without `final` and with `static` returns, nothing else changed. They keep the
yiisoft form on purpose: a version bump of yiisoft/html is ported by diffing the
two trees. Decided on 2026-10-23.

- src/Html.php - 1 - 2055 - mirror of yiisoft/html kept ISO to diff version bumps
- src/IdGenerator.php - 1 - 51 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Tag/Base/BooleanInputTag.php - 1 - 202 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Tag/Base/Tag.php - 1 - 202 - mirror of yiisoft/html kept ISO to diff version bumps; the checker reads the method class() as a class declaration
- src/Tag/Fieldset.php - 1 - 90 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Tag/Img.php - 1 - 103 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Tag/Input/File.php - 1 - 116 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Tag/Input/Range.php - 1 - 154 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Tag/Select.php - 1 - 318 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Widget/ButtonGroup.php - 1 - 180 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Widget/CheckboxList/CheckboxList.php - 1 - 406 - mirror of yiisoft/html kept ISO to diff version bumps
- src/Widget/RadioList/RadioList.php - 1 - 385 - mirror of yiisoft/html kept ISO to diff version bumps
