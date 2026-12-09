<?php

namespace App\Http\Requests;

/**
 * Validação da criação de agendamento.
 * Acrescenta o bloqueio de datas retroativas (não é possível agendar no passado).
 */
class StoreAgendamentoRequest extends AgendamentoRequest
{
    public function rules(): array
    {
        return array_merge($this->regrasComuns(), [
            'data' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);
    }

    public function messages(): array
    {
        return array_merge($this->mensagens(), [
            'data.after_or_equal' => 'Não é permitido agendar em data retroativa: escolha hoje ou uma data futura.',
        ]);
    }

    public function attributes(): array
    {
        return $this->atributos();
    }
}
