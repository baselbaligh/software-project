<?php
declare(strict_types=1);

namespace App\Core;

use App\Utils\TimeHelper;

class Validator
{
    public static function validate(array $data, array $rules): array
    {
        $cleaned = [];
        $errors = [];

        foreach ($rules as $field => $ruleString) {
            $ruleList = array_filter(array_map('trim', explode('|', $ruleString)));
            $exists = array_key_exists($field, $data);
            $value = $exists ? $data[$field] : null;

            if (in_array('trim', $ruleList, true) && is_string($value)) {
                $value = trim($value);
            }
            if (in_array('lowercase', $ruleList, true) && is_string($value)) {
                $value = strtolower($value);
            }

            $isOptional = in_array('optional', $ruleList, true);
            $isRequired = in_array('required', $ruleList, true);

            if ($value === null || $value === '') {
                if ($isRequired && !$isOptional) {
                    $errors[] = ['field' => $field, 'message' => "{$field} is required"];
                    continue;
                }
                if ($isOptional) {
                    continue;
                }
            }

            foreach ($ruleList as $rule) {
                if (in_array($rule, ['trim', 'lowercase', 'optional', 'required'], true)) {
                    continue;
                }

                if ($rule === 'string') {
                    if (!is_string($value)) {
                        $errors[] = ['field' => $field, 'message' => "{$field} must be a string"];
                    }
                } elseif ($rule === 'email') {
                    if (!is_string($value) || !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = ['field' => $field, 'message' => "Please enter a valid email address"];
                    }
                } elseif ($rule === 'int') {
                    if (is_bool($value) || filter_var($value, FILTER_VALIDATE_INT) === false) {
                        $errors[] = ['field' => $field, 'message' => "{$field} must be a whole number"];
                    } else {
                        $value = (int) $value;
                    }
                } elseif ($rule === 'numeric') {
                    if (is_bool($value) || !is_numeric($value)) {
                        $errors[] = ['field' => $field, 'message' => "{$field} must be a number"];
                    } else {
                        $value = (float) $value;
                    }
                } elseif ($rule === 'date') {
                    if (!is_string($value) || !TimeHelper::isValidDate($value)) {
                        $errors[] = ['field' => $field, 'message' => "{$field} must be a valid YYYY-MM-DD date"];
                    }
                } elseif (str_starts_with($rule, 'min:')) {
                    $min = (int) substr($rule, 4);
                    if (is_string($value) && mb_strlen($value) < $min) {
                        $errors[] = ['field' => $field, 'message' => "{$field} must be at least {$min} characters"];
                    } elseif ((is_int($value) || is_float($value)) && $value < $min) {
                        $errors[] = ['field' => $field, 'message' => "{$field} must be at least {$min}"];
                    }
                } elseif (str_starts_with($rule, 'max:')) {
                    $max = (int) substr($rule, 4);
                    if (is_string($value) && mb_strlen($value) > $max) {
                        $errors[] = ['field' => $field, 'message' => "{$field} must be at most {$max} characters"];
                    } elseif ((is_int($value) || is_float($value)) && $value > $max) {
                        $errors[] = ['field' => $field, 'message' => "{$field} must be at most {$max}"];
                    }
                } elseif (str_starts_with($rule, 'gt:')) {
                    $gt = (float) substr($rule, 3);
                    if (!is_numeric($value) || (float) $value <= $gt) {
                        $errors[] = ['field' => $field, 'message' => "{$field} must be greater than {$gt}"];
                    }
                } elseif (str_starts_with($rule, 'between:')) {
                    [$min, $max] = array_map('intval', explode(',', substr($rule, 8)));
                    if (!is_numeric($value) || $value < $min || $value > $max) {
                        $errors[] = ['field' => $field, 'message' => "{$field} must be between {$min} and {$max}"];
                    }
                } elseif (str_starts_with($rule, 'in:')) {
                    $allowed = array_map('trim', explode(',', substr($rule, 3)));
                    if (!in_array((string) $value, $allowed, true)) {
                        $errors[] = ['field' => $field, 'message' => "{$field} must be one of: " . implode(', ', $allowed)];
                    }
                }
            }

            $cleaned[$field] = $value;
        }

        if (!empty($errors)) {
            throw new AppException(400, 'Validation failed', $errors);
        }

        return $cleaned;
    }
}
