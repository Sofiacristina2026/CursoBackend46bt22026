<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa a criação da tabela pivô pecas_ordem_servico (Relacionamento N:N).
     */
    public function up(): void
    {
        Schema::create('pecas_ordem_servico', function (Blueprint $table): void {
            // Chave primária da tabela intermediária
            $table->id();

            // Vínculo com a ordem de serviço (ao apagar a O.S., remove os itens vinculados)
            $table->foreignId('ordem_servico_id')
                ->constrained('ordens_servico')
                ->cascadeOnDelete();

            // Vínculo com a peça (restrictOnDelete impede excluir peça usada em O.S.)
            $table->foreignId('peca_id')
                ->constrained('pecas')
                ->restrictOnDelete();

            // Atributos extras da tabela pivô: quantidade aplicada e custo congelado na data da O.S.
            $table->integer('quantidade');
            $table->decimal('custo_unitario', 10, 2);

            // Rastreamento temporal dos vínculos na tabela pivô
            $table->timestamps();
        });
    }

    /**
     * Reverte a migração removendo a tabela pivô pecas_ordem_servico.
     */
    public function down(): void
    {
        Schema::dropIfExists('pecas_ordem_servico');
    }
};
