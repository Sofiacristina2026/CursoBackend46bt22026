<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FinalizarCarrinhoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->cliente()->exists() ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('horario_inicio')) {
            $this->merge(['horario_inicio' => substr(trim((string) $this->horario_inicio), 0, 5)]);
        }
    }

    public function rules(): array
    {
        return [
            'recurso_id' => ['required', 'integer', Rule::exists('recursos', 'id')->where('disponivel', true)->where('tipo', 'cenario')],
            'data' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'horario_inicio' => ['required', 'date_format:H:i'],
            'observacao' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'recurso_id.required' => 'Escolha o cenário para a sessão.',
            'recurso_id.exists' => 'O cenário escolhido não está disponível.',
            'data.required' => 'Escolha a data da sessão.',
            'data.after_or_equal' => 'Escolha hoje ou uma data futura.',
            'horario_inicio.required' => 'Escolha o horário da sessão.',
            'horario_inicio.date_format' => 'Informe um horário válido.',
        ];
    }
}
