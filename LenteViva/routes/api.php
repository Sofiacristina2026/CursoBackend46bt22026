<?php

use App\Http\Controllers\Api\AgendamentoController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\ProdutoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API RESTful - Laravel Sanctum (Bearer Token)
|--------------------------------------------------------------------------
| Todas as rotas de dados exigem autenticação via auth:sanctum.
| Os nomes das rotas recebem o prefixo "api." para não colidir com as rotas web.
*/

Route::name('api.')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::middleware(['auth:sanctum', 'staff'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/user', [AuthController::class, 'me'])->name('user');

        // Pilar 1 - Clientes (entidade principal)
        Route::apiResource('clientes', ClienteController::class);

        // Pilar 2 - Produtos e Serviços
        Route::apiResource('produtos', ProdutoController::class);

        // Pilar 3 - Agendamentos
        Route::apiResource('agendamentos', AgendamentoController::class);
        Route::patch('/agendamentos/{agendamento}/status', [AgendamentoController::class, 'alterarStatus'])
            ->name('agendamentos.status');
    });
});
