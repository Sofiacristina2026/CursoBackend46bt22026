<?php

declare(strict_types=1);

use App\Http\Controllers\Api\EntregaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SEMANA 19 — ROTAS DA API RESTFUL (SENAI Order Flow)
|--------------------------------------------------------------------------
| Ativadas com: php artisan install:api
|
| Características das rotas de API:
|   - PREFIXO automático "/api" (URLs viram /api/entregas...)
|   - MODO STATELESS: sem sessão e SEM verificação de CSRF de formulário
|     (o CSRF só protege formulários web; APIs usam tokens — Sanctum, Semana 20)
|   - O cliente deve enviar o header: Accept: application/json
|     para que erros 404/422 voltem em JSON (nunca redirecionamento HTML)
|
| Route::apiResource gera APENAS as rotas RESTful sem HTML:
|   GET    /api/entregas        -> index   (200 OK)
|   POST   /api/entregas        -> store   (201 Created)
|   GET    /api/entregas/{id}   -> show    (200 OK)
|   PUT    /api/entregas/{id}   -> update  (200 OK)
|   DELETE /api/entregas/{id}   -> destroy (204 No Content)
| (falta create/edit porque não há telas HTML na API)
|--------------------------------------------------------------------------
*/

Route::apiResource('entregas', EntregaController::class);
