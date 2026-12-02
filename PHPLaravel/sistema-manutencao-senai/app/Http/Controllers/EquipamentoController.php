<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreEquipamentoRequest;
use App\Http\Requests\UpdateEquipamentoRequest;
use App\Models\Equipamento;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

/**
 * Controller responsável pelo CRUD seguro de equipamentos fabris.
 */
final class EquipamentoController extends Controller
{
    /**
     * Lista os equipamentos com Eager Loading (1:1) e contagem de ordens (withCount).
     */
    public function index(): View
    {
        $equipamentos = Equipamento::with('fichaTecnica')
            ->withCount('ordensServico')
            ->latest()
            ->get();

        return view('equipamentos.index', [
            'equipamentos' => $equipamentos,
            'titulo' => 'Parque de Máquinas e Equipamentos Industriais',
        ]);
    }

    /**
     * Exibe o formulário de cadastro de novo equipamento.
     */
    public function create(): View
    {
        return view('equipamentos.create', [
            'titulo' => 'Cadastrar Equipamento',
        ]);
    }

    /**
     * Valida via Form Request, realiza upload seguro e grava o equipamento no banco.
     */
    public function store(StoreEquipamentoRequest $request): RedirectResponse
    {
        $dados = $request->validated();

        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')->store('equipamentos', 'public');
        }

        Equipamento::create($dados);

        return redirect()->route('equipamentos.index')
            ->with('mensagem_sucesso', 'Equipamento cadastrado com sucesso!');
    }

    /**
     * Exibe os dados detalhados de um equipamento e sua ficha técnica (1:1).
     */
    public function show(Equipamento $equipamento): View
    {
        $equipamento->load('fichaTecnica');

        return view('equipamentos.show', [
            'equipamento' => $equipamento,
            'titulo' => "Equipamento {$equipamento->tag}",
        ]);
    }

    /**
     * Exibe o formulário de edição de equipamento.
     */
    public function edit(Equipamento $equipamento): View
    {
        return view('equipamentos.edit', [
            'equipamento' => $equipamento,
            'titulo' => 'Editar Equipamento',
        ]);
    }

    /**
     * Valida via Form Request, substitui a imagem se enviada e atualiza o equipamento.
     */
    public function update(UpdateEquipamentoRequest $request, Equipamento $equipamento): RedirectResponse
    {
        $dados = $request->validated();

        if ($request->hasFile('imagem')) {
            if ($equipamento->imagem) {
                Storage::disk('public')->delete($equipamento->imagem);
            }
            $dados['imagem'] = $request->file('imagem')->store('equipamentos', 'public');
        }

        $equipamento->update($dados);

        return redirect()->route('equipamentos.index')
            ->with('mensagem_sucesso', 'Equipamento atualizado com sucesso!');
    }

    /**
     * Remove um equipamento e sua foto armazenada no disco público.
     */
    public function destroy(Equipamento $equipamento): RedirectResponse
    {
        if ($equipamento->imagem) {
            Storage::disk('public')->delete($equipamento->imagem);
        }

        $equipamento->delete();

        return redirect()->route('equipamentos.index')
            ->with('mensagem_sucesso', 'Equipamento removido com sucesso!');
    }
}
