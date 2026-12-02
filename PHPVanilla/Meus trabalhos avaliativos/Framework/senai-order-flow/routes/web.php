<?php

declare(strict_types=1);

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SEMANA 17/18 — ROTAS WEB DO SENAI ORDER FLOW
|--------------------------------------------------------------------------
| Todas as rotas aqui rodam sob o grupo de middleware "web", o que garante:
|   - sessão ativa
|   - COOKIES
|   - PROTEÇÃO CSRF (middleware ValidateCsrfToken) nos métodos POST/PUT/DELETE
| Um POST sem token válido => HTTP 419 Page Expired.
*/

// Raiz redireciona para a listagem de pedidos
Route::redirect('/', '/pedidos');

/*
| SEMANA 17 — Pedidos B2B (Eager Loading / Zero N+1)
| prefix('pedidos') -> URLs ficam /pedidos e /pedidos/{numero}
| name('pedidos.')  -> nomes de rota: pedidos.index e pedidos.show
*/
Route::prefix('pedidos')->name('pedidos.')->group(function () {
    // GET /pedidos -> listagem paginada com with() + withCount()
    Route::get('/', [PedidoController::class, 'index'])->name('index');

    // GET /pedidos/PED-2026-001 -> ficha com dados do pivô (N:N)
    Route::get('/{numero}', [PedidoController::class, 'show'])->name('show');
});

/*
| SEMANA 17 — Clientes e Perfis Financeiros (relação 1:1)
*/
Route::prefix('clientes')->name('clientes.')->group(function () {
    // GET /clientes -> carteira com perfilFinanceiro e pedidos_count
    Route::get('/', [ClienteController::class, 'index'])->name('index');
});

/*
| SEMANA 18 — Produtos (validação com Form Requests + CSRF)
| Route::resource gera o CRUD completo automaticamente:
|   GET    /produtos          -> index
|   GET    /produtos/create   -> create  (form de cadastro)
|   POST   /produtos          -> store   (recebe @csrf)
|   GET    /produtos/{id}/edit-> edit    (form de edição)
|   PUT    /produtos/{id}     -> update  (@csrf + @method('PUT'))
| ->except(['show', 'destroy']) remove as rotas que a atividade não exige.
*/
Route::resource('produtos', ProdutoController::class)->except(['show', 'destroy']);
