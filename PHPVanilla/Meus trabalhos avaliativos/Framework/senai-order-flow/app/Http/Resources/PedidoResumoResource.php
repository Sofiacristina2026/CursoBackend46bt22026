<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * SEMANA 19 — API Resource de RESUMO de Pedido.
 *
 * Camada de TRANSFORMAÇÃO entre o Model Eloquent e o JSON final.
 * Por que não retornar o Model direto?
 *   1) evita VAZAMENTO de dados (colunas sensíveis/audit ficam escondidas)
 *   2) desacopla o app mobile do banco (pode renomear colunas sem quebrar o app)
 *   3) padroniza formatação (datas ISO-8601, valores como float)
 */
final class PedidoResumoResource extends JsonResource
{
    /**
     * Monta o array que vira JSON.
     * Este recurso é usado dentro de EntregaResource como "pedido".
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'numero_pedido' => $this->numero_pedido,
            'status'        => $this->status,
            // float garante JSON numérico (não string "6400.00")
            'valor_total'   => (float) $this->valor_total,

            // whenLoaded('cliente'): inclui o cliente NO JSON APENAS se o
            // Controller tiver feito Eager Loading (with('pedido.cliente')).
            // Protege contra o N+1: sem eager, o campo simplesmente não aparece
            // em vez de disparar 1 query por pedido.
            'cliente'       => $this->whenLoaded('cliente', fn () => [
                'id'           => $this->cliente->id,
                'razao_social' => $this->cliente->razao_social,
            ]),
        ];
    }
}
