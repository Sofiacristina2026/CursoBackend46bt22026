<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pilar 1 - CRUD completo da entidade principal: Cliente / Modelo.
 */
class ClienteController extends Controller
{
    /**
     * Listagem paginada com busca por nome, e-mail ou telefone e filtro de ensaio.
     * Eager loading (with + withCount) evita o problema N+1.
     */
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'busca' => ['nullable', 'string', 'max:100'],
            'tipo' => ['nullable', 'string'],
        ], [], ['busca' => 'busca', 'tipo' => 'tipo de ensaio']);

        $clientes = Cliente::query()
            ->withCount('agendamentos')
            ->when($filtros['busca'] ?? null, function ($query, $busca) {
                $busca = trim($busca);
                $termo = '%'.mb_strtolower($busca).'%';
                $digitos = preg_replace('/\D/', '', $busca);

                $query->where(function ($sub) use ($termo, $digitos) {
                    $sub->whereRaw('lower(nome) like ?', [$termo])
                        ->orWhereRaw('lower(email) like ?', [$termo]);

                    if ($digitos !== '') {
                        $sub->orWhereRaw(
                            'replace(replace(replace(telefone, \'(\', \'\'), \')\', \'\'), \'-\', \'\') like ?',
                            ['%'.$digitos.'%']
                        );
                    }
                });
            })
            ->when($filtros['tipo'] ?? null, fn ($query, $tipo) => $query->where('tipo_ensaio_preferido', $tipo))
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', [
            'clientes' => $clientes,
            'tiposEnsaio' => Cliente::TIPOS_ENSAIO,
            'filtros' => $filtros,
        ]);
    }

    public function create(): View
    {
        return view('clientes.form', [
            'cliente' => new Cliente(),
            'tiposEnsaio' => Cliente::TIPOS_ENSAIO,
        ]);
    }

    public function store(StoreClienteRequest $request): RedirectResponse
    {
        $cliente = Cliente::create($request->validated());

        return redirect()
            ->route('clientes.show', $cliente)
            ->with('success', "Cliente \"{$cliente->nome}\" cadastrado com sucesso.");
    }

    /**
     * Eager loading dos agendamentos (e dos itens) para não gerar consultas N+1.
     */
    public function show(Cliente $cliente): View
    {
        $cliente->load([
            'agendamentos' => fn ($query) => $query
                ->with(['recurso:id,nome', 'produtos:id,nome,preco'])
                ->orderByDesc('data')
                ->orderByDesc('horario_inicio'),
        ]);

        return view('clientes.show', [
            'cliente' => $cliente,
            'tiposEnsaio' => Cliente::TIPOS_ENSAIO,
        ]);
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.form', [
            'cliente' => $cliente,
            'tiposEnsaio' => Cliente::TIPOS_ENSAIO,
        ]);
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente): RedirectResponse
    {
        $cliente->update($request->validated());

        return redirect()
            ->route('clientes.show', $cliente)
            ->with('success', "Cliente \"{$cliente->nome}\" atualizado com sucesso.");
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        if ($cliente->agendamentos()->exists()) {
            return back()->with('error', 'Não é possível excluir: o cliente possui agendamentos vinculados.');
        }

        $nome = $cliente->nome;
        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('success', "Cliente \"{$nome}\" excluído com sucesso.");
    }
}
