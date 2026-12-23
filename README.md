# Blackcube Bridge Form

Form fields for Yii 3, in native HTML, without any styling.

[![License](https://img.shields.io/badge/license-BSD--3--Clause-blue.svg)](LICENSE.md)
[![Packagist Version](https://img.shields.io/packagist/v/blackcube/bridge-form.svg)](https://packagist.org/packages/blackcube/bridge-form)

Version française : [README.fr.md](README.fr.md).

## Installation

```bash
composer require blackcube/bridge-form
```

## Requirements

- PHP ^8.2
- yiisoft/form ^1.5, yiisoft/form-model ^1.1, yiisoft/validator ^2.6,
  yiisoft/widget ^2.2
- blackcube/html ^2.0, blackcube/bridge-form-model ^2.0

## What it is

The package builds the field: the block template, the containers, the
attributes, the name, the id, the value, the label, the hint and the errors,
everything `yiisoft/form` provides, assembled into a block ready to render.

It renders nothing but native HTML: an `input`, a `textarea`, a `select` with
its `optgroup`, a checkbox, a radio button, a file field. No CSS class, no
icon, nothing drawn, except `Radio` with a description, which writes
`relative flex items-start`, `flex h-6 items-center` and `ml-3 text-sm/6` on
its wrappers.

```
blackcube/html                the tags
blackcube/bridge-form-model   the model
blackcube/bridge-form         the fields
an interface project          inherits and styles them
```

## Usage

```php
use Blackcube\BridgeForm\Field\Input;

echo Input::create($model, 'email')->email()->render();
```

`create()` binds the field to a model property: name, id, value, label,
hint, placeholder and errors derive from it. Without a model, the field is
driven by hand:

```php
echo Input::widget()->name('email')->email()->render();
```

The rendering produces the whole block: label, field, hint, error.

`Input` and `Textarea` can take what the validation rules of the property
say, `required`, `minlength`, `maxlength`, `pattern`, `min`, `max`:

```php
echo Input::create($model, 'email')->email()->enrichFromValidationRules()->render();
```

It is off by default, as in yiisoft/form. The mapping from a rule to an
attribute is the one of `yiisoft/form-model`; an attribute set by the call
wins over the one the rules give.

In a list, `RadioList` or `CheckboxList`, each item takes an id that
`Blackcube\Html\IdGenerator` generates from the one of the field
(`Html::generateId()`). An application that wants sequential ids, 1, 2, 3,
sets `IdGenerator::$useSeed = false` at bootstrap.

## The fields

| field | class |
|-------|-------|
| text, password, email, date, number, telephone, hidden | `Input` |
| text area | `Textarea` |
| dropdown list, its options and its groups | `Select` |
| checkbox | `Checkbox` |
| switch, a checkbox the interface draws | `Toggle` |
| radio button | `Radio` |
| group of radio buttons | `RadioList` |
| group of checkboxes, sent as an array | `CheckboxList` |
| file field | `Upload` |
| field derived from a JSON schema | `Elastic` |
| label | `Label` |
| buttons | `Button`, `SubmitButton`, `ResetButton` |
| joined buttons | `ButtonGroup` |

## Styling the fields

Each styling hook is a `protected` method returning an empty array (or an
empty string). A project
sets its classes by inheriting:

```php
class Input extends \Blackcube\BridgeForm\Field\Input
{
    protected function prepareClasses(): array
    {
        return ['block', 'w-full', 'rounded-md'];
    }
}
```

In `Input`, `class()`, `inputClass()` and `addInputClass()` replace the
classes of the component and `addClass()` adds to them. In `Select`,
`Checkbox` and `Upload`, `inputClass()` and `addInputClass()` replace them,
and `class()` drops them without adding its own. `Textarea` always keeps the
ones of the component and adds the call's.

The fields that go beyond native HTML, an icon inside the field, a search
panel, a drop zone, are built the same way: inherit and render your own. That
is what [blackcube/bleet](https://github.com/blackcubeio/bleet) does.

## Tests

```bash
vendor/bin/codecept run
```

## License

BSD-3-Clause. See [LICENSE.md](LICENSE.md).

Copyright (c) 2027 Blackcube - Philippe Gaultier.

## Author

Philippe Gaultier <philippe@blackcube.io>
