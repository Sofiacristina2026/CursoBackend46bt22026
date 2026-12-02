<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource para serialização segura do equipamento e sua ficha técnica (1:1).
 */
final class EquipamentoResumoResource extends JsonResource
{
    /**
     * Transforma o modelo Equipamento em payload JSON padronizado.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tag' => $this->tag,
            'nome' => $this->nome,
            'setor' => $this->setor,
            'criticidade' => $this->criticidade,
            'status' => $this->status,
            // Inclui a relação 1:1 somente se carregada via Eager Loading (evita N+1)
            'ficha_tecnica' => $this->whenLoaded('fichaTecnica', fn (): array => [
                'fabricante' => $this->fichaTecnica->fabricante,
                'modelo' => $this->fichaTecnica->modelo,
                'potencia_kw' => (float) $this->fichaTecnica->potencia_kw,
                'tensao_v' => $this->fichaTecnica->tensao_v,
                'ano_fabricacao' => $this->fichaTecnica->ano_fabricacao,
            ]),
        ];
    }
}
