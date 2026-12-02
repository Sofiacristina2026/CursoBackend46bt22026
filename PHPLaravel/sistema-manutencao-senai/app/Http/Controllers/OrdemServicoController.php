<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrdemServicoRequest;
use App\Http\Requests\UpdateOrdemServicoRequest;
use App\Models\Equipamento;
use App\Models\OrdemServico;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Controller responsável pela gestão de ordens de serviço sem problema N+1.
 */
final class OrdemServicoController extends Controller
{
    /**
     * Lista as ordens com Eager Loading aninhado, withCount e Local Scope recentes().
     */
    public function index(Request $request): View
    {
        $filtroStatus = (string) $request->query('status', '');
        $consulta = OrdemServico::with(['equipamento.fichaTecnica', 'pecas'])
            ->withCount('pecas')
            ->recentes();

        if ($filtroStatus !== '') {
            $consulta->where('status', strtoupper($filtroStatus));
        }

        return view('ordens.index', [
            'ordens' => $consulta->get(),
            'filtroAtivo' => $filtroStatus,
            'titulo' => 'Gestão de Ordens de Serviço',
        ]);
    }

    /**
     * Exibe o formulário de abertura de chamado de manutenção.
     */
    public function create(): View
    {
        return view('ordens.create', [
            'equipamentos' => Equipamento::orderBy('nome')->get(),
            'titulo' => 'Abertura de Chamado de Manutenção',
        ]);
    }

    /**
     * Valida via Form Request e registra uma nova ordem de serviço.
     */
    public function store(StoreOrdemServicoRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        $dados['codigo'] = 'OS-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));
        $dados['data_abertura'] = now()->toDateString();
        $dados['status'] = 'ABERTA';

        OrdemServico::create($dados);

        return redirect()->route('ordens.index')
            ->with('mensagem_sucesso', 'Ordem de serviço registrada com sucesso!');
    }

    /**
     * Exibe a ficha da O.S. carregando sob demanda equipamento (1:1) e peças (N:N).
     */
    public function show(OrdemServico $ordem): View
    {
        $ordem->load(['equipamento.fichaTecnica', 'pecas']);

        return view('ordens.show', [
            'ordem' => $ordem,
            'equipamento' => $ordem->equipamento,
            'titulo' => "Ficha da Ordem {$ordem->codigo}",
        ]);
    }

    /**
     * Exibe o formulário de edição de uma ordem de serviço existente.
     */
    public function edit(OrdemServico $ordem): View
    {
        return view('ordens.edit', [
            'ordem' => $ordem,
            'equipamentos' => Equipamento::orderBy('nome')->get(),
            'titulo' => "Editar Ordem {$ordem->codigo}",
        ]);
    }

    /**
     * Valida via Form Request e atualiza os dados da ordem de serviço.
     */
    public function update(UpdateOrdemServicoRequest $request, OrdemServico $ordem): RedirectResponse
    {
        $ordem->update($request->validated());

        return redirect()->route('ordens.show', $ordem)
            ->with('mensagem_sucesso', 'Ordem de serviço atualizada com sucesso!');
    }

    /**
     * Remove uma ordem de serviço da base de dados.
     */
    public function destroy(OrdemServico $ordem): RedirectResponse
    {
        $ordem->delete();

        return redirect()->route('ordens.index')
            ->with('mensagem_sucesso', 'Ordem de serviço removida com sucesso!');
    }
}
