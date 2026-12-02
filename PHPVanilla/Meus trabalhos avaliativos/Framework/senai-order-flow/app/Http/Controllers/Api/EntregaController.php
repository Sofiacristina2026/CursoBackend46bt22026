<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEntregaRequest;
use App\Http\Requests\UpdateEntregaRequest;
use App\Http\Resources\EntregaResource;
use App\Models\Entrega;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * SEMANA 19 — EntregaController (API RESTful para o App dos Motoristas).
 *
 * DIFERENÇA PARA OS CONTROLLERS WEB:
 *  - Nenhum return view(...) — a resposta é JSON (API Resource).
 *  - O cliente envia Accept: application/json, então erros 404/422
 *    voltam em JSON (nunca redirecionamento HTML).
 *  - Sem sessão/CSRF: rotas em routes/api.php rodam em modo stateless.
 *
 * Semântica HTTP respeitada:
 *   GET    /api/entregas      -> index()  -> 200 OK
 *   POST   /api/entregas      -> store()  -> 201 Created
 *   GET    /api/entregas/{id} -> show()   -> 200 OK
 *   PUT    /api/entregas/{id} -> update() -> 200 OK
 *   DELETE /api/entregas/{id} -> destroy()-> 204 No Content
 */
final class EntregaController extends Controller
{
    /**
     * Lista entregas paginadas (10 por página) já com Eager Loading
     * de pedido.cliente — evita o N+1 também na API.
     * Resposta: 200 OK com data, links e meta da paginação.
     */
    public function index(): AnonymousResourceCollection
    {
        $entregas = Entrega::with('pedido.cliente')   // eager loading aninhado
            ->orderByDesc('created_at')              // mais recentes primeiro
            ->paginate(10);                          // JSON paginado

        return EntregaResource::collection($entregas);
    }

    /**
     * Cria uma nova entrega a partir do JSON validado.
     * O Form Request garante: pedido_id existe, código único, motorista válido...
     * Resposta: 201 Created com o recurso recém-criado em "data".
     */
    public function store(StoreEntregaRequest $request): JsonResponse
    {
        // validated() = apenas campos aprovados pelas regras (anti Mass Assignment)
        $entrega = Entrega::create($request->validated());

        // Carrega o relacionamento para o JSON vir completo no mesmo request
        $entrega->load('pedido.cliente');

        return EntregaResource::make($entrega)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED); // HTTP 201 Created
    }

    /**
     * Detalhe de UMA entrega.
     * Route Model Binding: id inexistente => 404 Not Found (JSON).
     * Resposta: 200 OK.
     */
    public function show(Entrega $entrega): EntregaResource
    {
        $entrega->load('pedido.cliente');

        return EntregaResource::make($entrega);
    }

    /**
     * Atualização parcial/completa (PUT/PATCH).
     * Regras com "sometimes" permitem enviar só o campo que mudou.
     * Resposta: 200 OK com o recurso atualizado.
     */
    public function update(UpdateEntregaRequest $request, Entrega $entrega): EntregaResource
    {
        $entrega->update($request->validated());
        $entrega->load('pedido.cliente');

        return EntregaResource::make($entrega);
    }

    /**
     * Exclusão definitiva do recurso.
     * Resposta: 204 No Content (sucesso SEM corpo de resposta).
     */
    public function destroy(Entrega $entrega): Response
    {
        $entrega->delete();

        return response()->noContent(); // HTTP 204
    }
}
