@extends('layouts.app')

@section('titulo', 'Painel')

@section('conteudo')
    <div class="pagina-titulo">
        <div>
            <h1>Painel do <span>Estúdio</span></h1>
            <p class="subtitulo">Olá, {{ $usuario->name }}. Aqui está o resumo do Lente Viva.</p>
        </div>
        <a href="{{ route('agendamentos.create') }}" class="btn btn-destaque">+ Novo Agendamento</a>
    </div>

    <div class="indicadores">
        <div class="indicador">
            <div class="numero">{{ $totalClientes }}</div>
            <div class="rotulo">Clientes cadastrados</div>
        </div>
        <div class="indicador">
            <div class="numero">{{ $totalProdutos }}</div>
            <div class="rotulo">Itens ativos no catálogo</div>
        </div>
        <div class="indicador">
            <div class="numero">{{ $agendamentosMes }}</div>
            <div class="rotulo">Sessões neste mês</div>
        </div>
        <div class="indicador">
            <div class="numero">{{ $pendentes }}</div>
            <div class="rotulo">Agendamentos pendentes</div>
        </div>
    </div>

    <div class="cartao">
        <h2>Próximos agendamentos</h2>

        @if ($proximos->isEmpty())
            <div class="vazio">
                Nenhuma sessão agendada. <a href="{{ route('agendamentos.create') }}"><strong>Agendar agora</strong></a>.
            </div>
        @else
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Cliente</th>
                        <th>Recurso</th>
                        <th>Status</th>
                        <th>Valor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($proximos as $agendamento)
                        <tr>
                            <td>{{ $agendamento->data->format('d/m/Y') }}</td>
                            <td>{{ $agendamento->horario_inicio }} &ndash; {{ $agendamento->horario_fim }}</td>
                            <td>
                                <a href="{{ route('clientes.show', $agendamento->cliente_id) }}">
                                    <strong>{{ $agendamento->cliente->nome }}</strong>
                                </a>
                            </td>
                            <td>{{ $agendamento->recurso->nome }}</td>
                            <td><span class="badge badge-{{ $agendamento->status }}">{{ $agendamento->statusFormatado() }}</span></td>
                            <td class="valor">R$ {{ number_format($agendamento->valor_total, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="form-acoes">
                <a href="{{ route('agendamentos.index') }}" class="btn btn-outline">Ver todos os agendamentos</a>
                <a href="{{ route('clientes.index') }}" class="btn btn-outline">Gerenciar clientes</a>
                <a href="{{ route('produtos.index') }}" class="btn btn-outline">Ver catálogo</a>
            </div>
        @endif
    </div>
@endsection
