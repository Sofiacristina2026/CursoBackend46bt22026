<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adiciona a coluna opcional de imagem na tabela equipamentos (Semana 18).
     */
    public function up(): void
    {
        Schema::table('equipamentos', function (Blueprint $table): void {
            // Caminho relativo da foto armazenada no disco público
            $table->string('imagem')->nullable()->after('status');
        });
    }

    /**
     * Remove a coluna imagem da tabela equipamentos (operação simétrica).
     */
    public function down(): void
    {
        Schema::table('equipamentos', function (Blueprint $table): void {
            $table->dropColumn('imagem');
        });
    }
};
