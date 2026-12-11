@extends('layouts.app')

@section('titulo', 'Agendamentos')

@section('conteudo')
    <div class="pagina-titulo">
        <div>
            <h1>Agenda de <span>Sessões</span></h1>
            <p class="subtitulo">Pilar 3 &mdash; controle de horários, status e valor de cada pacote.</p>
        </div>
        <a href="{{ route('agendamentos.create') }}" class="btn btn-destaque">+ Novo Agendamento</a>
    </div>

    <form method="GET" action="{{ route('agendamentos.index') }}" class="filtros">
        <div class="campo">
            <label for="busca">Buscar por nome do cliente</label>
            <input type="text" id="busca" name="busca" value="{{ $filtros['busca'] ?? '' }}" placeholder="Ex.: Maria">
        </div>

        <div class="campo">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Todos</option>
                @foreach ($statusList as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(($filtros['status'] ?? null) === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label for="data">Data</label>
            <input type="date" id="data" name="data" value="{{ $filtros['data'] ?? '' }}">
        </div>

        <div class="campo">
            <button type="submit" class="btn">Filtrar</button>
            <a href="{{ route('agendamentos.index') }}" class="btn btn-outline">Limpar</a>
        </div>
    </form>

    @if ($agendamentos->isEmpty())
        <div class="vazio">
            Nenhum agendamento encontrado. <a href="{{ route('agendamentos.create') }}"><strong>Criar o primeiro</strong></a>.
        </div>
    @else
        <table class="tabela">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Cliente</th>
                    <th>Recurso</th>
                    <th>Itens</th>
                    <th>Valor total</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($agendamentos as $agendamento)
                    <tr>
                        <td>{{ $agendamento->data->format('d/m/Y') }}</td>
                        <td>{{ $agendamento->horario_inicio }} &ndash; {{ $agendamento->horario_fim }}</td>
                        <td>
                            <a href="{{ route('clientes.show', $agendamento->cliente_id) }}">
                                <strong>{{ $agendamento->cliente->nome }}</strong>
                            </a>
                        </td>
                        <td>{{ $agendamento->recurso->nome }}</td>
                        <td>
                            @foreach ($agendamento->produtos->take(2) as $produto)
                                <span class="muted">{{ $produto->pivot->quantidade }}x {{ $produto->nome }}</span><br>
                            @endforeach
                            @if ($agendamento->produtos->count() > 2)
                                <span class="muted">+ {{ $agendamento->produtos->count() - 2 }} item(ns)</span>
                            @endif
                        </td>
                        <td class="valor">R$ {{ number_format($agendamento->valor_total, 2, ',', '.') }}</td>
                        <td><span class="badge badge-{{ $agendamento->status }}">{{ $agendamento->statusFormatado() }}</span></td>
                        <td>
                            <div class="acoes">
                                <a href="{{ route('agendamentos.show', $agendamento) }}" class="btn btn-outline btn-pequeno">Ver</a>
                                <a href="{{ route('agendamentos.edit', $agendamento) }}" class="btn btn-pequeno">Editar</a>
                                @if (! $agendamento->cancelado())
                                    <form method="POST" action="{{ route('agendamentos.destroy', $agendamento) }}"
                                          onsubmit="return confirm('Cancelar a sessão de {{ $agendamento->cliente->nome }} em {{ $agendamento->data->format('d/m/Y') }}? O horário ficará livre.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-perigo btn-pequeno">Cancelar</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $agendamentos->links('partials.paginacao') }}
    @endif
@endsection
