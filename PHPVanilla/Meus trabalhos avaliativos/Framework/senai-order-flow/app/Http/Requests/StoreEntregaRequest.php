<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * SEMANA 19 — Form Request de CRIAÇÃO de entrega (API RESTful).
 *
 * A mesma peça de validação do Back-End é REAPROVEITADA na API:
 * o Form Request funciona igual para web e para JSON — é o grande
 * ganho de manutenção do Laravel.
 *
 * Se as regras falharem em uma requisição JSON (Accept: application/json),
 * o Laravel responde HTTP 422 Unprocessable Entity com as mensagens
 * em português dentro de "errors".
 */
final class StoreEntregaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação da criação de entrega.
     *
     *   exists:pedidos,id          -> o pedido vinculado precisa existir
     *   unique:entregas,codigo...  -> código de rastreio não pode repetir
     *   Rule::in([...])            -> status restrito a valores do enum
     *   sometimes                  -> só valida se o campo vier presente
     *   nullable                   -> campo opcional (observações)
     */
    public function rules(): array
    {
        return [
            'pedido_id'        => ['required', 'integer', 'exists:pedidos,id'],
            'codigo_rastreio'  => ['required', 'string', 'max:30', 'unique:entregas,codigo_rastreio'],
            'motorista'        => ['required', 'string', 'min:3', 'max:120'],
            'status'           => ['sometimes', Rule::in(['AGUARDANDO', 'EM_ROTA', 'ENTREGUE', 'OCORRENCIA'])],
            'previsao_entrega' => ['required', 'date'],
            'observacoes'      => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Mensagens de erro em pt-BR (aparecem no JSON do erro 422).
     */
    public function messages(): array
    {
        return [
            'pedido_id.required'        => 'O pedido vinculado é obrigatório.',
            'pedido_id.exists'          => 'O pedido informado não existe.',
            'codigo_rastreio.required'  => 'O código de rastreio é obrigatório.',
            'codigo_rastreio.unique'    => 'Este código de rastreio já está em uso.',
            'motorista.required'        => 'Informe o nome do motorista responsável.',
            'status.in'                 => 'Status inválido. Use: AGUARDANDO, EM_ROTA, ENTREGUE ou OCORRENCIA.',
            'previsao_entrega.required' => 'Informe a data prevista para entrega.',
        ];
    }
}
