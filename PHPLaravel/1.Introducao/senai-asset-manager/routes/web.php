<?php
declare(strict_types=1);

use App\Http\Controllers\AtivoController;
use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;

// Painel principal de ativos industriais.
Route::get("/", [AtivoController::class, "index"])
    ->name("ativos.index");

// Rota para consultar o status do sistema.
Route::get("/status", [AtivoController::class, "status"])
    ->name("ativos.status");

// Filtro de clientes por setor.
Route::get("/clientes/setor/{setor?}", [ClienteController::class, "filtrarPorSetor"])
    ->name("clientes.setor")
    ->whereAlphaNumeric("setor");

// Rotas CRUD de clientes.
Route::resource("clientes", ClienteController::class)
    ->whereNumber("cliente");
