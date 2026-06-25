<?php

class Validation
{
    private $errors = [];

    public function required($field, $value)
    {
        if (empty(trim($value))) {
            $this->errors[$field] = ucfirst($field) . ' wajib diisi';
        }

        return $this;
    }

    public function email($field, $value)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = 'Format email tidak valid';
        }

        return $this;
    }

    public function min($field, $value, $length)
    {
        if (strlen($value) < $length) {
            $this->errors[$field] = ucfirst($field) . " minimal {$length} karakter";
        }

        return $this;
    }

    public function numeric($field, $value)
    {
        if (!is_numeric($value)) {
            $this->errors[$field] = ucfirst($field) . ' harus berupa angka';
        }

        return $this;
    }

    public function errors()
    {
        return $this->errors;
    }

    public function passes()
    {
        return empty($this->errors);
    }
}