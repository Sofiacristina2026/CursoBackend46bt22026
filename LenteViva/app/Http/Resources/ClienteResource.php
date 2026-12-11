<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'email' => $this->email,
            'telefone' => $this->telefone,
            'cpf' => $this->cpf,
            'data_nascimento' => $this->data_nascimento?->format('Y-m-d'),
            'tipo_ensaio_preferido' => $this->tipo_ensaio_preferido,
            'tipo_ensaio_preferido_label' => $this->tipoEnsaioPreferidoFormatado(),
            'observacoes' => $this->observacoes,
            'total_agendamentos' => $this->whenLoaded('agendamentos', fn () => $this->agendamentos->count()),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
