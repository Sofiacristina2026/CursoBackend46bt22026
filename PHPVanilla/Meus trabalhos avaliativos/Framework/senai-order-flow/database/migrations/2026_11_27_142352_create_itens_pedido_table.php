<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SEMANA 17 — Tabela PIVÔ do relacionamento N:N entre Pedidos e Produtos.
 *
 * Um pedido contém vários produtos; um produto aparece em vários pedidos.
 * A tabela intermediária "itens_pedido" guarda o elo N:N e, junto com ele,
 * os dados "de negócio" do item:
 *   - quantidade      (quantas unidades foram pedidas)
 *   - preco_unitario  (PREÇO CONGELADO no momento da compra — histórico!)
 *
 * Por isso o Eloquent usa ->withPivot('quantidade', 'preco_unitario')
 * no modelo Pedido/Produto para expor esses campos como $produto->pivot->...
 *
 * cascadeOnDelete no pedido: excluir o pedido apaga todos os seus itens.
 * restrictOnDelete no produto: não deixa excluir produto usado em algum pedido.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('itens_pedido', function (Blueprint $table) {
            $table->id();

            // Lado N:1 da pivô — pertence a um pedido
            $table->foreignId('pedido_id')
                ->constrained('pedidos')
                ->cascadeOnDelete();

            // Lado N:1 da pivô — pertence a um produto
            $table->foreignId('produto_id')
                ->constrained('produtos')
                ->restrictOnDelete();

            // Quantidade de unidades deste item no pedido
            $table->integer('quantidade');

            // Preço UNITÁRIO congelado (pode diferir do preço atual da tabela)
            $table->decimal('preco_unitario', 10, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens_pedido');
    }
};
