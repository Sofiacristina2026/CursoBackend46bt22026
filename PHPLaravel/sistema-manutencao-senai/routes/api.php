<?php

declare(strict_types=1);

use App\Http\Controllers\Api\OrdemServicoApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rota padrão de usuário autenticado via Sanctum
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Endpoints RESTful da API de Ordens de Serviço (/api/ordens) com prefixo de nome api. para evitar conflito com web.php
Route::apiResource('ordens', OrdemServicoApiController::class)
    ->parameters(['ordens' => 'ordem'])
    ->names('api.ordens');
