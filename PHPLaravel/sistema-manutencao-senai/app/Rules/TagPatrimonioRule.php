<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Regra de validação customizada para garantir o padrão corporativo de TAG fabril.
 */
final class TagPatrimonioRule implements ValidationRule
{
    /**
     * Valida se a TAG segue o formato corporativo (ex.: CNC-01, PRN-04, ROB-102).
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Aceita de 2 a 5 letras maiúsculas, hífen e de 2 a 4 dígitos numéricos
        if (! is_string($value) || preg_match('/^[A-Z]{2,5}-\d{2,4}$/', $value) !== 1) {
            $fail('O campo :attribute deve seguir o padrão industrial XX-00 (ex.: CNC-01 ou ROB-102).');
        }
    }
}
