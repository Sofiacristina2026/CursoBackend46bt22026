<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistroRequest;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicoController extends Controller
{
    public function inicio(): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('publico.cadastro');
        }
        return view('publico.inicio');
    }

    public function cadastro(): View
    {
        return view('publico.cadastro', ['tipos' => Cliente::TIPOS_ENSAIO]);
    }

    public function salvar(RegistroRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        $user = DB::transaction(function () use ($dados) {
            $user = User::create([
                'name' => $dados['nome'],
                'email' => $dados['email'],
                'password' => $dados['password'],
                'role' => 'cliente',
            ]);
            $cliente = $user->cliente()->create(collect($dados)->except(['password', 'password_confirmation'])->all());
            return $user;
        });
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('publico.inicio')->with('success', 'Conta criada. Bem-vindo(a) ao Lente Viva!');
    }

    public function catalogo(Request $request): View
    {
        $filtros = $request->validate([
            'busca' => ['nullable', 'string', 'max:100'],
            'tipo' => ['nullable', 'in:produto,servico'],
            'categoria' => ['nullable', 'in:ensaio,album,foto_impressa,acessorio,pacote'],
            'ordem' => ['nullable', 'in:preco_asc,preco_desc,nome'],
        ]);
        $ordem = $filtros['ordem'] ?? 'nome';
        $produtos = Produto::ativos()
            ->when($filtros['busca'] ?? null, function ($q, $busca) {
                $q->whereRaw('lower(nome) like ?', ['%'.mb_strtolower(trim($busca)).'%']);
            })
            ->when($filtros['tipo'] ?? null, fn ($q, $tipo) => $q->where('tipo', $tipo))
            ->when($filtros['categoria'] ?? null, fn ($q, $categoria) => $q->where('categoria', $categoria))
            ->orderBy($ordem === 'nome' ? 'nome' : 'preco', $ordem === 'preco_desc' ? 'desc' : 'asc')
            ->paginate(12)->withQueryString();
        return view('publico.catalogo', [
            'produtos' => $produtos,
            'categorias' => Produto::CATEGORIAS,
            'filtros' => $filtros,
        ]);
    }

    public function desenvolvedoras(): View
    {
        return view('publico.desenvolvedoras', ['desenvolvedoras' => config('desenvolvedoras')]);
    }
}
