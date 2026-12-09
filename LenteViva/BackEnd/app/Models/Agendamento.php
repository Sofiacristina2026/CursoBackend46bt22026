<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Agendamento extends Model
{
    use HasFactory;

    public const STATUS = [
        'pendente' => 'Pendente',
        'confirmado' => 'Confirmado',
        'concluido' => 'Concluído',
        'cancelado' => 'Cancelado',
    ];

    /** Status que ocupam o horário do recurso (não podem se sobrepor). */
    public const STATUS_QUE_OCUPAM_HORARIO = ['pendente', 'confirmado', 'concluido'];

    protected $fillable = [
        'cliente_id',
        'recurso_id',
        'data',
        'horario_inicio',
        'horario_fim',
        'status',
        'valor_desconto',
        'valor_total',
        'observacao',
    ];

    protected $casts = [
        'data' => 'date',
        'valor_desconto' => 'decimal:2',
        'valor_total' => 'decimal:2',
    ];

    /** Um agendamento pertence a um cliente (belongsTo). */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /** Um agendamento usa um recurso do estúdio (belongsTo). */
    public function recurso(): BelongsTo
    {
        return $this->belongsTo(Recurso::class);
    }

    /** Um agendamento possui um ou mais produtos/serviços via tabela pivô (belongsToMany). */
    public function produtos(): BelongsToMany
    {
        return $this->belongsToMany(Produto::class, 'agendamento_produto')
            ->withPivot(['quantidade', 'preco_unitario'])
            ->withTimestamps();
    }

    public function statusFormatado(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    /**
     * Normaliza o horário lido do banco para o formato HH:MM.
     */
    public function getHorarioInicioAttribute($value): ?string
    {
        return $value === null ? null : substr((string) $value, 0, 5);
    }

    public function getHorarioFimAttribute($value): ?string
    {
        return $value === null ? null : substr((string) $value, 0, 5);
    }

    public function cancelado(): bool
    {
        return $this->status === 'cancelado';
    }

    /**
     * Soma dos itens contratados (quantidade x preço unitário).
     */
    public function subtotalItens(): float
    {
        return (float) $this->produtos->sum(
            fn ($produto) => $produto->pivot->quantidade * $produto->pivot->preco_unitario
        );
    }

    /**
     * Valor total = soma dos itens - desconto concedido.
     */
    public function valorCalculado(): float
    {
        return max(0, $this->subtotalItens() - (float) $this->valor_desconto);
    }
}
