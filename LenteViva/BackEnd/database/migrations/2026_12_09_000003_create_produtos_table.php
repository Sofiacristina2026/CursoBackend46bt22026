<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pilar 2 - Produtos e Serviços do estúdio.
     * tipo = "produto" (estoque) ou "servico" (duração estimada).
     */
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 120);
            $table->text('descricao');
            $table->string('tipo', 20);          // produto | servico
            $table->string('categoria', 40);     // ensaio | album | foto_impressa | acessorio | pacote
            $table->decimal('preco', 10, 2);
            $table->string('status', 20)->default('ativo'); // ativo | inativo
            $table->unsignedInteger('duracao_minutos')->nullable(); // somente servico
            $table->unsignedInteger('estoque')->nullable();         // somente produto
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
