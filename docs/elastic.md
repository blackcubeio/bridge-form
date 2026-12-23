# Elastic

`Blackcube\BridgeForm\Field\Elastic` renders the field a `BridgeFormModel` property asks for in its JSON schema meta.
It is a plain class, not a widget: build it with `new`.

```php
use Blackcube\BridgeForm\Field\Elastic;

echo (new Elastic($form, 'subtitle'))->render();
```

```php
public function __construct(
    ?FormModelInterface $model = null,
    ?string $property = null,
    array $elasticOptions = [],
)
```

`render()` returns an empty string unless the model is a `Blackcube\BridgeFormModel\BridgeFormModel` and the property
is one of `$model->getProperties()`.

## Rendering every elastic property

The elastic properties of a `BridgeFormModel` are the ones discovered from the JSON schema of its target (see the
documentation of `blackcube/bridge-form-model`). `Bridge::isElastic()` tells them apart:

```php
use Blackcube\BridgeForm\Field\Elastic;

foreach ($form->getProperties() as $name => $bridge) {
    if ($bridge->isElastic($form::class) === true) {
        echo (new Elastic($form, $name))->render();
    }
}
```

## From the schema to the meta

`BridgeFormModel` builds the meta of each elastic property from its JSON schema entry. The label comes from `title`,
the hint from `description`, the placeholder from `placeholder`. The `field` key of the meta is decided as follows:

| Schema entry | `meta['field']` |
|---|---|
| `type: string`, `format: file` or `files` | `file`, `files` |
| `type: string`, `format: wysiwyg`, `textarea`, `email`, `date`, `checkbox`, `radio` | the format |
| `type: string`, `format: radiolist`, `radioList`, `dropdownlist`, `dropdownList` | the format |
| `type: string`, `format: date-time` | `datetime-local` |
| `type: number` or `integer` | `number` |
| `type: boolean` | `checkbox` |
| anything else | the `field` key of the schema entry, otherwise `text` |

The schema entry also gives `items` (each with `value` and `title`), `fileType` (a comma-separated list) for the file
fields, and `options` (an object) for the editor options.

## Dispatch

`meta['field']` decides the field:

| `meta['field']` | Rendered field |
|---|---|
| `textarea` | `makeTextarea()` |
| `wysiwyg` | a `Label`, then `makeWysiwyg()`, then the hint |
| `email`, `number`, `date`, `datetime-local` | `makeInput()` with that type |
| `dropdownList`, `dropdownlist` | `makeSelect()` with the `items` as options |
| `radioList`, `radiolist` | `makeRadioList()` with the `items` |
| `checkboxList`, `checkboxlist` | `makeCheckboxList()` with the `items` |
| `checkbox` | `makeCheckbox()` with `inputValue('1')` and `uncheckValue('0')` |
| `file` | `makeUpload()` |
| `files` | `makeUpload()` with `multiple()` |
| anything else (`radio` included) | `makeInput()` with the `text` type |

The options of the three list fields come from `extractItems(array $meta): array`, `protected`: each `items` entry
with a `value` and a `title` gives `value => title`. A package that translates the titles overrides it.

Every field is wrapped in a `div` (the block), which takes the classes of `blockClasses()`.

The `items` become value ⇒ label pairs: each entry with both a `value` and a `title` gives `value ⇒ title`.

## The wysiwyg field

The block is built by `Elastic` itself, from the input data of the property:

```
div (blockClasses)
├── label for=<id>          when the property has a label (makeLabel())
├── div (controlClasses)
│   └── makeWysiwyg($id, $name, $value, $meta)
└── p (hintClasses)         when the property has a hint
```

Here `makeWysiwyg()` returns a native `textarea` carrying the id, the name and the value. A package that renders a
rich text editor overrides it and reads its options from `$meta['options']` (see
[extension.md](extension.md#elastic)).

## File fields

For `file` and `files`, `meta['fileType']` is split on commas and passed to `accept()`.

`$elasticOptions` carries the endpoints of an upload field:

| Key | Method called on the upload field |
|---|---|
| `upload` | `endpoint()` |
| `preview` | `previewEndpoint()` |
| `delete` | `deleteEndpoint()` |

The native `Upload` has none of these methods: pass these keys only when `makeUpload()` returns a field that defines
them. With the native `Upload`, passing them ends in a call to an undefined method.

```php
echo (new Elastic($form, 'document', [
    'upload' => '/files/upload',
    'preview' => '/files/preview',
    'delete' => '/files/delete',
]))->render();
```

## Class hooks

| Hook | Styles |
|---|---|
| `blockClasses(): array` | the `div` around every field |
| `controlClasses(): array` | the `div` around the wysiwyg editor |
| `hintClasses(): array` | the hint under the wysiwyg editor |

All return `[]`. The fields themselves are styled through the factories, which return the styled fields of the
interface package (see [extension.md](extension.md#elastic)).
