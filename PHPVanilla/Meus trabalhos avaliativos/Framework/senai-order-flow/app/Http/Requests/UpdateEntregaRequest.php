<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * SEMANA 19 — Form Request de ATUALIZAÇÃO de entrega (PUT/PATCH na API).
 *
 * DIFERENÇA para o Store: quase todas as regras usam "sometimes".
 * Motivo: no PUT o cliente pode enviar APENAS o campo que mudou
 * (ex.: só o status) — campos ausentes simplesmente não são validados
 * nem sobrescritos (update() só altera o que veio no payload).
 *
 * O unique do código de rastreio usa ->ignore($this->route('entrega'))
 * para permitir manter o mesmo código ao editar (igual ao SKU da Semana 18).
 */
final class UpdateEntregaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Route Model Binding: objeto Entrega já resolvido pela rota
        $entrega = $this->route('entrega');

        return [
            'codigo_rastreio'  => [
                'sometimes',
                'string',
                'max:30',
                // Ignora a própria entrega atual na checagem de unicidade
                Rule::unique('entregas', 'codigo_rastreio')->ignore($entrega),
            ],
            'motorista'        => ['sometimes', 'string', 'min:3', 'max:120'],
            'status'           => ['sometimes', Rule::in(['AGUARDANDO', 'EM_ROTA', 'ENTREGUE', 'OCORRENCIA'])],
            'previsao_entrega' => ['sometimes', 'date'],
            'entregue_em'      => ['nullable', 'date'],
            'observacoes'      => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Reaproveita as mensagens em pt-BR do Store (padrão DRY).
     */
    public function messages(): array
    {
        return (new StoreEntregaRequest())->messages();
    }
}
