<?php

namespace App\Http\Requests;

use App\Models\Agendamento;
use App\Services\AgendamentoService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Requisição base (Pilar 3) - Agendamento de sessões fotográficas.
 * Inclui as regras mínimas do cenário:
 *  - bloqueio de datas retroativas (regra aplicada na Store);
 *  - bloqueio de conflito de horário para o mesmo recurso;
 *  - estoque insuficiente para produtos físicos.
 */
abstract class AgendamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('data')) {
            $this->merge(['data' => trim((string) $this->data)]);
        }

        if ($this->filled('horario_inicio')) {
            // Aceita também o formato H:i:s vindo de inputs datetime/time.
            $this->merge(['horario_inicio' => substr(trim((string) $this->horario_inicio), 0, 5)]);
        }
    }

    protected function regrasComuns(): array
    {
        return [
            'cliente_id' => ['required', 'integer', Rule::exists('clientes', 'id')],
            'recurso_id' => ['required', 'integer', Rule::exists('recursos', 'id')->where('disponivel', true)],
            'data' => ['required', 'date_format:Y-m-d'],
            'horario_inicio' => ['required', 'date_format:H:i'],
            'itens' => ['required', 'array', 'min:1', 'max:30'],
            'itens.*.produto_id' => [
                'required',
                'integer',
                Rule::exists('produtos', 'id')->where('status', 'ativo'),
            ],
            'itens.*.quantidade' => ['required', 'integer', 'min:1', 'max:999'],
            'valor_desconto' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'status' => ['required', Rule::in(array_keys(Agendamento::STATUS))],
            'observacao' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Regras de negócio validadas após o preenchimento dos campos.
     */
    public function after(): array
    {
        return [
            function ($validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $dados = $validator->getData();
                $itens = $dados['itens'] ?? [];
                $service = app(AgendamentoService::class);

                // 1) Itens duplicados no mesmo pacote.
                $ids = array_column($itens, 'produto_id');
                if (count($ids) !== count(array_unique($ids))) {
                    $validator->errors()->add('itens', 'Não é possível adicionar o mesmo item duas vezes no pacote.');

                    return;
                }

                // 2) Estoque insuficiente para produtos físicos.
                $mapa = $service->mapaItens($itens);
                $produtos = \App\Models\Produto::whereIn('id', array_keys($mapa))->get()->keyBy('id');

                foreach ($mapa as $produtoId => $quantidade) {
                    $produto = $produtos->get($produtoId);

                    if ($produto && $produto->estoque !== null && $quantidade > $produto->estoque) {
                        $validator->errors()->add(
                            'itens',
                            sprintf(
                                'Estoque insuficiente para "%s": disponível %d, solicitado %d.',
                                $produto->nome,
                                $produto->estoque,
                                $quantidade
                            )
                        );
                    }
                }

                // 3) Conflito de horário no mesmo recurso (cenário/sala/fotógrafo).
                $rota = $this->route('agendamento');
                $ignorarId = is_object($rota) ? (int) $rota->id : (is_numeric($rota) ? (int) $rota : null);
                $horarioFim = $service->calcularHorarioFim($dados['horario_inicio'], $itens);

                $conflito = $service->conflito(
                    (int) $dados['recurso_id'],
                    $dados['data'],
                    $dados['horario_inicio'],
                    $horarioFim,
                    $ignorarId
                );

                if ($conflito) {
                    $validator->errors()->add(
                        'horario_inicio',
                        sprintf(
                            'Conflito de horário: o recurso já está reservado em %s das %s às %s (cliente %s). Escolha outro horário, outro cenário ou cancele o agendamento existente.',
                            $conflito->data->format('d/m/Y'),
                            substr((string) $conflito->horario_inicio, 0, 5),
                            substr((string) $conflito->horario_fim, 0, 5),
                            $conflito->cliente?->nome ?? 'sem cliente'
                        )
                    );
                }
            },
        ];
    }

    protected function mensagens(): array
    {
        return [
            'cliente_id.required' => 'Selecione o cliente do agendamento.',
            'cliente_id.exists' => 'O cliente selecionado não existe.',
            'recurso_id.required' => 'Selecione o recurso (cenário, sala ou fotógrafo).',
            'recurso_id.exists' => 'O recurso selecionado não existe ou está indisponível.',
            'data.required' => 'A data do agendamento é obrigatória.',
            'data.date_format' => 'A data deve estar no formato AAAA-MM-DD.',
            'horario_inicio.required' => 'O horário de início é obrigatório.',
            'horario_inicio.date_format' => 'O horário deve estar no formato HH:MM (exemplo: 09:00).',
            'itens.required' => 'Selecione pelo menos um produto ou serviço para o pacote.',
            'itens.array' => 'Os itens do pacote estão em formato inválido.',
            'itens.min' => 'Selecione pelo menos um produto ou serviço para o pacote.',
            'itens.*.produto_id.required' => 'Informe o item selecionado no pacote.',
            'itens.*.produto_id.exists' => 'Um dos itens selecionados não existe ou está inativo.',
            'itens.*.quantidade.required' => 'Informe a quantidade de cada item.',
            'itens.*.quantidade.min' => 'A quantidade mínima de cada item é 1.',
            'valor_desconto.numeric' => 'O desconto deve ser um valor numérico.',
            'valor_desconto.min' => 'O desconto não pode ser negativo.',
            'status.required' => 'Selecione o status do agendamento.',
            'status.in' => 'Status inválido para o agendamento.',
            'observacao.max' => 'As observações podem ter no máximo 2000 caracteres.',
        ];
    }

    protected function atributos(): array
    {
        return [
            'cliente_id' => 'cliente',
            'recurso_id' => 'recurso',
            'data' => 'data',
            'horario_inicio' => 'horário de início',
            'itens' => 'itens do pacote',
            'valor_desconto' => 'desconto',
            'status' => 'status',
            'observacao' => 'observação',
        ];
    }
}
