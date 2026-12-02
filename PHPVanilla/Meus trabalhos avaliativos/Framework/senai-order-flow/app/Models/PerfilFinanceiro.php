<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * SEMANA 17 — Modelo PerfilFinanceiro (lado "filho" do relacionamento 1:1).
 *
 * Enquanto o Cliente (pai) declara hasOne(), o filho declara belongsTo():
 * cada perfil financeiro PERTENCE A exatamente UM cliente.
 *
 * A tabela possui ->unique() na coluna cliente_id, garantindo que um cliente
 * jamais tenha dois perfis (unicidade do 1:1 assegurada pelo banco).
 */
final class PerfilFinanceiro extends Model
{
    // Nome da tabela (convenção: plural snake_case)
    protected $table = 'perfis_financeiros';

    // Campos seguros para atribuição em massa
    protected $fillable = [
        'cliente_id',
        'limite_credito',
        'dias_faturamento',
        'status_credito',
    ];

    /**
     * Conversão automática de tipos (Casting).
     * O Eloquent devolve objetos Carbon/float em vez de strings crus do banco.
     */
    protected $casts = [
        'limite_credito' => 'decimal:2', // sempre 2 casas decimais (moeda)
    ];

    /**
     * RELACIONAMENTO 1:1 inverso (BelongsTo).
     * Este perfil financeiro pertence a UM cliente.
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }
}
