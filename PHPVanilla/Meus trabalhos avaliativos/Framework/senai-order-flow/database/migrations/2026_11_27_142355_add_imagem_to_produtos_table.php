<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SEMANA 18 — Adiciona a coluna "imagem" à tabela produtos (upload de foto).
 *
 * ->nullable(): a foto é OPCIONAL (produtos sem foto continuam válidos).
 * O valor gravado aqui é o CAMINHO RELATIVO dentro do disco público,
 * ex.: "produtos/abc123.jpg" (gerado por ->store('produtos', 'public')).
 * A URL pública é montada com Storage::url($produto->imagem).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produtos', function (Blueprint $table): void {
            // Coluna opcional inserida logo após o estoque
            $table->string('imagem')->nullable()->after('estoque');
        });
    }

    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table): void {
            // Reverte a alteração removendo a coluna
            $table->dropColumn('imagem');
        });
    }
};
