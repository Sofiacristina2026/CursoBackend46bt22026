<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrdemServicoRequest;
use App\Http\Requests\UpdateOrdemServicoRequest;
use App\Http\Resources\OrdemServicoResource;
use App\Models\OrdemServico;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

/**
 * Controller da API RESTful de Ordens de Serviço (Semana 19).
 */
final class OrdemServicoApiController extends Controller
{
    /**
     * Lista ordens paginadas em JSON com Eager Loading (sem problema N+1).
     */
    public function index(): AnonymousResourceCollection
    {
        $ordens = OrdemServico::with(['equipamento.fichaTecnica', 'pecas'])
            ->recentes()
            ->paginate(10);

        return OrdemServicoResource::collection($ordens);
    }

    /**
     * Cria uma nova ordem de serviço via JSON e retorna status HTTP 201 Created.
     */
    public function store(StoreOrdemServicoRequest $request): JsonResponse
    {
        $dados = $request->validated();
        $dados['codigo'] = 'OS-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));
        $dados['data_abertura'] = now()->toDateString();
        $dados['status'] = $dados['status'] ?? 'ABERTA';

        $ordem = OrdemServico::create($dados);
        $ordem->load(['equipamento.fichaTecnica', 'pecas']);

        return OrdemServicoResource::make($ordem)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Exibe os detalhes de uma ordem específica em JSON (200 OK ou 404 automático).
     */
    public function show(OrdemServico $ordem): OrdemServicoResource
    {
        $ordem->load(['equipamento.fichaTecnica', 'pecas']);

        return OrdemServicoResource::make($ordem);
    }

    /**
     * Atualiza uma ordem existente via PUT/PATCH e retorna o recurso transformado.
     */
    public function update(UpdateOrdemServicoRequest $request, OrdemServico $ordem): OrdemServicoResource
    {
        $ordem->update($request->validated());
        $ordem->load(['equipamento.fichaTecnica', 'pecas']);

        return OrdemServicoResource::make($ordem);
    }

    /**
     * Remove a ordem de serviço e retorna status HTTP 204 No Content.
     */
    public function destroy(OrdemServico $ordem): Response
    {
        $ordem->delete();

        return response()->noContent();
    }
}
