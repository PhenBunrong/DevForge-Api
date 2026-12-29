<?php

namespace App\Validators;

use Prettus\Validator\Contracts\ValidatorInterface;

class CategoryValidator extends BaseValidator
{
    public function additionalRules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'min:3', 'max:100'],
        ];

        $this->rules[ValidatorInterface::RULE_CREATE] = $rules;
        $this->rules[ValidatorInterface::RULE_UPDATE] = $rules;

        return $this->rules;
    }
}
