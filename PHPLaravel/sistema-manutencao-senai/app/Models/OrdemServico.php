<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Model Eloquent que representa ordens de serviço de manutenção industrial.
 */
final class OrdemServico extends Model
{
    /**
     * Nome explícito da tabela (foge do plural padrão em inglês).
     */
    protected $table = 'ordens_servico';

    /**
     * Campos permitidos para atribuição em massa segura.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'codigo',
        'titulo',
        'equipamento_id',
        'tipo',
        'prioridade',
        'status',
        'tecnico',
        'data_abertura',
        'prazo_limite',
    ];

    /**
     * Conversão automática das datas para instâncias Carbon.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'data_abertura' => 'date',
        'prazo_limite' => 'date',
    ];

    /**
     * Relacionamento N:1 — Retorna o equipamento associado a esta ordem de serviço.
     */
    public function equipamento(): BelongsTo
    {
        return $this->belongsTo(Equipamento::class);
    }

    /**
     * Relacionamento N:N — Retorna as peças aplicadas nesta O.S. com dados da tabela pivô.
     */
    public function pecas(): BelongsToMany
    {
        return $this->belongsToMany(Peca::class, 'pecas_ordem_servico', 'ordem_servico_id', 'peca_id')
            ->withPivot('quantidade', 'custo_unitario')
            ->withTimestamps();
    }

    /**
     * Escopo Local: filtra apenas ordens com status ABERTA.
     */
    public function scopeAbertas(Builder $query): Builder
    {
        return $query->where('status', 'ABERTA');
    }

    /**
     * Escopo Local: filtra ordens críticas que ainda não foram concluídas.
     */
    public function scopeCriticas(Builder $query): Builder
    {
        return $query->where('prioridade', 'CRITICA')->where('status', '!=', 'CONCLUIDA');
    }

    /**
     * Escopo Local: ordena das ordens mais recentes para as mais antigas.
     */
    public function scopeRecentes(Builder $query): Builder
    {
        return $query->orderByDesc('created_at')->orderByDesc('id');
    }

    /**
     * Define o campo codigo como chave de rota no Route Model Binding.
     */
    public function getRouteKeyName(): string
    {
        return 'codigo';
    }
}
