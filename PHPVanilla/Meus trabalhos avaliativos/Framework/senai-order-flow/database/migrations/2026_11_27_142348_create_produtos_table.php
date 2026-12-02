<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SEMANA 17 — Tabela de Produtos (Insumos Industriais homologados).
 *
 * Relações:
 *  - N:1 com categorias (muitos produtos pertencem a uma categoria)
 *  - N:N com pedidos (através da tabela pivô itens_pedido)
 *
 * restrictOnDelete: NÃO permite excluir uma categoria que ainda possui produtos
 * (protege a integridade referencial — evita "órfãos" no catálogo).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();

            // FK para categorias.id — restrictOnDelete bloqueia exclusão de
            // categorias que ainda estejam em uso pelos produtos
            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->restrictOnDelete();

            // SKU único do insumo (ex.: IND-501) — índice de busca rápida
            $table->string('sku', 20)->unique();

            // Nome comercial do insumo
            $table->string('nome', 120);

            // Preço unitário de tabela em R$
            $table->decimal('preco', 10, 2);

            // Quantidade disponível em estoque (não pode ficar negativa na origem)
            $table->integer('estoque')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
