<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa a criação da tabela fichas_tecnicas (Relacionamento 1:1 com equipamentos).
     */
    public function up(): void
    {
        Schema::create('fichas_tecnicas', function (Blueprint $table): void {
            // Chave primária autoincremental
            $table->id();

            // Chave estrangeira única garantindo relação 1:1 e exclusão em cascata junto ao equipamento
            $table->foreignId('equipamento_id')
                ->unique()
                ->constrained('equipamentos')
                ->cascadeOnDelete();

            // Dados técnicos de engenharia do equipamento
            $table->string('fabricante', 100);
            $table->string('modelo', 100);
            $table->decimal('potencia_kw', 8, 2);
            $table->integer('tensao_v')->default(220);
            $table->integer('ano_fabricacao');

            // Carimbos automáticos de criação e atualização
            $table->timestamps();
        });
    }

    /**
     * Reverte a migração removendo a tabela fichas_tecnicas (operação simétrica).
     */
    public function down(): void
    {
        Schema::dropIfExists('fichas_tecnicas');
    }
};
