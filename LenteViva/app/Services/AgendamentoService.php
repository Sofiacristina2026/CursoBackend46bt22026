<?php

namespace App\Services;

use App\Models\Agendamento;
use App\Models\Produto;
use Carbon\Carbon;

/**
 * Regras de negócio do módulo de agendamento:
 * - cálculo automático do valor total (soma dos itens - desconto);
 * - cálculo do horário final a partir da duração dos serviços;
 * - validação de conflito de horário por recurso (cenário/sala/fotógrafo).
 */
class AgendamentoService
{
    /** Duração padrão da sessão quando nenhum serviço informa duração. */
    public const DURACAO_PADRAO_MINUTOS = 60;

    /**
     * Recebe os itens vindos do formulário/API:
     * [['produto_id' => 1, 'quantidade' => 2], ['produto_id' => 5, 'quantidade' => 1]]
     * e devolve a duração total em minutos (somente serviços).
     */
    public function duracaoTotal(array $itens): int
    {
        $ids = array_values(array_unique(array_column($itens, 'produto_id')));

        if ($ids === []) {
            return 0;
        }

        return (int) Produto::query()
            ->whereIn('id', $ids)
            ->where('tipo', 'servico')
            ->sum('duracao_minutos');
    }

    /**
     * Horário final do agendamento = início + duração dos serviços contratados.
     */
    public function calcularHorarioFim(string $horarioInicio, array $itens): string
    {
        $duracao = $this->duracaoTotal($itens) ?: self::DURACAO_PADRAO_MINUTOS;

        return Carbon::parse($horarioInicio)->addMinutes($duracao)->format('H:i');
    }

    /**
     * Procura um agendamento ativo que ocupe o mesmo intervalo no mesmo recurso.
     * Regra: (inicio_novo < fim_existente) AND (fim_novo > inicio_existente).
     */
    public function conflito(
        int $recursoId,
        string $data,
        string $horarioInicio,
        string $horarioFim,
        ?int $ignorarAgendamentoId = null
    ): ?Agendamento {
        return Agendamento::query()
            ->where('recurso_id', $recursoId)
            ->whereDate('data', $data)
            ->whereIn('status', Agendamento::STATUS_QUE_OCUPAM_HORARIO)
            ->where('horario_inicio', '<', $horarioFim)
            ->where('horario_fim', '>', $horarioInicio)
            ->when($ignorarAgendamentoId, fn ($query) => $query->where('id', '!=', $ignorarAgendamentoId))
            ->with('cliente:id,nome')
            ->first();
    }

    /**
     * Monta o mapa [produto_id => quantidade] evitando itens duplicados.
     */
    public function mapaItens(array $itens): array
    {
        $mapa = [];

        foreach ($itens as $item) {
            $produtoId = (int) ($item['produto_id'] ?? 0);
            $quantidade = max(1, (int) ($item['quantidade'] ?? 1));

            if ($produtoId > 0) {
                $mapa[$produtoId] = ($mapa[$produtoId] ?? 0) + $quantidade;
            }
        }

        return $mapa;
    }

    /**
     * Valor total = soma (quantidade x preço unitário) - desconto.
     */
    public function calcularTotal(array $itens, float $desconto = 0): float
    {
        $mapa = $this->mapaItens($itens);

        if ($mapa === []) {
            return 0.0;
        }

        $subtotal = Produto::query()
            ->whereIn('id', array_keys($mapa))
            ->get()
            ->sum(fn (Produto $produto) => (float) $produto->preco * $mapa[$produto->id]);

        return round(max(0, $subtotal - $desconto), 2);
    }

    /**
     * Grava os itens na tabela pivô (snapshot do preço unitário) e recalcula o total.
     */
    public function sincronizarItens(Agendamento $agendamento, array $itens, float $desconto): Agendamento
    {
        $mapa = $this->mapaItens($itens);
        $produtos = Produto::query()->whereIn('id', array_keys($mapa))->get()->keyBy('id');

        $attach = [];

        foreach ($mapa as $produtoId => $quantidade) {
            if ($produtos->has($produtoId)) {
                $attach[$produtoId] = [
                    'quantidade' => $quantidade,
                    'preco_unitario' => $produtos[$produtoId]->preco,
                ];
            }
        }

        $agendamento->produtos()->sync($attach);
        $agendamento->valor_desconto = $desconto;
        $agendamento->valor_total = $this->calcularTotal($itens, $desconto);
        $agendamento->save();

        return $agendamento->fresh(['produtos']);
    }
}
