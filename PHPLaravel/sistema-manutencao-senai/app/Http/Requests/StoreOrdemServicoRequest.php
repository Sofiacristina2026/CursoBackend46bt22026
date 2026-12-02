<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request compartilhado entre Web e API para abertura de ordens de serviço.
 */
final class StoreOrdemServicoRequest extends FormRequest
{
    /**
     * Autoriza a execução da requisição de abertura de O.S.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação para criação de ordem de serviço.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'min:5', 'max:255'],
            'equipamento_id' => ['required', 'integer', 'exists:equipamentos,id'],
            'tipo' => ['required', 'in:PREVENTIVA,CORRETIVA,PREDITIVA'],
            'prioridade' => ['required', 'in:BAIXA,MEDIA,ALTA,CRITICA'],
            'tecnico' => ['required', 'string', 'min:3', 'max:255'],
            'prazo_limite' => ['required', 'date'],
            'status' => ['sometimes', 'in:ABERTA,EM_ANDAMENTO,CONCLUIDA'],
        ];
    }

    /**
     * Mensagens personalizadas em português do Brasil (pt-BR).
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'titulo.required' => 'O título da ocorrência é obrigatório.',
            'titulo.min' => 'O título da ocorrência deve ter pelo menos :min caracteres.',
            'equipamento_id.required' => 'Selecione o equipamento alvo da manutenção.',
            'equipamento_id.exists' => 'O equipamento informado não existe no parque fabril.',
            'tipo.in' => 'Tipo inválido. Use PREVENTIVA, CORRETIVA ou PREDITIVA.',
            'prioridade.in' => 'Prioridade inválida. Use BAIXA, MEDIA, ALTA ou CRITICA.',
            'tecnico.required' => 'Informe o técnico responsável pelo atendimento.',
            'tecnico.min' => 'O nome do técnico deve ter pelo menos :min caracteres.',
            'prazo_limite.required' => 'Informe o prazo limite de conclusão.',
            'prazo_limite.date' => 'O prazo limite deve ser uma data válida.',
            'status.in' => 'Status inválido. Use ABERTA, EM_ANDAMENTO ou CONCLUIDA.',
        ];
    }
}
