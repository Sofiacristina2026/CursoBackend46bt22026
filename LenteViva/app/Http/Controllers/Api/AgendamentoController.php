<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAgendamentoRequest;
use App\Http\Requests\UpdateAgendamentoRequest;
use App\Http\Resources\AgendamentoResource;
use App\Models\Agendamento;
use App\Services\AgendamentoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

/**
 * API RESTful - Pilar 3: Agendamentos de sessões fotográficas.
 * Aplica as mesmas regras de negócio da web: data não retroativa,
 * conflito de horário por recurso e cálculo automático do valor total.
 */
class AgendamentoController extends Controller
{
    public function __construct(private AgendamentoService $service)
    {
    }

    /**
     * GET /api/agendamentos - filtros por status, data e cliente.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $agendamentos = Agendamento::query()
            ->with(['cliente:id,nome,email,telefone,tipo_ensaio_preferido', 'recurso:id,nome,tipo,disponivel', 'produtos:id,nome,preco'])
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('data'), fn ($q, $data) => $q->whereDate('data', $data))
            ->when($request->query('cliente_id'), fn ($q, $id) => $q->where('cliente_id', (int) $id))
            ->orderByDesc('data')
            ->orderBy('horario_inicio')
            ->paginate((int) $request->query('per_page', 15))
            ->withQueryString();

        return AgendamentoResource::collection($agendamentos);
    }

    /**
     * POST /api/agendamentos - criação (201) com cálculo do total.
     */
    public function store(StoreAgendamentoRequest $request): JsonResponse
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

        return (new AgendamentoResource($agendamento->load(['cliente', 'recurso', 'produtos'])))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET /api/agendamentos/{agendamento}
     */
    public function show(Agendamento $agendamento): AgendamentoResource
    {
        $agendamento->load(['cliente', 'recurso', 'produtos']);

        return new AgendamentoResource($agendamento);
    }

    /**
     * PUT /api/agendamentos/{agendamento}
     */
    public function update(UpdateAgendamentoRequest $request, Agendamento $agendamento): AgendamentoResource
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

        return new AgendamentoResource($agendamento->fresh(['cliente', 'recurso', 'produtos']));
    }

    /**
     * PATCH /api/agendamentos/{agendamento}/status - alteração rápida de status.
     */
    public function alterarStatus(Request $request, Agendamento $agendamento): JsonResponse
    {
        $dados = $request->validate(
            ['status' => ['required', 'in:pendente,confirmado,concluido,cancelado']],
            ['status.in' => 'Status inválido para o agendamento.'],
            ['status' => 'status']
        );

        $agendamento->update($dados);

        return response()->json([
            'message' => "Status alterado para \"{$agendamento->statusFormatado()}\".",
            'agendamento' => new AgendamentoResource($agendamento->fresh(['cliente', 'recurso', 'produtos'])),
        ], 200);
    }

    /**
     * DELETE /api/agendamentos/{agendamento} - cancela a sessão (mantém o histórico).
     */
    public function destroy(Agendamento $agendamento): JsonResponse
    {
        if ($agendamento->cancelado()) {
            return response()->json(['message' => 'Este agendamento já está cancelado.'], 409);
        }

        $agendamento->update(['status' => 'cancelado']);

        return response()->json([
            'message' => 'Agendamento cancelado. O horário voltou a ficar disponível.',
            'agendamento' => new AgendamentoResource($agendamento->fresh(['cliente', 'recurso', 'produtos'])),
        ], 200);
    }
}
