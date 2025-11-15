<?php

class ContactValidator
{
    public static function validate($data)
    {
        $errors = [];

        if (empty($data['first_name'])) {
            $errors[] = 'Names is required.';
        }
        if (empty($data['last_name'])) {
            $errors[] = 'Last name is required.';
        }

        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid email is required.';
        }

        if (empty($data['age']) || !is_numeric($data['age']) || $data['age'] < 0) {
            $errors[] = 'Address is required.';
        }

        if (empty($data['phones']) || !is_array($data['phones'])) {
            $errors[] = 'Phones must be an array with at least one phone number.';
        } else {
            foreach ($data['phones'] as $phone) {
                if (empty($phone) || !preg_match('/^\+?[0-9]{7,15}$/', $phone)) {
                    $errors[] = "Invalid phone number: $phone";
                }
            }
        }

        return $errors;
    }
}
