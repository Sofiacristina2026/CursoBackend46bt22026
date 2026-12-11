<?php

namespace App\Http\Controllers;

use App\Http\Requests\FinalizarCarrinhoRequest;
use App\Models\Agendamento;
use App\Models\Produto;
use App\Models\Recurso;
use App\Services\AgendamentoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CarrinhoController extends Controller
{
    public function __construct(private AgendamentoService $agendamentos) {}

    public function index(Request $request): View
    {
        $linhas = $this->linhas($request);
        return view('publico.carrinho', [
            'linhas' => $linhas,
            'total' => $linhas->sum(fn ($linha) => $linha['subtotal']),
            'cenarios' => Recurso::where('tipo', 'cenario')->where('disponivel', true)->orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'produto_id' => ['required', 'integer', Rule::exists('produtos', 'id')->where('status', 'ativo')],
            'quantidade' => ['required', 'integer', 'min:1', 'max:99'],
        ]);
        $produto = Produto::findOrFail($dados['produto_id']);
        $carrinho = $request->session()->get('carrinho', []);
        $quantidade = (int) ($carrinho[$produto->id] ?? 0) + (int) $dados['quantidade'];
        if ($produto->tipo === 'servico') {
            $quantidade = 1;
        }
        if ($quantidade > 99 || ($produto->estoque !== null && $quantidade > $produto->estoque)) {
            throw ValidationException::withMessages(['quantidade' => 'Quantidade maior que o estoque disponível.']);
        }
        $carrinho[$produto->id] = $quantidade;
        $request->session()->put('carrinho', $carrinho);
        return redirect()->route('carrinho.index')->with('success', 'Item adicionado ao carrinho.');
    }

    public function update(Request $request, Produto $produto): RedirectResponse
    {
        $dados = $request->validate(['quantidade' => ['required', 'integer', 'min:1', 'max:99']]);
        $carrinho = $request->session()->get('carrinho', []);
        abort_unless(isset($carrinho[$produto->id]), 404);
        $quantidade = $produto->tipo === 'servico' ? 1 : (int) $dados['quantidade'];
        if ($produto->estoque !== null && $quantidade > $produto->estoque) {
            throw ValidationException::withMessages(['quantidade' => 'Quantidade maior que o estoque disponível.']);
        }
        $carrinho[$produto->id] = $quantidade;
        $request->session()->put('carrinho', $carrinho);
        return back()->with('success', 'Carrinho atualizado.');
    }

    public function destroy(Request $request, Produto $produto): RedirectResponse
    {
        $carrinho = $request->session()->get('carrinho', []);
        unset($carrinho[$produto->id]);
        $request->session()->put('carrinho', $carrinho);
        return back()->with('success', 'Item removido.');
    }

    public function finalizar(FinalizarCarrinhoRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        $cliente = $request->user()->cliente;
        $linhas = $this->linhas($request);
        if ($linhas->isEmpty() || ! $linhas->contains(fn ($linha) => $linha['produto']->tipo === 'servico' && $linha['produto']->categoria === 'ensaio')) {
            throw ValidationException::withMessages(['carrinho' => 'Escolha pelo menos um ensaio antes de agendar.']);
        }
        $itens = $linhas->map(fn ($linha) => ['produto_id' => $linha['produto']->id, 'quantidade' => $linha['quantidade']])->all();
        $fim = $this->agendamentos->calcularHorarioFim($dados['horario_inicio'], $itens);
        if ($fim <= $dados['horario_inicio']) {
            throw ValidationException::withMessages(['horario_inicio' => 'Escolha um horário que termine no mesmo dia.']);
        }

        DB::transaction(function () use ($dados, $cliente, $itens, $fim) {
            Recurso::whereKey($dados['recurso_id'])->lockForUpdate()->firstOrFail();
            if ($this->agendamentos->conflito((int) $dados['recurso_id'], $dados['data'], $dados['horario_inicio'], $fim)) {
                throw ValidationException::withMessages(['horario_inicio' => 'Este cenário já está reservado nesse horário. Escolha outro horário ou cenário.']);
            }
            $mapa = $this->agendamentos->mapaItens($itens);
            $produtos = Produto::whereIn('id', array_keys($mapa))->lockForUpdate()->get()->keyBy('id');
            foreach ($mapa as $id => $quantidade) {
                $produto = $produtos->get($id);
                if (! $produto || $produto->status !== 'ativo' || ($produto->estoque !== null && $quantidade > $produto->estoque)) {
                    throw ValidationException::withMessages(['carrinho' => 'Um item ficou indisponível. Atualize o carrinho.']);
                }
            }
            $agendamento = Agendamento::create([
                'cliente_id' => $cliente->id,
                'recurso_id' => $dados['recurso_id'],
                'data' => $dados['data'],
                'horario_inicio' => $dados['horario_inicio'],
                'horario_fim' => $fim,
                'status' => 'pendente',
                'valor_desconto' => 0,
                'valor_total' => 0,
                'observacao' => $dados['observacao'] ?? null,
            ]);
            $this->agendamentos->sincronizarItens($agendamento, $itens, 0);
        });
        $request->session()->forget('carrinho');
        return redirect()->route('publico.sessoes')->with('success', 'Sessão solicitada com sucesso. Aguarde a confirmação do estúdio.');
    }

    public function sessoes(Request $request): View
    {
        abort_unless($request->user()->cliente, 403);
        return view('publico.sessoes', [
            'agendamentos' => Agendamento::with(['recurso:id,nome', 'produtos:id,nome'])
                ->where('cliente_id', $request->user()->cliente->id)
                ->orderByDesc('data')->paginate(10),
        ]);
    }

    private function linhas(Request $request)
    {
        $carrinho = $request->session()->get('carrinho', []);
        return Produto::ativos()->whereIn('id', array_keys($carrinho))->get()
            ->map(fn (Produto $produto) => [
                'produto' => $produto,
                'quantidade' => (int) $carrinho[$produto->id],
                'subtotal' => (float) $produto->preco * (int) $carrinho[$produto->id],
            ]);
    }
}
