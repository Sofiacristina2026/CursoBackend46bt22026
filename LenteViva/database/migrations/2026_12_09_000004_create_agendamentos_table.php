<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pilar 3 - Sessões fotográficas agendadas.
     */
    public function up(): void
    {
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recurso_id')->constrained();
            $table->date('data');
            $table->time('horario_inicio');
            $table->time('horario_fim');
            $table->string('status', 20)->default('pendente'); // pendente | confirmado | concluido | cancelado
            $table->decimal('valor_desconto', 10, 2)->default(0);
            $table->decimal('valor_total', 10, 2)->default(0);
            $table->text('observacao')->nullable();
            $table->timestamps();

            $table->index(['recurso_id', 'data', 'horario_inicio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
