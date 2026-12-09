<?php

namespace App\Http\Requests;

/**
 * Validação da criação de um cliente.
 */
class StoreClienteRequest extends ClienteRequest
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
