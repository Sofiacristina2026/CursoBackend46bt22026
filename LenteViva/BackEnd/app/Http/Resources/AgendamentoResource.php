<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgendamentoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $itens = $this->whenLoaded('produtos', fn () => $this->produtos->map(fn ($produto) => [
            'produto_id' => $produto->id,
            'nome' => $produto->nome,
            'tipo' => $produto->tipo,
            'categoria' => $produto->categoria,
            'quantidade' => (int) $produto->pivot->quantidade,
            'preco_unitario' => (float) $produto->pivot->preco_unitario,
            'subtotal' => round((float) $produto->pivot->quantidade * (float) $produto->pivot->preco_unitario, 2),
        ])->values());

        $subtotal = $this->whenLoaded('produtos', fn () => $this->subtotalItens());

        return [
            'id' => $this->id,
            'cliente_id' => $this->cliente_id,
            'cliente' => new ClienteResource($this->whenLoaded('cliente')),
            'recurso_id' => $this->recurso_id,
            'recurso' => new RecursoResource($this->whenLoaded('recurso')),
            'data' => $this->data?->format('Y-m-d'),
            'horario_inicio' => $this->horario_inicio,
            'horario_fim' => $this->horario_fim,
            'status' => $this->status,
            'status_label' => $this->statusFormatado(),
            'itens' => $itens,
            'valor_subtotal' => $subtotal,
            'valor_desconto' => (float) $this->valor_desconto,
            'valor_total' => (float) $this->valor_total,
            'valor_total_formatado' => 'R$ '.number_format((float) $this->valor_total, 2, ',', '.'),
            'observacao' => $this->observacao,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
