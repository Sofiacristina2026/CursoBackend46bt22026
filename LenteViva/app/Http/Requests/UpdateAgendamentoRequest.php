<?php

namespace App\Http\Requests;

/**
 * Validação da edição de agendamento.
 * Na edição a data retroativa é permitida (registro antigo), mas o conflito
 * de horário continua bloqueado ignorando o próprio agendamento.
 */
class UpdateAgendamentoRequest extends AgendamentoRequest
{
    public function rules(): array
    {
        return $this->regrasComuns();
    }

    public function messages(): array
    {
        return $this->mensagens();
    }

    public function attributes(): array
    {
        return $this->atributos();
    }
}
