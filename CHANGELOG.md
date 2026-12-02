# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

## [1.1.0] - 2026-12-02

### Added

- The 47 tags `yiisoft/html` 4.3 brings, each with its class in `Tag\*` and its factory on the `Html` facade: `abbr`, `area`, `base`, `bdi`, `bdo`, `blockquote`, `canvas`, `cite`, `data`, `dd`, `del`, `details`, `dfn`, `dialog`, `dl`, `dt`, `embed`, `figcaption`, `figure`, `head`, `iframe`, `ins`, `kbd`, `main`, `map`, `mark`, `menu`, `meter`, `object` (`Tag\ObjectTag`), `output`, `progress`, `q`, `rp`, `rt`, `ruby`, `s`, `samp`, `search`, `slot`, `sub`, `summary`, `sup`, `template`, `time`, `u`, `var` (`Tag\VarTag`), `wbr`.
- `Html::addCssClass()` takes conditional classes: in the array, a string key with a boolean value adds the class when the value is `true` (`['active' => true, 'hidden' => false]`).

### Changed

- The mirror follows `yiisoft/html` 4.3: `yiisoft/html` `^4.3` is required. The docblocks carry the upstream PHPStan annotations in place of the Psalm ones.

## [1.0.0] - 2026-10-25

Initial release.
