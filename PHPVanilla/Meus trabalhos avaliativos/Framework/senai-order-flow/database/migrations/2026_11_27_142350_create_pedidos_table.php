<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SEMANA 17 — Tabela de Pedidos B2B (Relação 1:N com Clientes).
 *
 * Um cliente pode ter muitos pedidos; cada pedido pertence a UM cliente.
 * O status acompanha o ciclo: PENDENTE -> APROVADO -> FATURADO / CANCELADO.
 * O valor_total é "congelado" no pedido (não muda se o preço do produto mudar).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();

            // FK para clientes.id — um pedido tem somente UM cliente
            $table->foreignId('cliente_id')
                ->constrained('clientes')
                ->restrictOnDelete(); // não deixa apagar cliente com pedidos

            // Número de identificação comercial único (ex.: PED-2026-001)
            $table->string('numero_pedido', 25)->unique();

            // Situação do pedido (PENDENTE, APROVADO, CANCELADO...)
            $table->string('status', 20)->default('PENDENTE');

            // Data de emissão do pedido (date = apenas data, sem hora)
            $table->date('data_pedido');

            // Valor total do pedido em R$ — agregado dos itens do pivô
            $table->decimal('valor_total', 12, 2)->default(0.00);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
