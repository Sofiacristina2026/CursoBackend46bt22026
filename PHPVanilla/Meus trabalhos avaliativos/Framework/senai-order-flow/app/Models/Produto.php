<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * SEMANA 17 — Modelo Produto (Insumo Industrial do catálogo).
 *
 * Relacionamentos:
 *   N:1 -> categoria  (belongsTo — muitos produtos, uma categoria)
 *   N:N -> pedidos     (belongsToMany via tabela pivô "itens_pedido")
 *
 * A coluna "imagem" (Semana 18) guarda o caminho da foto no disco "public".
 */
final class Produto extends Model
{
    protected $table = 'produtos';

    // "imagem" entrou na Semana 18 junto com o upload seguro de fotos
    protected $fillable = [
        'categoria_id',
        'sku',
        'nome',
        'preco',
        'estoque',
        'imagem',
    ];

    protected $casts = [
        'preco' => 'decimal:2', // formatação monetária automática
        'estoque' => 'integer',
    ];

    /**
     * RELACIONAMENTO N:1 (BelongsTo).
     * Este produto pertence a UMA categoria.
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * RELACIONAMENTO N:N (BelongsToMany) com TABELA PIVÔ.
     *
     * - 3º parâmetro 'itens_pedido': nome da tabela intermediária.
     * - withPivot(): expõe colunas do pivô como $produto->pivot->quantidade.
     * - withTimestamps(): mantém created_at/updated_at do pivô atualizados.
     *
     * Um mesmo produto pode aparecer em vários pedidos (N:N).
     */
    public function pedidos(): BelongsToMany
    {
        return $this->belongsToMany(Pedido::class, 'itens_pedido')
            ->withPivot('quantidade', 'preco_unitario')
            ->withTimestamps();
    }
}
