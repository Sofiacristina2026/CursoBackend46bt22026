<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SEMANA 17 — Tabela de Categorias de Insumos Industriais.
 *
 * Relação 1:N com produtos (uma categoria possui muitos produtos).
 * O slug é uma versão do nome em URL amigável (ex.: "usinagem-precisao")
 * e também é único, permitindo buscas amigáveis no futuro.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();

            // Nome exibido no catálogo (ex.: "Usinagem de Precisão")
            $table->string('nome', 60)->unique();

            // Versão em minúsculas/hífens para uso em URLs (SEO-friendly)
            $table->string('slug', 80)->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
