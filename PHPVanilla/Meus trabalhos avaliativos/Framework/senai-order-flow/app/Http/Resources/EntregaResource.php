<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * SEMANA 19 — API Resource principal das ENTREGAS.
 *
 * É a "máscara" JSON que o aplicativo mobile consome. Repare:
 *  - datas viram string ISO-8601 / Y-m-d padronizados
 *  - o relacionamento pedido usa whenLoaded (anti N+1)
 *  - o campo interno created_at é exposto como "criado_em" (nome de API)
 */
final class EntregaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'codigo_rastreio'  => $this->codigo_rastreio,
            'motorista'        => $this->motorista,
            'status'           => $this->status,

            // ?-> = nullsafe: se for null, devolve null sem erro
            'previsao_entrega' => $this->previsao_entrega?->format('Y-m-d'),
            'entregue_em'      => $this->entregue_em?->toIso8601String(),
            'observacoes'      => $this->observacoes,

            // Recurso ANINHADO: só entra no JSON se pedido tiver sido carregado
            // com Eager Loading (Entrega::with('pedido.cliente')).
            'pedido'           => new PedidoResumoResource($this->whenLoaded('pedido')),

            // Nome de API amigável para o timestamp de criação
            'criado_em'        => $this->created_at?->toIso8601String(),
        ];
    }
}
