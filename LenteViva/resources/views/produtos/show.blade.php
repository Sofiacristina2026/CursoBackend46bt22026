@extends('layouts.app')

@section('titulo', 'Detalhes do Item')

@section('conteudo')
    <div class="pagina-titulo">
        <div>
            <h1>{{ $produto->nome }}</h1>
            <p class="subtitulo">Detalhes do item e agendamentos que o utilizam.</p>
        </div>
        <div class="acoes">
            <a href="{{ route('produtos.index') }}" class="btn btn-outline">Voltar</a>
            <a href="{{ route('produtos.edit', $produto) }}" class="btn">Editar</a>
        </div>
    </div>

    <div class="grade-pacote">
        <div class="cartao">
            <h2>Agendamentos com este item</h2>

            @if ($produto->agendamentos->isEmpty())
                <div class="vazio">Nenhum agendamento utiliza este item ainda.</div>
            @else
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Cliente</th>
                            <th>Recurso</th>
                            <th>Qtd.</th>
                            <th>Preço unit.</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produto->agendamentos as $agendamento)
                            <tr>
                                <td>
                                    <a href="{{ route('agendamentos.show', $agendamento) }}">
                                        <strong>{{ $agendamento->data->format('d/m/Y') }}</strong>
                                    </a>
                                </td>
                                <td>{{ $agendamento->cliente->nome }}</td>
                                <td>{{ $agendamento->recurso->nome }}</td>
                                <td>{{ $agendamento->pivot->quantidade }}</td>
                                <td>R$ {{ number_format($agendamento->pivot->preco_unitario, 2, ',', '.') }}</td>
                                <td><span class="badge badge-{{ $agendamento->status }}">{{ $agendamento->statusFormatado() }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="cartao">
            <h2>Ficha do item</h2>

            <dl class="dados-lista">
                <div>
                    <dt>Tipo</dt>
                    <dd><span class="badge badge-{{ $produto->tipo }}">{{ $produto->tipoFormatado() }}</span></dd>
                </div>
                <div>
                    <dt>Categoria</dt>
                    <dd>{{ $produto->categoriaFormatada() }}</dd>
                </div>
                <div>
                    <dt>Preço</dt>
                    <dd class="valor">R$ {{ number_format($produto->preco, 2, ',', '.') }}</dd>
                </div>
                <div>
                    <dt>Status</dt>
                    <dd>
                        <span class="badge {{ $produto->status === 'ativo' ? 'badge-confirmado' : 'badge-inativo' }}">
                            {{ $produto->status === 'ativo' ? 'Ativo' : 'Inativo' }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt>{{ $produto->tipo === 'servico' ? 'Duração estimada' : 'Estoque' }}</dt>
                    <dd>
                        {{ $produto->tipo === 'servico'
                            ? $produto->duracao_minutos.' minutos'
                            : $produto->estoque.' unidade(s)' }}
                    </dd>
                </div>
                <div>
                    <dt>Descrição</dt>
                    <dd>{{ $produto->descricao }}</dd>
                </div>
            </dl>

            <form method="POST" action="{{ route('produtos.destroy', $produto) }}"
                  onsubmit="return confirm('Excluir o item {{ $produto->nome }} do catálogo?');">
                @csrf
                @method('DELETE')
                <div class="form-acoes">
                    <button type="submit" class="btn btn-perigo">Excluir item</button>
                </div>
            </form>
        </div>
    </div>
@endsection
