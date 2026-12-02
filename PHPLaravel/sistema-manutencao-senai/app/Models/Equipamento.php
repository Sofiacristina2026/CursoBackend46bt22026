<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model Eloquent que representa equipamentos do parque fabril.
 */
final class Equipamento extends Model
{
    /**
     * Atributos liberados para atribuição em massa segura (Mass Assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tag',
        'nome',
        'setor',
        'criticidade',
        'status',
        'imagem',
    ];

    /**
     * Relacionamento 1:1 — Retorna a ficha técnica de engenharia deste equipamento.
     */
    public function fichaTecnica(): HasOne
    {
        return $this->hasOne(FichaTecnica::class, 'equipamento_id');
    }

    /**
     * Relacionamento 1:N — Retorna as ordens de serviço vinculadas ao equipamento.
     */
    public function ordensServico(): HasMany
    {
        return $this->hasMany(OrdemServico::class);
    }
}
