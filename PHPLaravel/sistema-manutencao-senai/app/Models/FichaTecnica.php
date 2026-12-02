<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Eloquent que representa a ficha técnica de engenharia (Relação 1:1 com Equipamento).
 */
final class FichaTecnica extends Model
{
    /**
     * Nome explícito da tabela em português no banco de dados.
     */
    protected $table = 'fichas_tecnicas';

    /**
     * Campos permitidos para atribuição em massa segura.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'equipamento_id',
        'fabricante',
        'modelo',
        'potencia_kw',
        'tensao_v',
        'ano_fabricacao',
    ];

    /**
     * Conversão automática de tipos (Casting) ao ler/gravar atributos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'potencia_kw' => 'decimal:2',
        'tensao_v' => 'integer',
        'ano_fabricacao' => 'integer',
    ];

    /**
     * Relacionamento inverso 1:1 — Retorna o equipamento dono desta ficha técnica.
     */
    public function equipamento(): BelongsTo
    {
        return $this->belongsTo(Equipamento::class, 'equipamento_id');
    }
}
