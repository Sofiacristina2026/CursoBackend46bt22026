<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource para serialização das ordens de serviço com equipamento e peças (N:N).
 */
final class OrdemServicoResource extends JsonResource
{
    /**
     * Transforma o modelo OrdemServico no contrato JSON oficial da API RESTful.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'codigo' => $this->codigo,
            'titulo' => $this->titulo,
            'tipo' => $this->tipo,
            'prioridade' => $this->prioridade,
            'status' => $this->status,
            'tecnico' => $this->tecnico,
            'data_abertura' => $this->data_abertura?->format('Y-m-d'),
            'prazo_limite' => $this->prazo_limite?->format('Y-m-d'),
            // Protege contra N+1 usando whenLoaded() nos relacionamentos
            'equipamento' => new EquipamentoResumoResource($this->whenLoaded('equipamento')),
            'pecas' => $this->whenLoaded('pecas', fn () => $this->pecas->map(fn ($peca): array => [
                'id' => $peca->id,
                'codigo' => $peca->codigo,
                'nome' => $peca->nome,
                'quantidade' => (int) $peca->pivot->quantidade,
                'custo_unitario' => (float) $peca->pivot->custo_unitario,
            ])),
            'criado_em' => $this->created_at?->toIso8601String(),
        ];
    }
}
