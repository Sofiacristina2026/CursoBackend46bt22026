<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabela pivô: itens (produtos/serviços) contratados em cada agendamento.
     * guarda a quantidade e o preço unitário vigente no momento da contratação.
     */
    public function up(): void
    {
        Schema::create('agendamento_produto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agendamento_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produto_id')->constrained();
            $table->unsignedInteger('quantidade')->default(1);
            $table->decimal('preco_unitario', 10, 2);
            $table->timestamps();

            $table->unique(['agendamento_id', 'produto_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendamento_produto');
    }
};
