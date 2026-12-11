<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\PublicoController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\AcessoController;
use App\Http\Controllers\CarrinhoController;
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

Route::middleware('guest')->group(function () {
    Route::get('/cadastro', [PublicoController::class, 'cadastro'])->name('publico.cadastro');
    Route::post('/cadastro', [PublicoController::class, 'salvar'])->name('publico.salvar');
});
Route::middleware('auth')->group(function () {
    Route::get('/catalogo', [PublicoController::class, 'catalogo'])->name('publico.catalogo');
    Route::get('/desenvolvedoras', [PublicoController::class, 'desenvolvedoras'])->name('publico.desenvolvedoras');
    Route::get('/carrinho', [CarrinhoController::class, 'index'])->name('carrinho.index');
    Route::post('/carrinho', [CarrinhoController::class, 'store'])->name('carrinho.store');
    Route::patch('/carrinho/{produto}', [CarrinhoController::class, 'update'])->name('carrinho.update');
    Route::delete('/carrinho/{produto}', [CarrinhoController::class, 'destroy'])->name('carrinho.destroy');
    Route::post('/carrinho/finalizar', [CarrinhoController::class, 'finalizar'])->name('carrinho.finalizar');
    Route::get('/minhas-sessoes', [CarrinhoController::class, 'sessoes'])->name('publico.sessoes');
});
Route::get('/', [PublicoController::class, 'inicio'])->name('publico.inicio');

Route::middleware(['auth', 'staff'])->group(function () {
    Route::get('/painel', [HomeController::class, 'index'])->name('home');

    // Pilar 1 - CRUD da entidade principal
    Route::resource('clientes', ClienteController::class);

    // Pilar 2 - CRUD de Produtos e Serviços
    Route::resource('produtos', ProdutoController::class);

    // Pilar 3 - Agendamentos (CRUD + cancelamento + alteração de status)
    Route::resource('agendamentos', AgendamentoController::class);
    Route::patch('agendamentos/{agendamento}/status', [AgendamentoController::class, 'alterarStatus'])
        ->name('agendamentos.status');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('usuarios', UsuarioController::class)->except(['show']);
        Route::get('acessos', [AcessoController::class, 'index'])->name('acessos.index');
    });
});
