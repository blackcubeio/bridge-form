# Fields

Every field below lives in `Blackcube\BridgeForm\Field`. The examples use this form model:

```php
use Yiisoft\FormModel\FormModel;
use Yiisoft\Validator\Rule\Email;
use Yiisoft\Validator\Rule\Length;
use Yiisoft\Validator\Rule\Required;
use Yiisoft\Validator\RulesProviderInterface;

final class ProfileForm extends FormModel implements RulesProviderInterface
{
    public function __construct(
        private string $name = '',
        private string $email = '',
        private string $presentation = '',
        private ?string $country = null,
        private bool $newsletter = false,
        private ?string $plan = null,
        private array $interests = [],
    ) {
    }

    public function getRules(): array
    {
        return [
            'name' => [
                new Required(),
                new Length(min: 2, max: 60),
            ],
            'email' => [
                new Required(),
                new Email(),
            ],
            'presentation' => [
                new Length(max: 500),
            ],
        ];
    }

    public function getPropertyLabels(): array
    {
        return [
            'name' => 'Full name',
            'email' => 'Email address',
            'presentation' => 'Presentation',
            'country' => 'Country',
            'newsletter' => 'Receive the newsletter',
            'plan' => 'Plan',
            'interests' => 'Interests',
        ];
    }

    public function getPropertyHints(): array
    {
        return [
            'name' => 'As it will appear on your profile',
        ];
    }

    public function getPropertyPlaceholders(): array
    {
        return [
            'email' => 'you@example.com',
        ];
    }
}

$form = new ProfileForm(name: 'Ada Lovelace');
```

## Common ground

### Binding a field

`create(?FormModelInterface $model = null, ?string $property = null): static` binds the field to a model property and
prepares its parts. The name, the id, the value, the label, the hint, the placeholder and the validation errors come
from the property, through `Yiisoft\FormModel\FormModelInputData`.

```php
use Blackcube\BridgeForm\Field\Input;

echo Input::create($form, 'name')->render();
```

```html
<div>
<label for="profileform-name">Full name</label>
<div><input type="text" name="ProfileForm[name]" value="Ada Lovelace" id="profileform-name" aria-describedby="profileform-name-description"></div>
<p id="profileform-name-description">As it will appear on your profile</p>
</div>
```

Without a model, the field is driven by hand with `widget()` and the `name()` and `value()` setters of `yiisoft/form`:

```php
echo Input::widget()->name('nickname')->value('ada')->render();
```

`Textarea` is the exception: it reads its name and its value from the input data only. Bind it with `create()` (or
`inputData()`); `name()` and `value()` have no effect on it.

### The block

A field renders the whole block. The default template is `{label}\n{input}\n{hint}\n{error}`, the outer container is a
`div` and the input sits in a `div` container. `Checkbox` and `Toggle` put the input first; `Toggle` and the buttons
render without input container; a hidden `Input` renders the input alone.

The parts come from `yiisoft/form` and keep its setters: `label()`, `hideLabel()`, `hint()`, `error()`, `template()`,
`containerClass()`, `inputContainerClass()`, `labelClass()`, `hintClass()`, `errorClass()`, `beforeInput()`,
`afterInput()` and the others of `PartsField` and `BaseField`.

`create()` calls `fieldParts()`, which renders the hint and the error as `<p>` with the ids `<id>-description` and
`<id>-error`, and appends the required mark to the label. A field built with `widget()` and given input data by hand
can call `fieldParts()` itself.

### aria-describedby and aria-invalid

`Input`, `Textarea`, `Select`, `Checkbox`, `Toggle` and `Upload` set `aria-describedby` on their control: the id of
the error when the property carries a validation error, the id of the hint otherwise, nothing when there is neither.
`Input`, `Textarea` and `Select` take an explicit value with `ariaDescribedBy(...$ids)`, which wins.

`Input` and `Textarea` also render `aria-invalid="true"` when the property carries a validation error.

```php
use Yiisoft\Validator\Validator;

$invalid = new ProfileForm(name: 'A');
(new Validator())->validate($invalid);

echo Input::create($invalid, 'name')->render();
```

```html
<div>
<label for="profileform-name">Full name</label>
<div><input type="text" name="ProfileForm[name]" value="A" id="profileform-name" aria-describedby="profileform-name-error" aria-invalid="true"></div>
<p id="profileform-name-description">As it will appear on your profile</p>
<p id="profileform-name-error">Name must contain at least 2 characters.</p>
</div>
```

### Attributes

Two families of setters reach the control:

- the input setters of `yiisoft/form`: `inputAttributes()`, `addInputAttributes()`, `inputClass()`, `addInputClass()`,
  `inputId()`;
- the tag setters of the package (`AttributesTrait`): `attribute()`, `attributes()`, `addAttributes()`,
  `unionAttributes()`, `id()`, `class()`, `addClass()`, `addStyle()`, `removeStyle()`.

Which family a field reads depends on how it renders its control:

| Field | Input setters | Tag setters |
|---|---|---|
| `Input` | yes | yes, they win over the input setters |
| `Select`, `Checkbox`, `Upload` | yes | no (`class()` only drops the component classes) |
| `Textarea` | no (`inputId()` moves the label `for`, not the textarea id) | yes |
| `Toggle` | `inputId()` only | yes |

`fieldData(['key' => 'value'])` renders `data-key="value"` on the control of `Input`, `Textarea`, `Select`,
`Checkbox`, `Toggle`, `Upload`, `Radio`, the buttons, and on every item of a list.

The fields that have a wrapper element (`Input` and `Textarea` with a floating label, `Toggle`, the lists) take the
same setters prefixed with `wrapper` (`WrapperAttributesTrait`): `wrapperAttribute()`, `wrapperAttributes()`,
`wrapperAddAttributes()`, `wrapperUnionAttributes()`, `wrapperId()`, `wrapperClass()`, `wrapperAddClass()`,
`wrapperAddStyle()`, `wrapperRemoveStyle()`.

### The required mark

Once a project has set a `RequiredConfig` (see [installation.md](installation.md#the-required-mark)), `create()`
appends the mark to the label of every field whose property carries a `Required` rule:

```php
AbstractField::setRequiredConfig(new RequiredConfig(' *'));

echo Input::create($form, 'name')->render();
// <label for="profileform-name">Full name *</label>
```

The mark goes into the label content at `create()` time: a label set afterwards with `label()` replaces it. The
standalone `Label` carries the same mark (see [Label](#label)). `Radio` without description has its own mark (see
[Radio](#radio)).

## Input

The `input` element.

### Type

| Setter | `type` |
|---|---|
| `text()` (default) | `text` |
| `password()` | `password` |
| `email()` | `email` |
| `number()` | `number` |
| `date()` | `date` |
| `telephone()` | `tel` |
| `hidden()` | `hidden` |
| `type(string $type)` | any type |

`getType(): string` returns the current type.

```php
echo Input::create($form, 'email')->email()->render();

$field = Input::widget()->name('phone')->telephone();
$field->getType(); // 'tel'
```

`hidden()` drops the template to `{input}` and renders no container: the output is the `input` alone, without
placeholder and without the classes of the hook.

### State and accessibility

- `disabled(bool $disabled = true)`, `readonly(bool $readonly = true)`, `required(bool $required = true)`
- `ariaLabelledBy(?string ...$ids)`, `ariaDescribedBy(?string ...$ids)`: the ids are joined with a space, `null` are
  skipped
- `autocomplete(string $value)`; without it, the type decides: `email` → `email`, `password` → `current-password`,
  `tel` → `tel`, nothing for the other types
- `placeholder(?string $placeholder)`, `usePlaceholder(bool $use)`: the placeholder of the property is used unless the
  call sets one or turns it off

```php
echo Input::widget()
    ->name('password')
    ->password()
    ->autocomplete('new-password')
    ->required()
    ->render();
```

### Dates

A `DateTimeImmutable` value renders `Y-m-d` for the `date` type and `Y-m-d\TH:i` for `datetime-local`:

```php
echo Input::widget()->name('birthday')->date()->value(new DateTimeImmutable('1815-12-10'))->render();
// <input type="date" name="birthday" value="1815-12-10">
```

### Validation classes

`inputValidClass(?string $class)` and `inputInvalidClass(?string $class)` (from `yiisoft/form`) add a class to the
input once the model is validated, according to the result. `Checkbox` has them too.

### Floating label

`floatingLabel(string|Label $label)` renders the label and the control together in one wrapper `div`, and drops
`{label}` from the template: the template becomes `{input}\n{hint}\n{error}`.

```php
echo Input::create($form, 'name')->floatingLabel('Name')->render();
```

```html
<div>
<div><div><label for="profileform-name">Name</label><input type="text" name="ProfileForm[name]" value="Ada Lovelace" id="profileform-name" aria-describedby="profileform-name-description"></div></div>
<p id="profileform-name-description">As it will appear on your profile</p>
</div>
```

The wrapper takes the `wrapper*` setters. A string becomes a `Label`; the label points at the id of the control.

## Validation rules

`Input` and `Textarea` can take what the validation rules of their property say. It is off by default, as in
`yiisoft/form`; `enrichFromValidationRules()` turns it on:

```php
echo Input::create($form, 'name')->enrichFromValidationRules()->render();
// <input type="text" name="ProfileForm[name]" value="Ada Lovelace" required minlength="2" maxlength="60" …>
```

The attributes are added at render time. An attribute set by the call wins over the one the rules give:

```php
echo Input::create($form, 'name')
    ->enrichFromValidationRules()
    ->attribute('maxlength', 20)
    ->render();
// maxlength="20"
```

The mapping from a rule to an attribute belongs to `Yiisoft\FormModel\ValidationRulesEnricher`, called as is. That
enricher recognises the yiisoft fields by their class; `Blackcube\BridgeForm\ValidationRulesEnricher` tells it which
yiisoft field a field of the package stands for:

| Field | Stands for | Attributes given (yiisoft/form-model) |
|---|---|---|
| `Input` `text` | `Text` | `required`, `minlength`, `maxlength`, `pattern` |
| `Input` `email` | `Email` | `required`, `minlength`, `maxlength`, `pattern` |
| `Input` `password` | `Password` | `required`, `minlength`, `maxlength`, `pattern` |
| `Input` `tel` | `Telephone` | `required`, `minlength`, `maxlength`, `pattern` |
| `Input` `url` | `Url` | `required`, `minlength`, `maxlength`, `pattern` |
| `Input` `number` | `Number` | `required`, `min`, `max` |
| `Input` `range` | `Range` | `required`, `min`, `max` |
| `Input` `date`, `datetime-local`, `time` | `Date`, `DateTimeLocal`, `Time` | `required` |
| `Textarea` | `Textarea` | `required`, `minlength`, `maxlength` |

`required` comes from `Required`, `minlength` and `maxlength` from `Length`, `pattern` from `Regex` (and `Url` for the
`url` type), `min` and `max` from the number rules. A rule with a `when` condition gives nothing. An `Input` of any
other type, `hidden` included, is not enriched.

`validationRulesEnricher(?ValidationRulesEnricherInterface $enricher)` sets another enricher for one field; see
[extension.md](extension.md#the-rules-enricher). A `yiisoft/form` theme can set `enrichFromValidationRules` and
`validationRulesEnricher` for every field.

## Textarea

The `textarea` element. Bind it with `create()`: it reads its name and value from the input data.

- `placeholder(string $placeholder)`, otherwise the placeholder of the property
- `rows(int $rows)` (default `4`), `cols(int $cols)`
- `disabled()`, `readonly()`, `required()`
- `ariaLabelledBy(?string ...$ids)`, `ariaDescribedBy(?string ...$ids)`
- `floatingLabel(string|Label $label)`, as `Input`
- `enrichFromValidationRules()`: `required`, `minlength`, `maxlength` (see [Validation rules](#validation-rules))

```php
use Blackcube\BridgeForm\Field\Textarea;

echo Textarea::create($form, 'presentation')
    ->rows(6)
    ->enrichFromValidationRules()
    ->render();
```

```html
<div>
<label for="profileform-presentation">Presentation</label>
<div><textarea rows="6" maxlength="500" name="ProfileForm[presentation]" id="profileform-presentation"></textarea></div>
</div>
```

When the property carries a validation error, the textarea renders `aria-invalid="true"` and `aria-describedby` on
the error; otherwise `aria-describedby` points at the hint, if any. `ariaDescribedBy()` wins over both.

## Select

The `select` element, its options and its groups.

- `optionsData(array $data)`: value ⇒ label; a nested array becomes an `optgroup` labelled by its key
- `prompt(?string $text)`: an empty option at the top of the list
- `multiple(bool $multiple = true)`: adds `multiple` and appends `[]` to the name
- `disabled()`, `ariaLabelledBy(?string ...$ids)`, `ariaDescribedBy(?string ...$ids)`

The selected option comes from the value of the property. The labels are encoded.

```php
use Blackcube\BridgeForm\Field\Select;

echo Select::create(new ProfileForm(country: 'fr'), 'country')
    ->prompt('-- Choose --')
    ->optionsData([
        'Europe' => [
            'fr' => 'France',
            'be' => 'Belgium',
        ],
        'ca' => 'Canada',
    ])
    ->render();
```

## Checkbox

A single checkbox: the box, then the label, the hint and the error.

- `inputValue(bool|float|int|string|null $value)`: the `value` attribute (default `1`; a boolean becomes `1` or `0`)
- `uncheckValue(string $value)`: renders a hidden input with this value before the box, so that an unchecked box still
  sends a value
- `checked(bool $checked = true)`: forces the state; otherwise the box is checked when `inputValue` equals the value
  of the property (a boolean property compares as `1` or `0`)
- `disabled()`, `required()`

```php
use Blackcube\BridgeForm\Field\Checkbox;

echo Checkbox::create(new ProfileForm(newsletter: true), 'newsletter')
    ->inputValue('1')
    ->uncheckValue('0')
    ->render();
```

```html
<div>
<div><input type="hidden" name="ProfileForm[newsletter]" value="0"><input type="checkbox" name="ProfileForm[newsletter]" value="1" id="profileform-newsletter" checked></div>
<label for="profileform-newsletter">Receive the newsletter</label>
</div>
```

## Toggle

A checkbox meant to be drawn as a switch. The template is `{input}\n{label}\n{hint}\n{error}`, without input
container. The control is a wrapper `div` holding a `span` (the knob) and the `input type="checkbox"`.

- `inputValue(string $value)`: the `value` attribute (default `1`)
- `checked(bool $checked = true)`: forces the state
- `disabled()`
- `ariaLabel(?string $value)`: rendered as `aria-label` when the input data carries no label, that is for a toggle
  built without a model (a label set with `label()` does not count)

Without `checked()`, the state comes from the value of the property: an array property checks the toggle whose value
it holds, a boolean property compares as `1` or `0`, any other value compares as a string.

```php
use Blackcube\BridgeForm\Field\Toggle;

echo Toggle::create(new ProfileForm(newsletter: true), 'newsletter')->render();

echo Toggle::widget()->name('dark')->ariaLabel('Dark mode')->render();
```

The tag setters (`class()`, `attribute()`, `id()`) target the `input`; the `wrapper*` setters target the wrapper `div`.

## Radio

A single radio button. `Radio` is a `Yiisoft\Widget\Widget`, not a field: no `create()`, no block, no hint, no error.
It is the item of `RadioList`, and can be used alone.

- `name(string $name)`, `value(string $value)`
- `checked(bool $checked = true)`, `disabled()`, `required()`
- `label(string|Label $label)`
- `description(string $description)`: switches to the description layout
- the tag setters (`id()`, `class()`, `attribute()`…) and `fieldData()`, on the `input`

Without description, the radio renders as a `label` wrapping the input and a `span` with the label text. With
`required()`, a `span` containing ` *` follows the text; this mark does not depend on `RequiredConfig`.

```php
use Blackcube\BridgeForm\Field\Radio;

echo Radio::widget()->name('plan')->value('small')->label('Small')->render();
// <label class><input type="radio" class name="plan" value="small"><span class>Small</span></label>
```

With a description, the radio renders the input, a `Label` pointing at it and a `<p>` with the description. This is
the one layout of the package that writes classes: `relative flex items-start` on the outer `div`, `flex h-6
items-center` on the `div` around the input, `ml-3 text-sm/6` on the `div` around the label and the description. When
the radio has an id, the description takes the id `<id>-description` and the input points at it with
`aria-describedby`. With `required()`, the label carries the `RequiredConfig` mark.

```php
echo Radio::widget()
    ->name('plan')
    ->value('medium')
    ->id('plan-medium')
    ->label('Medium')
    ->description('8 GB RAM')
    ->render();
```

## Lists

`RadioList`, `CheckboxList` and `ToggleList` render one item per entry of `items()`, inside a wrapper `div`. They share:

- `items(array $items)`: value ⇒ label
- `disabled()`: passed to every item
- `required()`: used by `RadioList` only (see below)
- `fieldData()`: passed to every item
- the `wrapper*` setters, on the wrapper `div`

Each item takes an id generated from the id of the list (`Html::generateId()`), so that its label points at its own
input and two lists of the same property on one page share no id. The label of the list points at no input.

| List | Item | Name of each item | Selected when |
|---|---|---|---|
| `RadioList` | `Radio` | the name of the field | its value equals the value of the property, as a string |
| `CheckboxList` | `Checkbox` | the name of the field with `[]` | its value is in `values()`, or in the array value of the property |
| `ToggleList` | `Toggle` | the name of the field with `[]` | as `CheckboxList` |

The selection is read from the input data: a value set with `value()` is not read. `CheckboxList` and `ToggleList`
add `values(array $values)`: the selected values, used instead of the value of the property when not empty. The
comparison is strict: the values must be strings.

`RadioList::required()` sets `required` on the first radio, which also gives it the ` *` mark of `Radio`.

```php
use Blackcube\BridgeForm\Field\CheckboxList;
use Blackcube\BridgeForm\Field\RadioList;
use Blackcube\BridgeForm\Field\ToggleList;

echo RadioList::create(new ProfileForm(plan: 'medium'), 'plan')
    ->items([
        'small' => 'Small',
        'medium' => 'Medium',
    ])
    ->render();

echo CheckboxList::create(new ProfileForm(interests: ['php']), 'interests')
    ->items([
        'php' => 'PHP',
        'js' => 'JavaScript',
    ])
    ->render();

echo ToggleList::create($form, 'interests')
    ->items([
        'php' => 'PHP',
        'js' => 'JavaScript',
    ])
    ->render();

echo CheckboxList::widget()
    ->name('features')
    ->items([
        'wifi' => 'WiFi',
        'pool' => 'Pool',
    ])
    ->values(['wifi'])
    ->render();
```

## Upload

The `input type="file"`.

- `accept(array $accept)`: extensions or MIME types; a bare extension gets a leading dot (`'pdf'` → `.pdf`)
- `multiple(bool $multiple = true)`: adds `multiple` and appends `[]` to the name
- `disabled()`, `required()`

```php
use Blackcube\BridgeForm\Field\Upload;

echo Upload::widget()
    ->name('attachment')
    ->accept([
        'pdf',
        'zip',
        'image/*',
    ])
    ->multiple()
    ->render();
// <input type="file" name="attachment[]" accept=".pdf,.zip,image/*" multiple>
```

## Label

A `label` element outside a field. `Label` is a `Yiisoft\Widget\Widget`, built with `new` or `widget()`.

- `__construct(string $content = '', ?FormModelInterface $model = null, ?string $property = null)`
- `content(string $content)`, `getContent(): string`
- `for(string $for)`
- `required(bool $required = true)`
- the tag setters (`id()`, `class()`, `attribute()`…)

With a model and a property, the content defaults to the label of the property, `for` to its id, and the label is
required when the property carries a `Required` rule. A required label carries the `RequiredConfig` mark, appended
after the escaped content.

```php
use Blackcube\BridgeForm\Field\Label;

echo (new Label('Name'))->for('input-name')->render();
// <label for="input-name">Name</label>

echo (new Label('', $form, 'name'))->render();
// <label for="profileform-name">Full name *</label>, once RequiredConfig(' *') is set
```

## Buttons

`Button`, `SubmitButton` and `ResetButton` render a `button` of type `button`, `submit` and `reset`. They extend
`AbstractButton` (a `yiisoft/form` `PartsField`): the template is `{input}`, without container.

- `text(string $text)`: the content, encoded
- `name(?string $name)`, `value(mixed $value)`
- `disabled()`, `autofocus()`, `tabIndex(?int $value)`, `form(?string $id)`
- `ariaLabel(?string $value)`, `ariaDescribedBy(?string ...$ids)`
- `buttonAttributes(array $attributes)`, `addButtonAttributes(array $attributes)`, `buttonId(?string $id)`
- `buttonClass(?string ...$class)`: replaces the component classes; `addButtonClass(?string ...$class)`: adds to them
- the tag setters (`class()` replaces, `addClass()` adds) and `fieldData()`
- `button(?Blackcube\Html\Tag\Button $button)`: the tag to start from, instead of `Html::button()`

```php
use Blackcube\BridgeForm\Field\Button;
use Blackcube\BridgeForm\Field\SubmitButton;

echo SubmitButton::widget()->text('Save')->render();
// <button type="submit">Save</button>

echo Button::widget()->text('Preview')->name('action')->value('preview')->render();
// <button type="button" name="action" value="preview">Preview</button>
```

`icon(string $name, string $type = 'outline')`, `badge(int $count)`, `outline()`, `ghost()` and `inverse()` store a
state that the native rendering does not use; `hasIcon()` and `hasBadge()` read it. They are there for an interface
package that draws icons, badges and variants (see [extension.md](extension.md#buttons)).

## ButtonGroup

Buttons joined in a single block. `ButtonGroup` is a `Yiisoft\Widget\Widget`.

- `addButton(Widget|Tag $button)`: a button of the package, or a tag of `blackcube/html` (an anchor for instance)
- `buttons(array $buttons)`: replaces the list

The group renders its buttons inside a `span`. Nothing is rendered when the group is empty.

```php
use Blackcube\BridgeForm\Field\ButtonGroup;
use Blackcube\Html\Html;

echo ButtonGroup::widget()
    ->addButton(Button::widget()->text('Edit'))
    ->addButton(Html::a('View', '/profile/1'))
    ->addButton(SubmitButton::widget()->text('Save'))
    ->render();
```
