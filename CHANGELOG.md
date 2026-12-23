# Changelog

All notable changes to this project will be documented in this file.

## [2.0.0] - 2026-12-23

### Added

- `ValidationRulesEnricher`: gives `Field\Input` and `Field\Textarea` what the validation rules of their property say (`required`, `minlength`, `maxlength`, `pattern`, `min`, `max`). The mapping rule → attribute stays in `Yiisoft\FormModel\ValidationRulesEnricher`, called as is; the package only says which yiisoft field each of its fields stands for.
- `Field\Input::getType()`.

### Changed

- The major version follows the Blackcube 2.0.0 packages.
- `Field\Elastic::extractItems()` is `protected`: an interface package overrides it to translate the titles of the
  list options.
- Requires `blackcube/bridge-form-model` and `blackcube/html` `^2.0`.
- Declares the packages its code uses and used to receive through other dependencies: `yiisoft/validator`.

### Fixed

- `Field\Input` and `Field\Textarea` apply `enrichFromValidationRules()`: `Input` carried the trait without calling any enricher, `Textarea` did not carry it. Off by default, as in yiisoft/form.
- `Field\Textarea` renders `aria-invalid="true"` when its property carries a validation error, and `aria-describedby` on its error or its hint, as `Field\Input` does.

## [1.1.0] - 2026-12-02

## [1.0.0] - 2026-10-25

Initial release.
