<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa a criação da tabela de peças e insumos de manutenção.
     */
    public function up(): void
    {
        Schema::create('pecas', function (Blueprint $table): void {
            // Chave primária autoincremental
            $table->id();

            // Código único de almoxarifado (SKU da peça)
            $table->string('codigo', 30)->unique();
            $table->string('nome', 120);
            $table->string('unidade', 10)->default('UN');

            // Tipo decimal exato para evitar erros de ponto flutuante em valores monetários
            $table->decimal('custo_unitario', 10, 2);
            $table->integer('estoque')->default(0);

            // Carimbos automáticos created_at e updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverte a migração removendo a tabela pecas.
     */
    public function down(): void
    {
        Schema::dropIfExists('pecas');
    }
};
