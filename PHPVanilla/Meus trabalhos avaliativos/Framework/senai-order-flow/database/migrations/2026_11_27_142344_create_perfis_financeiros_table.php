<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SEMANA 17 — Tabela de Perfis Financeiros (Relacionamento 1:1 com Clientes).
 *
 * Cada cliente possui EXATAMENT UM perfil financeiro (limite de crédito).
 * A unicidade do relacionamento 1:1 é garantida por:
 *   ->foreignId('cliente_id')->unique()
 *
 * cascadeOnDelete: se o cliente for excluído, o perfil some junto (1:1 simétrico).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perfis_financeiros', function (Blueprint $table) {
            $table->id();

            // Chave estrangeira para clientes.id com ->unique():
            // isso transforma o vínculo em 1:1 (um cliente, um perfil só)
            $table->foreignId('cliente_id')
                ->unique()
                ->constrained('clientes')
                ->cascadeOnDelete(); // exclui o perfil se o cliente for apagado

            // Limite de crédito corporativo em R$ (12 dígitos, 2 decimais)
            $table->decimal('limite_credito', 12, 2)->default(50000.00);

            // Condição de faturamento em dias (ex.: 30, 45)
            $table->integer('dias_faturamento')->default(30);

            // Classificação de crédito: APROVADO, VIP, BLOQUEADO...
            $table->string('status_credito', 20)->default('APROVADO');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perfis_financeiros');
    }
};
