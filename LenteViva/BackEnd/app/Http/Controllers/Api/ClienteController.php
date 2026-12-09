<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * API RESTful - Pilar 1: Clientes (entidade principal).
 */
class ClienteController extends Controller
{
    /**
     * GET /api/clientes - listagem paginada com busca por nome/e-mail/telefone.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $clientes = Cliente::query()
            ->withCount('agendamentos')
            ->when($request->query('busca'), function ($query, $busca) {
                $busca = trim((string) $busca);
                $termo = '%'.mb_strtolower($busca).'%';
                $digitos = preg_replace('/\D/', '', $busca);

                $query->where(function ($sub) use ($termo, $digitos) {
                    $sub->whereRaw('lower(nome) like ?', [$termo])
                        ->orWhereRaw('lower(email) like ?', [$termo]);

                    if ($digitos !== '') {
                        $sub->orWhereRaw(
                            'replace(replace(replace(telefone, \'(\', \'\'), \')\', \'\'), \'-\', \'\') like ?',
                            ['%'.$digitos.'%']
                        );
                    }
                });
            })
            ->when($request->query('tipo_ensaio'), fn ($q, $tipo) => $q->where('tipo_ensaio_preferido', $tipo))
            ->orderBy('nome')
            ->paginate((int) $request->query('per_page', 15))
            ->withQueryString();

        return ClienteResource::collection($clientes);
    }

    /**
     * POST /api/clientes - criação (201).
     */
    public function store(StoreClienteRequest $request): JsonResponse
    {
        $cliente = Cliente::create($request->validated());

        return (new ClienteResource($cliente))->response()->setStatusCode(201);
    }

    /**
     * GET /api/clientes/{cliente}
     */
    public function show(Cliente $cliente): ClienteResource
    {
        $cliente->load('agendamentos:id,cliente_id,data,status,valor_total');

        return new ClienteResource($cliente);
    }

    /**
     * PUT /api/clientes/{cliente}
     */
    public function update(UpdateClienteRequest $request, Cliente $cliente): ClienteResource
    {
        $cliente->update($request->validated());

        return new ClienteResource($cliente->fresh());
    }

    /**
     * DELETE /api/clientes/{cliente} - 204 sem conteúdo.
     */
    public function destroy(Cliente $cliente): Response
    {
        if ($cliente->agendamentos()->exists()) {
            abort(response()->json([
                'message' => 'Não é possível excluir: o cliente possui agendamentos vinculados.',
            ], 409));
        }

        $cliente->delete();

        return response()->noContent();
    }
}
