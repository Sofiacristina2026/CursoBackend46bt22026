<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * SEMANA 18 — REGRA CUSTOMIZADA de validação (php artisan make:rule).
 *
 * O Laravel 11 usa a interface ValidationRule com o método validate().
 * O parâmetro $fail é um "encerramento" (Closure): chamando-o, a validação
 * FALHA e a mensagem é anexada ao bag de erros do campo.
 *
 * Objetivo de negócio: padronizar o SKU industrial no formato PRD-0000.
 * Regras assim não existem nativamente — por isso são personalizadas.
 */
final class SkuIndustrialRule implements ValidationRule
{
    /**
     * Valida se o SKU segue o padrão corporativo PRD-0000 (ex.: PRD-1042).
     *
     * preg_match('/^PRD-\d{4}$/', $value):
     *   ^PRD-   -> começa literalmente com "PRD-"
     *   \d{4}   -> exatamente 4 dígitos numéricos
     *   $       -> termina ali (nada mais é aceito)
     *
     * @param string $attribute nome do campo (ex.: "sku")
     * @param mixed  $value     valor enviado pelo usuário
     * @param Closure $fail     chamado para REPROVAR a validação
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Se não for string OU não bater com o padrão -> reprova
        if (!is_string($value) || preg_match('/^PRD-\d{4}$/', $value) !== 1) {
            // :attribute é substituído automaticamente pelo nome amigável do campo
            $fail('O campo :attribute deve seguir o padrão industrial PRD-0000 (ex.: PRD-1042).');
        }
    }
}
