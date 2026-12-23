# bridge-form — Fields

All fields extend `AbstractField` (`Yiisoft\Form\Field\Base\InputField`) unless said otherwise; `create(?FormModelInterface $model, ?string $property): static` binds the model property and calls `fieldParts()`. Every setter clones and returns `static`.

## 1. `Input` (`src/Field/Input.php`)

- Types: `type(string)`, `text()`, `password()`, `email()`, `number()`, `date()`, `telephone()` (`tel`), `hidden()` — hidden drops the template to `{input}` and the container (`:124-132`); `getType()` returns the type.
- State: `disabled()`, `readonly()`, `required()`; aria: `ariaLabelledBy(...)`, `ariaDescribedBy(...)`; `autocomplete(string)`, otherwise implicit by type: `email` → `email`, `password` → `current-password`, `tel` → `tel` (`:389-397`).
- Rules: `enrichFromValidationRules()` gives the input what the validation rules of its property say — `required`, `minlength`, `maxlength`, `pattern`, `min`, `max`, by type (§11) — in `beforeRender()` (`:231-237`). Off by default; an attribute set by the call wins (`:283-287`).
- A `DateTimeImmutable` value renders `Y-m-d` for `date`, `Y-m-d\TH:i` for `datetime-local` (`:328-334`).
- `aria-invalid="true"` when the input data carries errors (`:293-295`); validation class through `ValidationClassTrait`.
- Floating label: `floatingLabel(string|Label)` (`FloatingLabelTrait`) wraps label and control in one `div`.
- Hooks: `prepareClasses()`, `prepareFloatingInputClasses()`, `getFloatingOutlineColorClass()`, `getFloatingFocusWithinOutlineColorClass()`, `floatingLabelClasses()`, `prepareFloatingWrapperClasses()`.

## 2. `Textarea` (`src/Field/Textarea.php`)

`placeholder()`, `rows()`, `cols()`, `disabled()`, `readonly()`, `required()`, `ariaLabelledBy()`, `ariaDescribedBy()`; floating label as `Input`. `enrichFromValidationRules()` as `Input`: `required`, `minlength`, `maxlength` (`:181-187`). `aria-invalid="true"` when the input data carries errors (`:238-240`); `aria-describedby` points at the error, or at the hint, unless `ariaDescribedBy()` sets it (`:258-261`). Hooks: `prepareClasses()`, `prepareFloatingTextareaClasses()`, `getFloatingTextareaColorClasses()`, `getFloatingWrapperColorClasses()`.

## 3. `Select` (`src/Field/Select.php`)

`prompt(?string)`, `optionsData(array)` (value ⇒ label, nested arrays become `optgroup`), `disabled()`, `multiple()`, `ariaLabelledBy()`, `ariaDescribedBy()`. Hook: `prepareClasses()`.

## 4. `Checkbox` (`src/Field/Checkbox.php`)

`inputValue()`, `uncheckValue(string)` (hidden input before the box), `checked()`, `disabled()`, `required()`. Hooks: `getInputClasses()`, `decorateBox(string $box)` (wraps the rendered box, identity here), `getInputColorClasses()`, `getSvgDisabledStrokeClass()`.

## 5. `Toggle` (`src/Field/Toggle.php`)

A checkbox drawn as a switch: template `{input}\n{label}\n{hint}\n{error}`, no input container. `inputValue(string)` (default `1`), `checked()`, `disabled()`, `ariaLabel()` (used when the field has no label). The checked state compares the input value with the field value: array → in the list, bool → `1`/`0`, else string equality (`:172-183`). Markup: `div.wrapper > span.knob + input[type=checkbox]` (`:240-254`). Hooks: `getSwitchClasses()`, `getKnobClasses()`, `getInputClasses()`, `getSwitchBgColor()`, `getSwitchCheckedBgColor()`, `getSwitchRingColor()`, `getSwitchFocusRingColor()`, `getKnobRingColor()`.

## 6. `Radio` (`src/Field/Radio.php`) — a `Widget`, not a field

`name()`, `value()`, `checked()`, `disabled()`, `required()`, `label(string|Label)`, `description()`; `render()` builds input + label + description. Hooks: `prepareClasses()`, `wrapperClasses()`, `labelTextClasses()`, `requiredMarkClasses()`, `descriptionClasses()`, `getInputClasses()`, `getInputColorClasses()`.

## 7. Lists — `AbstractItemList` (`src/Field/AbstractItemList.php`)

`items(array $items)` (value ⇒ label), `disabled()`, `required()`. `generateInput()` loops: one item per entry, id `Html::generateId($baseId . '-')`, the field `name` passed to each, `fieldData` propagated (`:75-115`). The list label points at no input (`shouldSetInputId(false)`, `:70-73`). Abstract per list: `prepareItem(string $value, string $label, string $id, int $position): Widget`, `isSelected(string $value): bool`, `defaultBaseId(): string`; `itemsName(?string)` keeps the name. Hooks: `listClasses()`, `prepareClasses()`.

| List | Item | Name | Own |
|---|---|---|---|
| `RadioList` | `makeRadio(): Radio` | the field name | — |
| `CheckboxList` | `makeCheckbox(): Checkbox` | `name[]` (`itemsName()`, `:85`) | `values(array)` |
| `ToggleList` (extends `CheckboxList`) | `makeToggle(): Toggle` | `name[]` | — |

## 8. `Upload` (`src/Field/Upload.php`)

`accept(string[])` (a bare extension becomes `.ext`, `normalizeAccept()`, `:139-156`), `multiple()` (name gets `[]`, `:98-100`), `disabled()`, `required()`. Renders `Html::input('file', …)` (`:131`). Hook: `prepareClasses()`.

## 9. `Label` (`src/Field/Label.php`) — a `Widget`

`content()`, `getContent()`, `for()`, `required()`; `render()`. Hooks: `prepareClasses()`, `getRequiredClasses()`.

## 10. Buttons — `AbstractButton` (`src/Field/AbstractButton.php`, extends `PartsField`)

`Button`, `SubmitButton`, `ResetButton` set `getType()`. The button tag is assembled in `generateInput()` (`:243-277`) from `Html::button()` or the tag given to `button(?Button)`: `buttonAttributes()`, `addButtonAttributes()`, `buttonId()`, `buttonClass(...)` (replaces, sets `$classesReplaced`), `addButtonClass(...)`, `name()`, `value()`, `ariaDescribedBy()`, `ariaLabel()`, `autofocus()`, `tabIndex()`, `disabled()`, `form()`, `text()`, `icon(name, type)`, `badge(int)`, `outline()`, `ghost()`, `inverse()`; `fieldData()`. Content = `renderBeforeText()` + encoded text + `renderAfterText()` (`:300-324`). Hooks: `prepareClasses()`, `iconClasses()`, `badgeClasses()`, `getColorClasses()`, `getSizeClasses()`, `roundedClass()`, `renderBeforeText()`, `renderAfterText()`.

`ButtonGroup` (`src/Field/ButtonGroup.php`) — a `Widget`: `addButton(Widget|Tag)` takes a form button (a `Yiisoft\Widget\Widget`) or an anchor (a `Blackcube\Html\Tag\Base\Tag`), `buttons(array)`; `renderButton()` per position calls `class(...)` on each item when `itemClasses()` is not empty, then `render()`. Hooks: `itemClasses()`, `getRingColorClass()`, `getHoverColorClass()`, `getTextColorClass()`, `prepareClasses()`.

## 11. `ValidationRulesEnricher` (`src/ValidationRulesEnricher.php`)

Implements `Yiisoft\Form\ValidationRulesEnricherInterface`. `Input` and `Textarea` use it in `beforeRender()` when `enrichFromValidationRules()` is on and `validationRulesEnricher()` sets no other.

- The mapping rule → attribute is not here: `process()` (`:67-77`) calls `Yiisoft\FormModel\ValidationRulesEnricher`, given to the constructor (`:62-65`). That enricher recognises the yiisoft fields only, by their class.
- What is specific to the package: `makeEquivalentField()` (`:84-100`) builds the yiisoft field a field of the package stands for. `Textarea` → `Yiisoft\Form\Field\Textarea`; `Input` by type, `INPUT_EQUIVALENTS` (`:49-60`): `text` → `Text`, `email` → `Email`, `password` → `Password`, `tel` → `Telephone`, `url` → `Url`, `number` → `Number`, `range` → `Range`, `date` → `Date`, `datetime-local` → `DateTimeLocal`, `time` → `Time`. The equivalent is never rendered.
- A type that is not listed (`hidden`) and the other fields are not enriched: `process()` returns `null`.
- To extend: subclass and override `INPUT_EQUIVALENTS` or `makeEquivalentField()`; pass it with `validationRulesEnricher()` or through the theme of `yiisoft/form`.

## 12. Measured

`tests/Model/ChampsCest.php`, `ToggleCest.php` (31 tests): each field renders its native tag, name, value, label, hint and error; the toggle checked state follows the model value; `Input` and `Textarea` carry what the rules give only when asked, an attribute set by the call wins, an invalid `Textarea` says so and points at its error.
