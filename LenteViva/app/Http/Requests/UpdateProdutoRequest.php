<?php

namespace App\Http\Requests;

/**
 * Validação da edição de produto/serviço no catálogo.
 */
class UpdateProdutoRequest extends ProdutoRequest
{
    public function rules(): array
    {
        return array_merge($this->regrasComuns(), [
            'duracao_minutos' => ['required_if:tipo,servico', 'nullable', 'integer', 'min:1', 'max:1440'],
            'estoque' => ['required_if:tipo,produto', 'nullable', 'integer', 'min:0', 'max:999999'],
        ]);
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
