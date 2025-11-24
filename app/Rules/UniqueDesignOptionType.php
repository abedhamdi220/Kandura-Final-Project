<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueDesignOptionType implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
                if (!$this->has('options')) {
                    return;
                }
                $selectedOptionIds = collect($this->input('options'))->pluck('id')->toArray();
                if (empty($selectedOptionIds)) {
                    return;
                }
                $options = DesignOption::whereIn('id', $selectedOptionIds)->get();
                $types = $options->pluck('type');
                if ($types->count() !== $types->unique()->count()) {
                    $validator->errors()->add(
                        'options',
                        'لا يمكنك اختيار أكثر من خيار واحد من نفس النوع (مثلاً نوعي قماش مختلفين).'
                    );
                }
            }

    }

