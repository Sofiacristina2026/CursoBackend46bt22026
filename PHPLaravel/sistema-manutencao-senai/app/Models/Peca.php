<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Model Eloquent que representa peças e insumos utilizados em manutenções (Relação N:N).
 */
final class Peca extends Model
{
    /**
     * Nome explícito da tabela no banco de dados.
     */
    protected $table = 'pecas';

    /**
     * Campos permitidos para atribuição em massa segura.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'codigo',
        'nome',
        'unidade',
        'custo_unitario',
        'estoque',
    ];

    /**
     * Conversão automática de tipos dos atributos numéricos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'custo_unitario' => 'decimal:2',
        'estoque' => 'integer',
    ];

    /**
     * Relacionamento N:N — Ordens de serviço que utilizaram esta peça via tabela pivô.
     */
    public function ordensServico(): BelongsToMany
    {
        return $this->belongsToMany(OrdemServico::class, 'pecas_ordem_servico', 'peca_id', 'ordem_servico_id')
            ->withPivot('quantidade', 'custo_unitario')
            ->withTimestamps();
    }
}
