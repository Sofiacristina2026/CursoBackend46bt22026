<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * SEMANA 19 — Modelo Entrega (recurso exposto pela API RESTful).
 *
 * Cada entrega pertence a UM pedido (N:1). É o dado que o aplicativo
 * mobile dos motoristas consome via GET/POST/PUT/DELETE /api/entregas.
 */
final class Entrega extends Model
{
    // Campos permitidos em atribuição em massa ($request->validated() alimenta isto)
    protected $fillable = [
        'pedido_id',
        'codigo_rastreio',
        'motorista',
        'status',
        'previsao_entrega',
        'entregue_em',
        'observacoes',
    ];

    /**
     * Casts de datas:
     * - date     -> Carbon só com data (previsão da entrega)
     * - datetime -> Carbon com data e hora (momento do entregue_em)
     */
    protected $casts = [
        'previsao_entrega' => 'date',
        'entregue_em' => 'datetime',
    ];

    /**
     * RELACIONAMENTO N:1 (BelongsTo).
     * Esta entrega pertence a UM pedido.
     */
    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }
}
