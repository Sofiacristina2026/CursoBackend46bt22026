<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use App\Http\Resources\ProdutoResource;
use App\Models\Produto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * API RESTful - Pilar 2: catálogo de Produtos e Serviços.
 */
class ProdutoController extends Controller
{
    /**
     * GET /api/produtos - filtros por tipo, categoria, status, busca e ordenação por preço.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $ordenacoes = [
            'preco_asc' => ['preco', 'asc'],
            'preco_desc' => ['preco', 'desc'],
            'nome_asc' => ['nome', 'asc'],
            'nome_desc' => ['nome', 'desc'],
        ];

        [$coluna, $direcao] = $ordenacoes[$request->query('ordenar', 'nome_asc')] ?? ['nome', 'asc'];

        $produtos = Produto::query()
            ->when($request->query('tipo'), fn ($q, $tipo) => $q->where('tipo', $tipo))
            ->when($request->query('categoria'), fn ($q, $cat) => $q->where('categoria', $cat))
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('busca'), function ($q, $busca) {
                $termo = '%'.mb_strtolower(trim((string) $busca)).'%';
                $q->where(fn ($sub) => $sub
                    ->whereRaw('lower(nome) like ?', [$termo])
                    ->orWhereRaw('lower(descricao) like ?', [$termo]));
            })
            ->orderBy($coluna, $direcao)
            ->paginate((int) $request->query('per_page', 15))
            ->withQueryString();

        return ProdutoResource::collection($produtos);
    }

    /**
     * POST /api/produtos - criação (201).
     */
    public function store(StoreProdutoRequest $request): JsonResponse
    {
        $produto = Produto::create($request->validated());

        return (new ProdutoResource($produto))->response()->setStatusCode(201);
    }

    /**
     * GET /api/produtos/{produto}
     */
    public function show(Produto $produto): ProdutoResource
    {
        return new ProdutoResource($produto);
    }

    /**
     * PUT /api/produtos/{produto}
     */
    public function update(UpdateProdutoRequest $request, Produto $produto): ProdutoResource
    {
        $produto->update($request->validated());

        return new ProdutoResource($produto->fresh());
    }

    /**
     * DELETE /api/produtos/{produto} - 204 sem conteúdo.
     */
    public function destroy(Produto $produto): Response
    {
        if ($produto->agendamentos()->exists()) {
            abort(response()->json([
                'message' => 'Não é possível excluir: o item está vinculado a agendamentos. Use o status "inativo".',
            ], 409));
        }

        $produto->delete();

        return response()->noContent();
    }
}
