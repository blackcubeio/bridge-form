<?php

declare(strict_types=1);

/**
 * @copyright 2010-2027 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\BridgeForm;

use Blackcube\BridgeForm\Field\Input;
use Blackcube\BridgeForm\Field\Textarea;
use Yiisoft\Form\Field\Base\BaseField;
use Yiisoft\Form\Field\Date;
use Yiisoft\Form\Field\DateTimeLocal;
use Yiisoft\Form\Field\Email;
use Yiisoft\Form\Field\Number;
use Yiisoft\Form\Field\Password;
use Yiisoft\Form\Field\Range;
use Yiisoft\Form\Field\Telephone;
use Yiisoft\Form\Field\Text;
use Yiisoft\Form\Field\Textarea as YiisoftTextarea;
use Yiisoft\Form\Field\Time;
use Yiisoft\Form\Field\Url;
use Yiisoft\Form\ValidationRulesEnricherInterface;
use Yiisoft\FormModel\ValidationRulesEnricher as FormModelValidationRulesEnricher;

/**
 * Enriches the fields of the package from the validation rules of their property.
 *
 * What a rule gives to a field - required, minlength, maxlength, pattern, min,
 * max - belongs to yiisoft/form-model and stays there: its enricher is called
 * as is. That enricher only knows the yiisoft fields, though. What lives here
 * is the one thing specific to the package: which yiisoft field a field of the
 * package stands for.
 *
 * @copyright 2010-2027 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class ValidationRulesEnricher implements ValidationRulesEnricherInterface
{
    /**
     * The yiisoft field an Input stands for, by type. A type that is not
     * listed - hidden for instance - is not enriched.
     */
    protected const INPUT_EQUIVALENTS = [
        'text' => Text::class,
        'email' => Email::class,
        'password' => Password::class,
        'tel' => Telephone::class,
        'url' => Url::class,
        'number' => Number::class,
        'range' => Range::class,
        'date' => Date::class,
        'datetime-local' => DateTimeLocal::class,
        'time' => Time::class,
    ];

    public function __construct(
        protected ValidationRulesEnricherInterface $enricher = new FormModelValidationRulesEnricher(),
    ) {
    }

    public function process(BaseField $field, mixed $rules): ?array
    {
        $enrichment = null;
        $equivalentField = $this->makeEquivalentField($field);

        if ($equivalentField !== null) {
            $enrichment = $this->enricher->process($equivalentField, $rules);
        }

        return $enrichment;
    }

    /**
     * The yiisoft field the enricher of yiisoft/form-model recognises in place
     * of a field of the package. It is never rendered: the enricher only looks
     * at its class.
     */
    protected function makeEquivalentField(BaseField $field): ?BaseField
    {
        $equivalentField = null;
        $equivalentClass = null;

        if ($field instanceof Input) {
            $equivalentClass = static::INPUT_EQUIVALENTS[$field->getType()] ?? null;
        } elseif ($field instanceof Textarea) {
            $equivalentClass = YiisoftTextarea::class;
        }

        if ($equivalentClass !== null) {
            $equivalentField = new $equivalentClass();
        }

        return $equivalentField;
    }
}
