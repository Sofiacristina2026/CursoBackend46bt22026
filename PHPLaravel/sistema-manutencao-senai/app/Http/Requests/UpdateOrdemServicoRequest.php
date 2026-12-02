<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request compartilhado entre Web e API para atualização de ordens de serviço.
 */
final class UpdateOrdemServicoRequest extends FormRequest
{
    /**
     * Autoriza a execução da requisição de atualização de O.S.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação com suporte a atualizações completas (Web) e parciais (API).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['sometimes', 'required', 'string', 'min:5', 'max:255'],
            'equipamento_id' => ['sometimes', 'required', 'integer', 'exists:equipamentos,id'],
            'tipo' => ['sometimes', 'required', 'in:PREVENTIVA,CORRETIVA,PREDITIVA'],
            'prioridade' => ['sometimes', 'required', 'in:BAIXA,MEDIA,ALTA,CRITICA'],
            'tecnico' => ['sometimes', 'required', 'string', 'min:3', 'max:255'],
            'prazo_limite' => ['sometimes', 'required', 'date'],
            'status' => ['sometimes', 'required', 'in:ABERTA,EM_ANDAMENTO,CONCLUIDA'],
        ];
    }

    /**
     * Reaproveita as mensagens em pt-BR definidas para ordens de serviço.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return (new StoreOrdemServicoRequest())->messages();
    }
}
