<?php

/**
 * Validador simple para la práctica (required|min|max|numeric).
 * Si falla, guarda errores en sesión y redirige al referer.
 */
class Validator
{
    private array $data;
    private array $rules;
    private array $errors = [];

    public static function make(array $data, array $rules): self
    {
        return new self($data, $rules);
    }

    public function __construct(array $data, array $rules)
    {
        $this->data = $data;
        $this->rules = $rules;
    }

    public function validate(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $value = $this->data[$field] ?? null;
            $rules = explode('|', $ruleString);

            foreach ($rules as $rule) {
                if ($rule === 'required') {
                    if ($value === null || $value === '') {
                        $this->addError($field, "El campo {$field} es obligatorio.");
                    }
                } elseif (str_starts_with($rule, 'min:')) {
                    $min = (int)substr($rule, 4);
                    if ($value !== null && strlen((string)$value) < $min) {
                        $this->addError($field, "El campo {$field} debe tener al menos {$min} caracteres.");
                    }
                } elseif (str_starts_with($rule, 'max:')) {
                    $max = (int)substr($rule, 4);
                    if ($value !== null && strlen((string)$value) > $max) {
                        $this->addError($field, "El campo {$field} debe tener como máximo {$max} caracteres.");
                    }
                } elseif ($rule === 'numeric') {
                    if ($value === null || $value === '' || !is_numeric($value)) {
                        $this->addError($field, "El campo {$field} debe ser numérico.");
                    }
                }
            }
        }

        if (!empty($this->errors)) {
            SessionManager::flash('errors', json_encode($this->errors, JSON_UNESCAPED_UNICODE));
            $back = $_SERVER['HTTP_REFERER'] ?? '/';
            redirect($back);
        }
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }
}
