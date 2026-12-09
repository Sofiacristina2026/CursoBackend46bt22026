@extends('layouts.app')

@section('titulo', 'Detalhes do Cliente')

@section('conteudo')
    <div class="pagina-titulo">
        <div>
            <h1>{{ $cliente->nome }}</h1>
            <p class="subtitulo">Ficha do cliente e histórico de sessões fotográficas.</p>
        </div>
        <div class="acoes">
            <a href="{{ route('clientes.index') }}" class="btn btn-outline">Voltar</a>
            <a href="{{ route('clientes.edit', $cliente) }}" class="btn">Editar</a>
            <a href="{{ route('agendamentos.create', ['cliente_id' => $cliente->id]) }}" class="btn btn-destaque">
                + Agendar sessão
            </a>
        </div>
    </div>

    <div class="grade-pacote">
        <div class="cartao">
            <h2>Histórico de agendamentos</h2>

            @if ($cliente->agendamentos->isEmpty())
                <div class="vazio">Nenhum agendamento para este cliente ainda.</div>
            @else
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Horário</th>
                            <th>Recurso</th>
                            <th>Itens</th>
                            <th>Valor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cliente->agendamentos as $agendamento)
                            <tr>
                                <td>
                                    <a href="{{ route('agendamentos.show', $agendamento) }}">
                                        <strong>{{ $agendamento->data->format('d/m/Y') }}</strong>
                                    </a>
                                </td>
                                <td>{{ $agendamento->horario_inicio }} &ndash; {{ $agendamento->horario_fim }}</td>
                                <td>{{ $agendamento->recurso->nome }}</td>
                                <td>{{ $agendamento->produtos->count() }} item(ns)</td>
                                <td class="valor">R$ {{ number_format($agendamento->valor_total, 2, ',', '.') }}</td>
                                <td><span class="badge badge-{{ $agendamento->status }}">{{ $agendamento->statusFormatado() }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="cartao">
            <h2>Dados cadastrais</h2>

            <dl class="dados-lista">
                <div>
                    <dt>E-mail</dt>
                    <dd>{{ $cliente->email }}</dd>
                </div>
                <div>
                    <dt>Telefone</dt>
                    <dd>{{ $cliente->telefone }}</dd>
                </div>
                <div>
                    <dt>CPF</dt>
                    <dd>{{ $cliente->cpf ?: 'não informado' }}</dd>
                </div>
                <div>
                    <dt>Nascimento</dt>
                    <dd>{{ $cliente->data_nascimento?->format('d/m/Y') ?: 'não informado' }}</dd>
                </div>
                <div>
                    <dt>Ensaio preferido</dt>
                    <dd>{{ $cliente->tipoEnsaioPreferidoFormatado() }}</dd>
                </div>
                <div>
                    <dt>Total de agendamentos</dt>
                    <dd>{{ $cliente->agendamentos->count() }}</dd>
                </div>
                <div>
                    <dt>Observações</dt>
                    <dd>{{ $cliente->observacoes ?: 'sem observações' }}</dd>
                </div>
            </dl>

            <form method="POST" action="{{ route('clientes.destroy', $cliente) }}"
                  onsubmit="return confirm('Excluir definitivamente o cliente {{ $cliente->nome }}?');">
                @csrf
                @method('DELETE')
                <div class="form-acoes">
                    <button type="submit" class="btn btn-perigo">Excluir cliente</button>
                </div>
            </form>
        </div>
    </div>
@endsection
