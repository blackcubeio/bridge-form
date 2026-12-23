# Extension

The fields render native HTML and set no class. An interface package gives them their look by inheriting them: each
visual part has a `protected` hook that returns an empty list (or an empty string), and the subclass returns its own
classes.

## Styling a field

```php
namespace App\Form;

use Blackcube\BridgeForm\Field\Input as BaseInput;

class Input extends BaseInput
{
    protected function prepareClasses(): array
    {
        return [
            'block',
            'w-full',
            'rounded-md',
        ];
    }
}
```

```php
use App\Form\Input;

echo Input::create($form, 'email')->email()->render();
// <input type="email" … class="block w-full rounded-md">
```

`create()` and `widget()` build `static`, and every setter returns `static`: the subclass stays the subclass through
the whole chain.

## Hooks by field

The hooks below are the ones the native rendering calls.

| Field | Hook | Styles |
|---|---|---|
| `Input` | `prepareClasses(): array` | the input |
| `Input` | `prepareFloatingInputClasses(): array` | the input, with a floating label |
| `Input`, `Textarea` | `floatingLabelClasses(): array` | the floating label |
| `Input`, `Textarea` | `prepareFloatingWrapperClasses(): array` | the wrapper of the floating label and the control |
| `Textarea` | `prepareClasses(): array` | the textarea |
| `Textarea` | `prepareFloatingTextareaClasses(): array` | the textarea, with a floating label |
| `Select` | `prepareClasses(): array` | the select |
| `Checkbox` | `getInputClasses(): array` | the box |
| `Checkbox` | `decorateBox(string $box): string` | the rendered box, returned as is here |
| `Toggle` | `getSwitchClasses(): array` | the wrapper `div` (the switch) |
| `Toggle` | `getKnobClasses(): array` | the `span` (the knob) |
| `Toggle` | `getInputClasses(): array` | the checkbox |
| `Radio` | `wrapperClasses(): array` | the `label` around the input, without description |
| `Radio` | `getInputClasses(): array` | the radio input |
| `Radio` | `labelTextClasses(): string` | the label text, without description |
| `Radio` | `requiredMarkClasses(): string` | the ` *` mark, without description |
| `Radio` | `descriptionClasses(): string` | the description paragraph |
| `RadioList`, `CheckboxList`, `ToggleList` | `listClasses(): array` | the wrapper `div` of the items |
| `Upload` | `prepareClasses(): array` | the file input |
| `Label` | `prepareClasses(): array` | the label |
| `Button`, `SubmitButton`, `ResetButton` | `prepareClasses(): array` | the button |
| `Button`, `SubmitButton`, `ResetButton` | `renderBeforeText(): string` | HTML put before the text |
| `Button`, `SubmitButton`, `ResetButton` | `renderAfterText(): string` | HTML put after the text |
| `ButtonGroup` | `prepareClasses(): array` | the `span` of the group |
| `ButtonGroup` | `itemClasses(Widget\|Tag $button, int $position, int $last): array` | each button, by position; set with `class()` when not empty |
| `Elastic` | `blockClasses()`, `controlClasses()`, `hintClasses()` | see [elastic.md](elastic.md#class-hooks) |

Some `protected` methods return an empty value and are not called by the native rendering. They name the parts an
interface package draws in its own rendering, and a subclass that overrides `generateInput()` or
`renderBeforeText()` may call them:

| Field | Methods |
|---|---|
| `Input` | `getFloatingOutlineColorClass()`, `getFloatingFocusWithinOutlineColorClass()` |
| `Textarea` | `getFloatingTextareaColorClasses()`, `getFloatingWrapperColorClasses()` |
| `Checkbox` | `getInputColorClasses()`, `getSvgDisabledStrokeClass()` |
| `Toggle` | `prepareClasses()`, `getSwitchBgColor()`, `getSwitchCheckedBgColor()`, `getSwitchRingColor()`, `getSwitchFocusRingColor()`, `getKnobRingColor()` |
| `Radio` | `prepareClasses()`, `getInputColorClasses()` |
| `RadioList`, `CheckboxList`, `ToggleList` | `prepareClasses()` |
| `Label` | `getRequiredClasses()` |
| `Button`, `SubmitButton`, `ResetButton` | `iconClasses()`, `badgeClasses()`, `getColorClasses()`, `getSizeClasses()`, `roundedClass()` |
| `ButtonGroup` | `getRingColorClass()`, `getHoverColorClass()`, `getTextColorClass(string $color)` |

## Who has the last word

The call can replace the classes of the component or add to them:

| Field | Replace the component classes | Add to them |
|---|---|---|
| `Input` | `class()`, `inputClass()`, `addInputClass()` | `addClass()` |
| `Select`, `Checkbox`, `Upload` | `inputClass()`, `addInputClass()`; `class()` drops them without adding its own | — |
| `Textarea`, `Toggle`, `Radio`, `Label` | — | `class()`, `addClass()` |
| `Button`, `SubmitButton`, `ResetButton` | `class()`, `buttonClass()` | `addClass()`, `addButtonClass()` |

A `yiisoft/form` theme that sets `inputClass` acts as `inputClass()` on `Input`, `Select`, `Checkbox` and `Upload`.

```php
echo Input::create($form, 'name')->addClass('mt-2')->render();
// class="mt-2 block w-full rounded-md"

echo Input::create($form, 'name')->inputClass('sr-only')->render();
// class="sr-only"
```

## Beyond native HTML

A field that renders more than its native control (an icon inside the input, a drop zone, a search panel) overrides
`generateInput()`, the method that renders the `{input}` part. The label, the hint, the error and the containers stay
the ones of `yiisoft/form`.

```php
namespace App\Form;

use Blackcube\BridgeForm\Field\Input as BaseInput;
use Blackcube\Html\Html;

class SearchInput extends BaseInput
{
    protected function generateInput(): string
    {
        $icon = Html::span('', [
            'class' => 'icon-search',
            'aria-hidden' => 'true',
        ])->render();

        return Html::div($icon . parent::generateInput(), [
            'class' => 'relative',
        ])->encode(false)->render();
    }
}
```

Smaller openings exist on some fields:

- `Checkbox::decorateBox(string $box): string` receives the rendered box and returns what is shown: wrap it with the
  markup that draws the box.
- `renderBeforeText()` and `renderAfterText()` on the buttons put HTML around the text.
- The lists build their items with `makeRadio(): Radio` (`RadioList`), `makeCheckbox(): Checkbox` (`CheckboxList`)
  and `makeToggle(): Toggle` (`ToggleList`): return the styled item.

```php
namespace App\Form;

use Blackcube\BridgeForm\Field\Checkbox as BaseCheckbox;
use Blackcube\BridgeForm\Field\CheckboxList as BaseCheckboxList;
use Blackcube\Html\Html;

class Checkbox extends BaseCheckbox
{
    protected function decorateBox(string $box): string
    {
        return Html::div($box, [
            'class' => 'grid size-4',
        ])->encode(false)->render();
    }
}

class CheckboxList extends BaseCheckboxList
{
    protected function makeCheckbox(): BaseCheckbox
    {
        return Checkbox::widget();
    }
}
```

### Buttons

`icon()`, `badge()`, `outline()`, `ghost()` and `inverse()` store their state in `protected` properties
(`$iconName`, `$iconType`, `$badge`, `$outline`, `$ghost`, `$inverse`) that the native rendering ignores. A subclass
reads them:

```php
namespace App\Form;

use Blackcube\BridgeForm\Field\SubmitButton as BaseSubmitButton;
use Blackcube\Html\Html;

class SubmitButton extends BaseSubmitButton
{
    protected function renderBeforeText(): string
    {
        $html = '';

        if ($this->hasIcon() === true) {
            $html = Html::span('', [
                'class' => 'icon-' . $this->iconName,
                'aria-hidden' => 'true',
            ])->render();
        }

        return $html;
    }

    protected function renderAfterText(): string
    {
        $html = '';

        if ($this->hasBadge() === true) {
            $html = Html::span((string) $this->badge)->render();
        }

        return $html;
    }
}
```

## Elastic

`Elastic` builds each field through a `protected` factory. Override them to return the styled fields, `makeWysiwyg()`
to render an editor, and the class hooks for the block.

| Factory | Returns |
|---|---|
| `makeInput(FormModelInterface $model, string $property)` | `Input` |
| `makeTextarea(FormModelInterface $model, string $property)` | `Textarea` |
| `makeSelect(FormModelInterface $model, string $property)` | `Select` |
| `makeRadioList(FormModelInterface $model, string $property)` | `RadioList` |
| `makeCheckboxList(FormModelInterface $model, string $property)` | `CheckboxList` |
| `makeCheckbox(FormModelInterface $model, string $property)` | `Checkbox` |
| `makeUpload(FormModelInterface $model, string $property)` | `Upload` |
| `makeLabel(string $content)` | `Label` |
| `makeWysiwyg(string $id, string $name, string $value, array $meta)` | `string` |

The return types are the classes of this package: the styled field extends the matching one.

`extractItems(array $meta): array` gives the options of the list fields, `value => title`; override it to translate
the titles.

```php
namespace App\Form;

use Blackcube\BridgeForm\Field\Elastic as BaseElastic;
use Blackcube\BridgeForm\Field\Input as BaseInput;
use Blackcube\BridgeForm\Field\Upload as BaseUpload;
use Blackcube\Html\Html;
use Yiisoft\FormModel\FormModelInterface;

class Upload extends BaseUpload
{
    public function endpoint(string $url): static
    {
        return $this->fieldData(['upload' => $url]);
    }

    public function previewEndpoint(string $url): static
    {
        return $this->fieldData(['preview' => $url]);
    }

    public function deleteEndpoint(string $url): static
    {
        return $this->fieldData(['delete' => $url]);
    }
}

class Elastic extends BaseElastic
{
    protected function makeInput(FormModelInterface $model, string $property): BaseInput
    {
        return Input::create($model, $property);
    }

    protected function makeUpload(FormModelInterface $model, string $property): BaseUpload
    {
        return Upload::create($model, $property);
    }

    protected function makeWysiwyg(string $id, string $name, string $value, array $meta): string
    {
        $html = Html::openTag('div', [
            'data-editor' => json_encode($meta['options'] ?? []),
        ]);
        $html .= Html::hiddenInput($name, $value, [
            'id' => $id,
        ])->render();
        $html .= Html::div('')->render();
        $html .= Html::closeTag('div');

        return $html;
    }

    protected function blockClasses(): array
    {
        return [
            'mb-4',
        ];
    }
}
```

With this `Upload`, the `upload`, `preview` and `delete` keys of `$elasticOptions` reach the field (see
[elastic.md](elastic.md#file-fields)).

## The rules enricher

`Blackcube\BridgeForm\ValidationRulesEnricher` implements `Yiisoft\Form\ValidationRulesEnricherInterface`. It does not
map rules itself: it builds the yiisoft field a field of the package stands for and hands it to the enricher given to
its constructor (`Yiisoft\FormModel\ValidationRulesEnricher` by default).

Two points extend it:

- `INPUT_EQUIVALENTS` (a `protected` constant): the yiisoft field an `Input` stands for, by type;
- `makeEquivalentField(BaseField $field): ?BaseField`: the equivalent of any field; `null` means no enrichment.

```php
namespace App\Form;

use Blackcube\BridgeForm\ValidationRulesEnricher as BaseValidationRulesEnricher;
use Yiisoft\Form\Field\Text;

final class ValidationRulesEnricher extends BaseValidationRulesEnricher
{
    protected const INPUT_EQUIVALENTS = [
        ...parent::INPUT_EQUIVALENTS,
        'search' => Text::class,
    ];
}
```

Pass it to one field with `validationRulesEnricher()`, or to every field through the `validationRulesEnricher` key of
a `yiisoft/form` theme:

```php
echo Input::create($form, 'query')
    ->type('search')
    ->enrichFromValidationRules()
    ->validationRulesEnricher(new ValidationRulesEnricher())
    ->render();
```

## The required mark

`AbstractField::setRequiredConfig(new RequiredConfig(' *'))` is set once at bootstrap; every field built with
`create()` and the standalone `Label` carry it. The label of a field is rendered by `yiisoft/form` from its content
alone (`renderLabel()` is `final` in `InputField`), so the mark is appended to the label content.

## What does not extend

- The `yiisoft/form` bases keep what they lock: their `final` methods (`render()` in `BaseField`; `renderLabel()`,
  `renderHint()`, `renderError()` in `InputField`; the setters of the parts) and their `private` part attributes,
  reached through `labelConfig()`, `hintConfig()` and `errorConfig()`.
- The attributes stored by `AttributesTrait` and `WrapperAttributesTrait` are `private`: read them with
  `getTagAttributes()` and `getWrapperAttributes()`, merge them with defaults with `prepareTagAttributes()` and
  `prepareWrapperAttributes()`.
- `Radio`, `Label` and `ButtonGroup` are `Yiisoft\Widget\Widget`, not fields: no `create()`, no parts. The rendering
  steps of `Radio` are `private`; a subclass styles it through its hooks or overrides `render()`.
- The rendering of `Textarea` (`renderTextarea()`) and the `render*()` steps of `Elastic` are `private`: style them
  through their hooks and factories.
- `Traits\RenderViewTrait::renderView()` looks for its views in `src/Views/` of this package, which ships none. A
  package that renders views carries its own copy of the trait.
