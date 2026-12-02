<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SEMANA 17 — Tabela de Clientes Industriais (Montadoras e sistemistas).
 *
 * Esta é a "tabela pai" do sistema: dela partem as relações
 * 1:1 (perfilFinanceiro) e 1:N (pedidos) mapeadas no modelo Cliente.
 *
 * Convenção do Eloquent: nome da tabela em plural snake_case ("clientes"),
 * chave primária "id" BigInt autoincrement (não precisa declarar $primaryKey).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            // Chave primária BigInt autoincrement (convenção padrão do Eloquent)
            $table->id();

            // Razão social da indústria parceira (máx. 120 caracteres)
            $table->string('razao_social', 120);

            // CNPJ único — o ->unique() impede o cadastro de dois clientes iguais
            $table->string('cnpj', 18)->unique();

            // Contato comercial (e-mail de suprimentos)
            $table->string('email', 100);

            // Telefone comercial
            $table->string('telefone', 20);

            // Cria automaticamente as colunas created_at e updated_at
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Remove a tabela de forma segura (usado no rollback)
        Schema::dropIfExists('clientes');
    }
};
