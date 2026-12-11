<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAgendamentoRequest;
use App\Http\Requests\UpdateAgendamentoRequest;
use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Recurso;
use App\Services\AgendamentoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Pilar 3 - Agendamento de sessões fotográficas:
 * criação, visualização, edição de status e cancelamento,
 * com cálculo automático do valor total e bloqueio de conflito de horário.
 */
class AgendamentoController extends Controller
{
    public function __construct(private AgendamentoService $service)
    {
    }

    /**
     * Listagem com filtro por status, data, cliente e busca no nome do cliente.
     */
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'status' => ['nullable', 'string'],
            'data' => ['nullable', 'date'],
            'busca' => ['nullable', 'string', 'max:100'],
        ], [], ['status' => 'status', 'data' => 'data', 'busca' => 'busca']);

        $agendamentos = Agendamento::query()
            ->with(['cliente:id,nome,email', 'recurso:id,nome,tipo', 'produtos:id,nome,preco'])
            ->when($filtros['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filtros['data'] ?? null, fn ($query, $data) => $query->whereDate('data', $data))
            ->when($filtros['busca'] ?? null, function ($query, $busca) {
                $termo = '%'.mb_strtolower(trim($busca)).'%';
                $query->whereHas('cliente', fn ($sub) => $sub->whereRaw('lower(nome) like ?', [$termo]));
            })
            ->orderByDesc('data')
            ->orderBy('horario_inicio')
            ->paginate(10)
            ->withQueryString();

        return view('agendamentos.index', [
            'agendamentos' => $agendamentos,
            'statusList' => Agendamento::STATUS,
            'filtros' => $filtros,
        ]);
    }

    public function create(Request $request): View
    {
        return view('agendamentos.form', array_merge(
            $this->dadosDoFormulario(),
            [
                'agendamento' => new Agendamento(),
                'clientePreSelecionado' => (int) $request->query('cliente_id', 0),
            ]
        ));
    }

    public function store(StoreAgendamentoRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        $itens = $dados['itens'];
        $desconto = (float) ($dados['valor_desconto'] ?? 0);

        $agendamento = DB::transaction(function () use ($dados, $itens, $desconto) {
            $agendamento = Agendamento::create([
                'cliente_id' => $dados['cliente_id'],
                'recurso_id' => $dados['recurso_id'],
                'data' => $dados['data'],
                'horario_inicio' => $dados['horario_inicio'],
                'horario_fim' => $this->service->calcularHorarioFim($dados['horario_inicio'], $itens),
                'status' => $dados['status'],
                'valor_desconto' => $desconto,
                'valor_total' => 0,
                'observacao' => $dados['observacao'] ?? null,
            ]);

            return $this->service->sincronizarItens($agendamento, $itens, $desconto);
        });

        return redirect()
            ->route('agendamentos.show', $agendamento)
            ->with('success', sprintf(
                'Agendamento criado com sucesso! Valor do pacote: R$ %s.',
                number_format($agendamento->valor_total, 2, ',', '.')
            ));
    }

    /**
     * Eager loading completo: cliente, recurso e itens contratados.
     */
    public function show(Agendamento $agendamento): View
    {
        $agendamento->load(['cliente', 'recurso', 'produtos']);

        return view('agendamentos.show', [
            'agendamento' => $agendamento,
            'statusList' => Agendamento::STATUS,
        ]);
    }

    public function edit(Agendamento $agendamento): View
    {
        $agendamento->load('produtos');

        return view('agendamentos.form', array_merge(
            $this->dadosDoFormulario(),
            [
                'agendamento' => $agendamento,
                'clientePreSelecionado' => (int) $agendamento->cliente_id,
                'itensSelecionados' => $agendamento->produtos
                    ->mapWithKeys(fn ($produto) => [$produto->id => $produto->pivot->quantidade]),
            ]
        ));
    }

    public function update(UpdateAgendamentoRequest $request, Agendamento $agendamento): RedirectResponse
    {
        $dados = $request->validated();
        $itens = $dados['itens'];
        $desconto = (float) ($dados['valor_desconto'] ?? 0);

        DB::transaction(function () use ($agendamento, $dados, $itens, $desconto) {
            $agendamento->update([
                'cliente_id' => $dados['cliente_id'],
                'recurso_id' => $dados['recurso_id'],
                'data' => $dados['data'],
                'horario_inicio' => $dados['horario_inicio'],
                'horario_fim' => $this->service->calcularHorarioFim($dados['horario_inicio'], $itens),
                'status' => $dados['status'],
                'observacao' => $dados['observacao'] ?? null,
            ]);

            $this->service->sincronizarItens($agendamento, $itens, $desconto);
        });

        return redirect()
            ->route('agendamentos.show', $agendamento)
            ->with('success', sprintf(
                'Agendamento atualizado! Valor do pacote: R$ %s.',
                number_format($agendamento->fresh()->valor_total, 2, ',', '.')
            ));
    }

    /**
     * Cancelamento da sessão: o registro é mantido com status "cancelado"
     * para preservar o histórico (não é exclusão física).
     */
    public function destroy(Agendamento $agendamento): RedirectResponse
    {
        if ($agendamento->cancelado()) {
            return back()->with('error', 'Este agendamento já está cancelado.');
        }

        $agendamento->update(['status' => 'cancelado']);

        return redirect()
            ->route('agendamentos.index')
            ->with('success', 'Agendamento cancelado. O horário voltou a ficar disponível.');
    }

    /**
     * Atalho para alterar apenas o status (pendente/confirmado/concluído).
     */
    public function alterarStatus(Request $request, Agendamento $agendamento): RedirectResponse
    {
        $dados = $request->validate(
            ['status' => ['required', 'in:pendente,confirmado,concluido,cancelado']],
            ['status.in' => 'Status inválido para o agendamento.'],
            ['status' => 'status']
        );

        $agendamento->update($dados);

        return back()->with('success', "Status alterado para \"{$agendamento->statusFormatado()}\".");
    }

    /**
     * Dados compartilhados pelos formulários de criação e edição.
     * Eager loading dos itens ativos e ordenação (evita N+1 no catálogo).
     */
    private function dadosDoFormulario(): array
    {
        return [
            'statusList' => Agendamento::STATUS,
            'clientes' => Cliente::query()->orderBy('nome')->get(['id', 'nome', 'email']),
            'recursos' => Recurso::query()->where('disponivel', true)->orderBy('nome')->get(),
            'produtosAtivos' => Produto::query()
                ->ativos()
                ->orderBy('categoria')
                ->orderBy('nome')
                ->get(),
            'itensSelecionados' => collect(),
        ];
    }
}
