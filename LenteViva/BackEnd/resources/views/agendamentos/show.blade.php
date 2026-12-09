@extends('layouts.app')

@section('titulo', 'Detalhes do Agendamento')

@section('conteudo')
    <div class="pagina-titulo">
        <div>
            <h1>Sessão de <span>{{ $agendamento->cliente->nome }}</span></h1>
            <p class="subtitulo">
                {{ $agendamento->data->format('d/m/Y') }} &middot;
                {{ $agendamento->horario_inicio }} &ndash; {{ $agendamento->horario_fim }} &middot;
                {{ $agendamento->recurso->nome }}
            </p>
        </div>
        <div class="acoes">
            <a href="{{ route('agendamentos.index') }}" class="btn btn-outline">Voltar</a>
            <a href="{{ route('agendamentos.edit', $agendamento) }}" class="btn">Editar</a>
            <a href="{{ route('clientes.show', $agendamento->cliente_id) }}" class="btn btn-outline">Ver cliente</a>
        </div>
    </div>

    <div class="grade-pacote">
        <div class="cartao">
            <h2>Comprovante do pacote</h2>

            <table class="tabela">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Tipo</th>
                        <th>Qtd.</th>
                        <th>Preço unitário</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($agendamento->produtos as $produto)
                        <tr>
                            <td><strong>{{ $produto->nome }}</strong></td>
                            <td>{{ $produto->tipoFormatado() }} &middot; {{ $produto->categoriaFormatada() }}</td>
                            <td>{{ $produto->pivot->quantidade }}</td>
                            <td>R$ {{ number_format($produto->pivot->preco_unitario, 2, ',', '.') }}</td>
                            <td class="valor">
                                R$ {{ number_format($produto->pivot->quantidade * $produto->pivot->preco_unitario, 2, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="resumo" style="position: static; margin-top: 18px;">
                <h3>Valores</h3>
                <div class="linha">
                    <span>Soma dos itens</span>
                    <strong>R$ {{ number_format($agendamento->subtotalItens(), 2, ',', '.') }}</strong>
                </div>
                <div class="linha">
                    <span>Desconto concedido</span>
                    <strong>- R$ {{ number_format($agendamento->valor_desconto, 2, ',', '.') }}</strong>
                </div>
                <div class="linha total">
                    <span>Total do pacote</span>
                    <span>R$ {{ number_format($agendamento->valor_total, 2, ',', '.') }}</span>
                </div>
            </div>

            @if ($agendamento->observacao)
                <p class="muted" style="margin-top:16px;">
                    <strong>Observação:</strong> {{ $agendamento->observacao }}
                </p>
            @endif
        </div>

        <div>
            <div class="cartao" style="margin-bottom: 18px;">
                <h3>Status da sessão</h3>
                <p>
                    <span class="badge badge-{{ $agendamento->status }}">{{ $agendamento->statusFormatado() }}</span>
                </p>

                <form method="POST" action="{{ route('agendamentos.status', $agendamento) }}">
                    @csrf
                    @method('PATCH')

                    <div class="campo">
                        <label for="status">Alterar status</label>
                        <select id="status" name="status">
                            @foreach ($statusList as $valor => $rotulo)
                                <option value="{{ $valor }}" @selected($agendamento->status === $valor)>{{ $rotulo }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="erro-campo">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn">Aplicar status</button>
                </form>

                @if (! $agendamento->cancelado())
                    <form method="POST" action="{{ route('agendamentos.destroy', $agendamento) }}"
                          onsubmit="return confirm('Cancelar definitivamente este agendamento?');"
                          style="margin-top:12px;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-perigo">Cancelar agendamento</button>
                    </form>
                @endif
            </div>

            <div class="cartao">
                <h3>Detalhes</h3>

                <dl class="dados-lista">
                    <div>
                        <dt>Cliente</dt>
                        <dd>{{ $agendamento->cliente->nome }}</dd>
                    </div>
                    <div>
                        <dt>E-mail</dt>
                        <dd>{{ $agendamento->cliente->email }}</dd>
                    </div>
                    <div>
                        <dt>Telefone</dt>
                        <dd>{{ $agendamento->cliente->telefone }}</dd>
                    </div>
                    <div>
                        <dt>Recurso</dt>
                        <dd>{{ $agendamento->recurso->nome }} ({{ $agendamento->recurso->tipoFormatado() }})</dd>
                    </div>
                    <div>
                        <dt>Data</dt>
                        <dd>{{ $agendamento->data->format('d/m/Y') }}</dd>
                    </div>
                    <div>
                        <dt>Horário</dt>
                        <dd>{{ $agendamento->horario_inicio }} &ndash; {{ $agendamento->horario_fim }}</dd>
                    </div>
                    <div>
                        <dt>Criado em</dt>
                        <dd>{{ $agendamento->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection
