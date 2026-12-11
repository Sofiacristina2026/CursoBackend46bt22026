<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProdutoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'tipo' => $this->tipo,
            'tipo_label' => $this->tipoFormatado(),
            'categoria' => $this->categoria,
            'categoria_label' => $this->categoriaFormatada(),
            'preco' => (float) $this->preco,
            'preco_formatado' => 'R$ '.number_format((float) $this->preco, 2, ',', '.'),
            'status' => $this->status,
            'duracao_minutos' => $this->duracao_minutos,
            'estoque' => $this->estoque,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
