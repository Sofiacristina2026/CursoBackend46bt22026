<?php

namespace App\Http\Requests;

/**
 * Validação da edição de um cliente.
 * As regras de unicidade ignoram o próprio registro (e-mail e CPF).
 */
class UpdateClienteRequest extends ClienteRequest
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
