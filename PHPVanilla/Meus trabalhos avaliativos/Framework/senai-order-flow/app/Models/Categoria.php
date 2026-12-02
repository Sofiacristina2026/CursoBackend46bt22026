<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * SEMANA 17 — Modelo Categoria (lado "pai" da relação 1:N com Produtos).
 *
 * Uma categoria possui muitos produtos (hasMany);
 * cada produto pertence a uma categoria (belongsTo — ver modelo Produto).
 */
final class Categoria extends Model
{
    protected $table = 'categorias';

    // Campos permitidos em atribuição em massa
    protected $fillable = ['nome', 'slug'];

    /**
     * RELACIONAMENTO 1:N (HasMany).
     * Os produtos desta categoria. Chave estrangeira inferida: categoria_id.
     */
    public function produtos(): HasMany
    {
        return $this->hasMany(Produto::class);
    }
}
