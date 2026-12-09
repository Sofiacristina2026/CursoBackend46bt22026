<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas da aplicação web (Blade)
|--------------------------------------------------------------------------
| Todas as rotas administrativas ficam protegidas pelo middleware "auth".
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Pilar 1 - CRUD da entidade principal
    Route::resource('clientes', ClienteController::class);

    // Pilar 2 - CRUD de Produtos e Serviços
    Route::resource('produtos', ProdutoController::class);

    // Pilar 3 - Agendamentos (CRUD + cancelamento + alteração de status)
    Route::resource('agendamentos', AgendamentoController::class);
    Route::patch('agendamentos/{agendamento}/status', [AgendamentoController::class, 'alterarStatus'])
        ->name('agendamentos.status');
});
