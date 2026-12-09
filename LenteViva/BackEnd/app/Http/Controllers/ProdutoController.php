<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pilar 2 - CRUD completo do catálogo de Produtos e Serviços.
 */
class ProdutoController extends Controller
{
    /**
     * Catálogo visual com filtros por tipo/categoria/status e ordenação por preço.
     */
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'busca' => ['nullable', 'string', 'max:100'],
            'tipo' => ['nullable', 'string'],
            'categoria' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
            'ordenar' => ['nullable', 'string'],
        ], [], [
            'busca' => 'busca',
            'tipo' => 'tipo',
            'categoria' => 'categoria',
            'status' => 'status',
            'ordenar' => 'ordenação',
        ]);

        $ordenacoes = [
            'preco_asc' => ['preco', 'asc'],
            'preco_desc' => ['preco', 'desc'],
            'nome_asc' => ['nome', 'asc'],
            'nome_desc' => ['nome', 'desc'],
        ];

        [$coluna, $direcao] = $ordenacoes[$filtros['ordenar'] ?? 'nome_asc'] ?? ['nome', 'asc'];

        $produtos = Produto::query()
            ->when($filtros['busca'] ?? null, function ($query, $busca) {
                $termo = '%'.mb_strtolower(trim($busca)).'%';
                $query->where(fn ($sub) => $sub
                    ->whereRaw('lower(nome) like ?', [$termo])
                    ->orWhereRaw('lower(descricao) like ?', [$termo]));
            })
            ->when($filtros['tipo'] ?? null, fn ($query, $tipo) => $query->where('tipo', $tipo))
            ->when($filtros['categoria'] ?? null, fn ($query, $cat) => $query->where('categoria', $cat))
            ->when($filtros['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->orderBy($coluna, $direcao)
            ->paginate(12)
            ->withQueryString();

        return view('produtos.index', [
            'produtos' => $produtos,
            'tipos' => Produto::TIPOS,
            'categorias' => Produto::CATEGORIAS,
            'status' => Produto::STATUS,
            'filtros' => $filtros,
        ]);
    }

    public function create(): View
    {
        return view('produtos.form', [
            'produto' => new Produto(),
            'tipos' => Produto::TIPOS,
            'categorias' => Produto::CATEGORIAS,
            'status' => Produto::STATUS,
        ]);
    }

    public function store(StoreProdutoRequest $request): RedirectResponse
    {
        $produto = Produto::create($request->validated());

        return redirect()
            ->route('produtos.show', $produto)
            ->with('success', "Item \"{$produto->nome}\" adicionado ao catálogo.");
    }

    /**
     * Eager loading dos agendamentos que usam o item (evita N+1).
     */
    public function show(Produto $produto): View
    {
        $produto->load([
            'agendamentos' => fn ($query) => $query
                ->with(['cliente:id,nome', 'recurso:id,nome'])
                ->orderByDesc('data')
                ->orderByDesc('horario_inicio'),
        ]);

        return view('produtos.show', [
            'produto' => $produto,
            'tipos' => Produto::TIPOS,
            'categorias' => Produto::CATEGORIAS,
            'status' => Produto::STATUS,
        ]);
    }

    public function edit(Produto $produto): View
    {
        return view('produtos.form', [
            'produto' => $produto,
            'tipos' => Produto::TIPOS,
            'categorias' => Produto::CATEGORIAS,
            'status' => Produto::STATUS,
        ]);
    }

    public function update(UpdateProdutoRequest $request, Produto $produto): RedirectResponse
    {
        $produto->update($request->validated());

        return redirect()
            ->route('produtos.show', $produto)
            ->with('success', "Item \"{$produto->nome}\" atualizado com sucesso.");
    }

    public function destroy(Produto $produto): RedirectResponse
    {
        if ($produto->agendamentos()->exists()) {
            return back()->with('error', 'Não é possível excluir: o item está vinculado a agendamentos. Mude o status para "inativo".');
        }

        $nome = $produto->nome;
        $produto->delete();

        return redirect()
            ->route('produtos.index')
            ->with('success', "Item \"{$nome}\" excluído do catálogo.");
    }
}
