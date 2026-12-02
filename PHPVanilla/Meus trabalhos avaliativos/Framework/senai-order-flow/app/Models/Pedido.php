<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * SEMANA 17 — Modelo Pedidos (coração do negócio B2B).
 *
 * Relacionamentos:
 *   N:1 -> cliente  (belongsTo — muitos pedidos, um cliente)
 *   N:N -> produtos (belongsToMany via pivô itens_pedido, com dados congelados)
 *
 * Também concentra os LOCAL SCOPES (escopos locais de consulta):
 * filtros reutilizáveis escritos UMA só vez e usados em qualquer controller
 * com a sintaxe fluente: Pedido::aprovados()->recentes()->paginate(10).
 */
final class Pedido extends Model
{
    protected $table = 'pedidos';

    // Apenas estes campos podem ser preenchidos em massa (Mass Assignment Protection)
    protected $fillable = [
        'cliente_id',
        'numero_pedido',
        'status',
        'data_pedido',
        'valor_total',
    ];

    /**
     * Casts: o Eloquent converte os valores crus do banco em tipos PHP úteis.
     * - date     -> objeto Carbon (comparações e formatação fáceis)
     * - decimal:2 -> string monetária sempre com 2 casas decimais
     */
    protected $casts = [
        'data_pedido' => 'date',
        'valor_total' => 'decimal:2',
    ];

    /**
     * RELACIONAMENTO N:1 (BelongsTo).
     * Este pedido pertence a UM cliente industrial.
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * RELACIONAMENTO N:N (BelongsToMany) com TABELA PIVÔ.
     *
     * Um pedido contém vários produtos; cada item guarda no pivô:
     *   - quantidade      (unidades pedidas)
     *   - preco_unitario  (preço CONGELADO no ato da compra)
     *
     * Acesso na View: $produto->pivot->quantidade / ->preco_unitario
     */
    public function produtos(): BelongsToMany
    {
        return $this->belongsToMany(Produto::class, 'itens_pedido')
            ->withPivot('quantidade', 'preco_unitario')
            ->withTimestamps();
    }

    /**
     * ESCOPO LOCAL 1 — apenas pedidos APROVADOS.
     *
     * Definido com o prefixo "scope", o método é chamado SEM o prefixo:
     *   Pedido::aprovados()  ==  Pedido::where('status', 'APROVADO')
     *
     * Aproveitamento: qualquer controller reusa o mesmo filtro sem repetir código.
     */
    public function scopeAprovados(Builder $query): Builder
    {
        return $query->where('status', 'APROVADO');
    }

    /**
     * ESCOPO LOCAL 2 — ordenação cronológica decrescente (mais recentes primeiro).
     * Uso: Pedido::aprovados()->recentes()
     */
    public function scopeRecentes(Builder $query): Builder
    {
        return $query->orderByDesc('data_pedido');
    }
}
