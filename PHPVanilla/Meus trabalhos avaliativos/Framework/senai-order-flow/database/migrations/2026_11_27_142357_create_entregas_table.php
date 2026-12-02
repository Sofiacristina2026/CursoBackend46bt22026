<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SEMANA 19 — Tabela de Entregas (alvo da API RESTful para o app dos motoristas).
 *
 * Cada entrega referencia UM pedido (relação N:1 com pedidos).
 * Status do ciclo logístico: AGUARDANDO -> EM_ROTA -> ENTREGUE (ou OCORRENCIA).
 * "entregue_em" só recebe valor quando a entrega é concluída (nullable).
 *
 * cascadeOnDelete: excluir o pedido remove a entrega vinculada.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entregas', function (Blueprint $table): void {
            $table->id();

            // Pedido vinculado à entrega (N:1 — vários pedidos, uma entrega cada)
            $table->foreignId('pedido_id')
                ->constrained('pedidos')
                ->cascadeOnDelete();

            // Código de rastreio único da transportadora (ex.: ENT-2026-0001)
            $table->string('codigo_rastreio', 30)->unique();

            // Nome do motorista responsável
            $table->string('motorista', 120);

            // Situação logística (default evita valor nulo sem validação)
            $table->string('status', 20)->default('AGUARDANDO');

            // Data prevista de chegada da carga
            $table->date('previsao_entrega');

            // Momento real da entrega — nula enquanto não foi entregue
            $table->timestamp('entregue_em')->nullable();

            // Observações livres do motorista (portaria, horário de retirada...)
            $table->text('observacoes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entregas');
    }
};
