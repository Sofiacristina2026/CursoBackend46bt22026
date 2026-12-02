<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * SEMANA 18 — ProdutoController (Cadastro e Edição SEGUROS de produtos).
 *
 * Segurança em 3 frentes:
 *  1) CSRF      -> toda rota mutante passa pelo middleware ValidateCsrfToken
 *                  (o @csrf nos forms garante o token; sem ele = 419).
 *  2) Validação -> a validação REAL acontece no Back-End via Form Requests
 *                  (StoreProdutoRequest / UpdateProdutoRequest), nunca só no HTML.
 *  3) Mass Assignment -> usamos $request->validated() e NUNCA $request->all(),
 *                  evitando que atacantes injetem colunas extras no banco.
 */
final class ProdutoController extends Controller
{
    /**
     * Lista produtos do catálogo (com o nome da categoria — Eager Loading).
     * paginate(12) fatia a consulta no banco (12 por página), não na memória PHP.
     */
    public function index(): View
    {
        $produtos = Produto::with('categoria')            // evita N+1 na categoria
            ->orderByDesc('created_at')                   // novos primeiro
            ->paginate(12);                               // paginação server-side

        return view('produtos.index', compact('produtos'));
    }

    /**
     * Exibe o formulário de cadastro já com a lista de categorias
     * para o <select> (consulta leve, ordenada no banco).
     */
    public function create(): View
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('produtos.create', compact('categorias'));
    }

    /**
     * Recebe o POST do formulário e grava o produto.
     *
     * O type-hint "StoreProdutoRequest" faz o Laravel rodar ANTES do método:
     *   authorize() -> rules() -> messages()
     * Se a validação falhar, o usuário é redirecionado de volta com os erros
     * e os dados digitados preservados (old()).
     *
     * $request->validated() devolve SOMENTE os campos que passaram nas regras.
     */
    public function store(StoreProdutoRequest $request): RedirectResponse
    {
        // SEGURO: só os campos validados chegam ao create()
        $dados = $request->validated();

        // Upload seguro: o arquivo vai para storage/app/public/produtos
        // e gravamos apenas o caminho relativo na coluna "imagem".
        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')->store('produtos', 'public');
        }

        Produto::create($dados);

        // redirect()->with() guarda uma flash message para a próxima requisição
        return redirect()->route('produtos.index')
            ->with('sucesso', 'Produto cadastrado com segurança!');
    }

    /**
     * Exibe o formulário de edição já preenchido (route model binding).
     * "Produto $produto" = o Laravel busca pelo id da URL automaticamente
     * e devolve 404 se não existir.
     */
    public function edit(Produto $produto): View
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('produtos.edit', compact('produto', 'categorias'));
    }

    /**
     * Atualiza o produto existente.
     *
     * Atenção ao unique na EDIÇÃO: a regra usa
     *   Rule::unique('produtos', 'sku')->ignore($produto)
     * para ignorar o PRÓPRIO registro atual — sem isso, manter o mesmo SKU
     * faria a validação falhar dizendo que o SKU "já existe".
     */
    public function update(UpdateProdutoRequest $request, Produto $produto): RedirectResponse
    {
        $dados = $request->validated();

        // Se enviou foto nova: apaga a antiga do disco e grava a nova
        if ($request->hasFile('imagem')) {
            if ($produto->imagem) {
                Storage::disk('public')->delete($produto->imagem);
            }
            $dados['imagem'] = $request->file('imagem')->store('produtos', 'public');
        }

        $produto->update($dados); // update massivo restrito aos campos validados

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Produto atualizado com sucesso!');
    }
}
