<?php

namespace App\User\Presentation\Validate;

use App\Exception\ValidationException;

class Validator
{
    public function validate(array $data, array $rules): bool
    {
        $errors = [];

        foreach ($rules as $field => $ruleString) {

            if (is_array($ruleString)) {
                $ruleString = implode('|', $ruleString);
            }

            if (!is_string($ruleString)) {
                continue;
            }

            $rulesArray = explode('|', $ruleString);

            // ✅ SAFE VALUE
            $value = $data[$field] ?? '';
            $value = is_string($value) ? $value : (string)$value;

            foreach ($rulesArray as $rule) {

                // REQUIRED
                if ($rule === 'required') {
                    if (trim($value) === '') {
                        $errors[$field][] = "$field is required";
                    }
                }

                // EMAIL
                if ($rule === 'email') {
                    if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $errors[$field][] = "$field must be valid email";
                    }
                }

                // MIN
                if (str_starts_with($rule, 'min:')) {
                    $min = (int) explode(':', $rule)[1];

                    if (strlen($value) < $min) {
                        $errors[$field][] = "$field must be at least $min characters";
                    }
                }
            }
        }

        if (!empty($errors)) {
            throw new \App\Exception\ValidationException(json_encode($errors));
        }

        return true;
    }
}
