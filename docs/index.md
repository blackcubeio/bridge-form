# Documentation — blackcube/bridge-form

Form fields for Yii 3, in native HTML, without any styling.

## What this package gives you

```
┌──────────────────────────────────────────────────────────┐
│  Interface package (yours, or blackcube/bleet)           │
│  inherits the fields and fills their class hooks         │
├──────────────────────────────────────────────────────────┤
│  blackcube/bridge-form                                   │
│  the fields: block, parts, attributes, native tags       │
├──────────────────────────────────────────────────────────┤
│  blackcube/bridge-form-model      blackcube/html         │
│  the model (BridgeFormModel)      the tags               │
├──────────────────────────────────────────────────────────┤
│  yiisoft/form, yiisoft/form-model, yiisoft/widget        │
│  field bases, input data, validation rules               │
└──────────────────────────────────────────────────────────┘
```

A field of this package assembles the block `yiisoft/form` describes: the label, the input, the hint and the error,
with the name, the id, the value and the messages read from a model property. It renders native HTML only: an
`input`, a `textarea`, a `select` with its `optgroup`, a checkbox, a radio button, a file field, a `button`. It sets
no CSS class. Each visual part has a `protected` hook that returns an empty list (or an empty string); an interface package inherits the
field and returns its own classes.

`Elastic` picks the field a `BridgeFormModel` property asks for in its JSON schema meta and renders it.

## Contents

| File | Topic |
|---|---|
| [installation.md](installation.md) | Composer install, requirements, the bootstrap settings (required mark, list ids) |
| [fields.md](fields.md) | Every field with examples: `Input`, `Textarea`, `Select`, `Checkbox`, `Toggle`, `Radio`, the lists, `Upload`, `Label`, the buttons; the validation rules |
| [elastic.md](elastic.md) | `Elastic`: a field derived from the JSON schema meta of a `BridgeFormModel` property |
| [extension.md](extension.md) | Styling the fields through their hooks, rendering beyond native HTML, extending `Elastic` and the rules enricher |

## When to use what

| You want to… | Use |
|---|---|
| A text, email, password, number, date, telephone or hidden input | `Input` |
| A multi-line text | `Textarea` |
| A dropdown list, with option groups | `Select` |
| A single checkbox, or a switch | `Checkbox`, `Toggle` |
| One value among several, or several values as an array | `RadioList`, `CheckboxList`, `ToggleList` |
| A file field | `Upload` |
| The field a schema-driven property asks for | `Elastic` |
| A label outside a field | `Label` |
| A button, a submit button, a reset button, joined buttons | `Button`, `SubmitButton`, `ResetButton`, `ButtonGroup` |
| The `required`, `minlength`, `maxlength`, `pattern`, `min`, `max` attributes from the validation rules | `enrichFromValidationRules()` on `Input` or `Textarea` |

## Conventions

- **Namespace.** Every field lives in `Blackcube\BridgeForm\Field`; `RequiredConfig` and `ValidationRulesEnricher` in
  `Blackcube\BridgeForm`.
- **Immutable setters.** Every setter clones the field and returns `static`. A subclass keeps its class through the
  calls, and `create()` builds `static::widget()`: `App\Form\Input::create()` returns an `App\Form\Input`.
- **A model or a name.** `create($model, 'property')` binds the field to a form model property; `widget()->name(...)`
  drives it by hand.
- **No class.** No field sets a CSS class, except `Radio` with a description (see [fields.md](fields.md#radio)).
- **The parts explain the field.** In a field built with `create()`, the hint and the error are `<p>` with the ids
  `<id>-description` and `<id>-error`; `aria-describedby` points at the error when there is one, at the hint otherwise.
- **Tags.** The fields render their tags with `Blackcube\Html\Html`. The containers, the label, the hint and the error
  are rendered by the `yiisoft/form` bases.
