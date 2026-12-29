<?php

namespace App\Validators;

use Prettus\Validator\LaravelValidator;

abstract class BaseValidator extends LaravelValidator
{
    public function getRules($action = null): array
    {
        $rules = $this->rules;
        $additionalRules = $this->additionalRules();
        $rules = $this->array_merge_recursive_distinct($rules, $additionalRules);
        if (isset($rules[$action])) {
            $rules = $rules[$action];
        }

        return $this->parserValidationRules($rules, $this->id);
    }

    public function additionalRules(): array
    {
        return [];
    }

    public function additionalAttributes(): array
    {
        return [];
    }

    public function getAttributes(): array
    {
        return array_merge_recursive($this->attributes, $this->additionalAttributes());
    }

    public function additionalMessages(): array
    {
        return [];
    }

    public function getMessages(): array
    {
        return array_merge_recursive($this->messages, $this->additionalMessages());
    }

    private function array_merge_recursive_distinct(array $array1, array &$array2): array
    {
        $merged = $array1;
        foreach ($array2 as $key => &$value) {
            if (is_array($value) && isset($merged[$key]) && is_array($merged[$key])) {
                $merged[$key] = $this->array_merge_recursive_distinct($merged[$key], $value);
            } else {
                $merged[$key] = $value;
            }
        }

        return $merged;
    }

    public function get(string $key, mixed $default = null)
    {
        return data_get($this->data, $key, $default);
    }
}
