@extends('layouts.app')

@section('titulo', 'Clientes')

@section('conteudo')
    <div class="pagina-titulo">
        <div>
            <h1>Clientes e <span>Modelos</span></h1>
            <p class="subtitulo">Pilar 1 &mdash; cadastro completo da entidade principal do estúdio.</p>
        </div>
        <a href="{{ route('clientes.create') }}" class="btn btn-destaque">+ Novo Cliente</a>
    </div>

    <form method="GET" action="{{ route('clientes.index') }}" class="filtros">
        <div class="campo">
            <label for="busca">Buscar por nome, e-mail ou telefone</label>
            <input type="text" id="busca" name="busca" value="{{ $filtros['busca'] ?? '' }}" placeholder="Ex.: Maria, maria@email.com, 1198...">
        </div>

        <div class="campo">
            <label for="tipo">Tipo de ensaio preferido</label>
            <select id="tipo" name="tipo">
                <option value="">Todos</option>
                @foreach ($tiposEnsaio as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(($filtros['tipo'] ?? null) === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <button type="submit" class="btn">Filtrar</button>
            <a href="{{ route('clientes.index') }}" class="btn btn-outline">Limpar</a>
        </div>
    </form>

    @if ($clientes->isEmpty())
        <div class="vazio">
            Nenhum cliente encontrado. <a href="{{ route('clientes.create') }}"><strong>Cadastrar o primeiro cliente</strong></a>.
        </div>
    @else
        <table class="tabela">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Ensaio preferido</th>
                    <th>Agendamentos</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($clientes as $cliente)
                    <tr>
                        <td>
                            <a href="{{ route('clientes.show', $cliente) }}"><strong>{{ $cliente->nome }}</strong></a>
                            @if ($cliente->cpf)
                                <br><span class="muted">CPF: {{ $cliente->cpf }}</span>
                            @endif
                        </td>
                        <td>{{ $cliente->email }}</td>
                        <td>{{ $cliente->telefone }}</td>
                        <td>{{ $cliente->tipoEnsaioPreferidoFormatado() }}</td>
                        <td>{{ $cliente->agendamentos_count }}</td>
                        <td>
                            <div class="acoes">
                                <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-outline btn-pequeno">Ver</a>
                                <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-pequeno">Editar</a>
                                <form method="POST" action="{{ route('clientes.destroy', $cliente) }}"
                                      onsubmit="return confirm('Excluir o cliente {{ $cliente->nome }}? Esta ação não pode ser desfeita.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-perigo btn-pequeno">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $clientes->links('partials.paginacao') }}
    @endif
@endsection
