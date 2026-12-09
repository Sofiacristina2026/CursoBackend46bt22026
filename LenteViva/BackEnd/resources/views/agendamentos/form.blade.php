@extends('layouts.app')

@section('titulo', $agendamento->exists ? 'Editar Agendamento' : 'Novo Agendamento')

@section('conteudo')
    <div class="pagina-titulo">
        <div>
            <h1>{{ $agendamento->exists ? 'Editar' : 'Novo' }} <span>Agendamento</span></h1>
            <p class="subtitulo">
                Pilar 3 &mdash; o valor total é calculado automaticamente com base nos itens selecionados.
            </p>
        </div>
        <a href="{{ route('agendamentos.index') }}" class="btn btn-outline">Voltar para a agenda</a>
    </div>

    @php
        $itensOld = old('itens', []);
        $selecionados = $itensSelecionados ?? collect();
    @endphp

    <form method="POST"
          action="{{ $agendamento->exists ? route('agendamentos.update', $agendamento) : route('agendamentos.store') }}">
        @csrf
        @if ($agendamento->exists)
            @method('PUT')
        @endif

        <div class="grade-pacote">
            <div>
                <div class="cartao" style="margin-bottom: 18px;">
                    <h2>Dados da sessão</h2>

                    <div class="form-linha">
                        <div class="campo">
                            <label for="cliente_id">Cliente <span class="obrigatorio">*</span></label>
                            <select id="cliente_id" name="cliente_id" required>
                                <option value="">Selecione o cliente...</option>
                                @foreach ($clientes as $cliente)
                                    <option value="{{ $cliente->id }}"
                                        @selected((int) old('cliente_id', $agendamento->cliente_id ?: $clientePreSelecionado) === (int) $cliente->id)>
                                        {{ $cliente->nome }} &mdash; {{ $cliente->email }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cliente_id') <div class="erro-campo">{{ $message }}</div> @enderror
                        </div>

                        <div class="campo">
                            <label for="recurso_id">Cenário / Recurso <span class="obrigatorio">*</span></label>
                            <select id="recurso_id" name="recurso_id" required>
                                <option value="">Selecione o recurso...</option>
                                @foreach ($recursos as $recurso)
                                    <option value="{{ $recurso->id }}" @selected((int) old('recurso_id', $agendamento->recurso_id) === (int) $recurso->id)>
                                        {{ $recurso->nome }} ({{ $recurso->tipoFormatado() }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="muted">O mesmo horário não pode estar reservado duas vezes no mesmo recurso.</div>
                            @error('recurso_id') <div class="erro-campo">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-linha">
                        <div class="campo">
                            <label for="data">Data <span class="obrigatorio">*</span></label>
                            <input type="date" id="data" name="data"
                                   min="{{ now()->format('Y-m-d') }}"
                                   value="{{ old('data', $agendamento->data?->format('Y-m-d')) }}" required>
                            <div class="muted">Não é permitido agendar em data retroativa.</div>
                            @error('data') <div class="erro-campo">{{ $message }}</div> @enderror
                        </div>

                        <div class="campo">
                            <label for="horario_inicio">Horário de início <span class="obrigatorio">*</span></label>
                            <input type="time" id="horario_inicio" name="horario_inicio"
                                   value="{{ old('horario_inicio', $agendamento->horario_inicio) }}" required>
                            <div class="muted">O horário final é calculado pela duração dos serviços.</div>
                            @error('horario_inicio') <div class="erro-campo">{{ $message }}</div> @enderror
                        </div>

                        <div class="campo">
                            <label for="status">Status <span class="obrigatorio">*</span></label>
                            <select id="status" name="status" required>
                                @foreach ($statusList as $valor => $rotulo)
                                    <option value="{{ $valor }}" @selected(old('status', $agendamento->status ?: 'pendente') === $valor)>
                                        {{ $rotulo }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status') <div class="erro-campo">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="campo mb-0">
                        <label for="observacao">Observação</label>
                        <textarea id="observacao" name="observacao"
                                  placeholder="Ex.: cliente pede enquadramento em pé, levar acessórios...">{{ old('observacao', $agendamento->observacao) }}</textarea>
                        @error('observacao') <div class="erro-campo">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="cartao">
                    <h2>Pacote contratado</h2>
                    <p class="muted">Marque os produtos/serviços e informe a quantidade de cada item.</p>

                    @error('itens')
                        <div class="erro-campo">{{ $message }}</div>
                    @enderror

                    <ul class="lista-itens">
                        @foreach ($produtosAtivos as $produto)
                            @php
                                $checado = isset($itensOld[$produto->id]['produto_id'])
                                    || $selecionados->has($produto->id);
                                $quantidade = $itensOld[$produto->id]['quantidade']
                                    ?? $selecionados->get($produto->id, 1);
                                $semEstoque = $produto->tipo === 'produto' && $produto->estoque === 0;
                            @endphp

                            <li>
                                <input type="checkbox" class="item-check" style="width:auto;"
                                       id="item-{{ $produto->id }}"
                                       name="itens[{{ $produto->id }}][produto_id]"
                                       value="{{ $produto->id }}"
                                       data-preco="{{ $produto->preco }}"
                                       @checked($checado)
                                       @disabled($semEstoque)>

                                <label for="item-{{ $produto->id }}" class="info" style="margin:0; text-transform:none; letter-spacing:0; font-weight:400;">
                                    <span class="nome-item">{{ $produto->nome }}</span>
                                    <span class="detalhe">
                                        {{ $produto->tipoFormatado() }} &middot; {{ $produto->categoriaFormatada() }}
                                        @if ($produto->tipo === 'servico')
                                            &middot; {{ $produto->duracao_minutos }} min
                                        @else
                                            &middot; estoque {{ $produto->estoque }}
                                        @endif
                                        @if ($semEstoque)
                                            &middot; <strong style="color:var(--vermelho)">sem estoque</strong>
                                        @endif
                                    </span>
                                </label>

                                <strong class="valor">R$ {{ number_format($produto->preco, 2, ',', '.') }}</strong>

                                <label for="qtd-{{ $produto->id }}" class="muted" style="margin:0;">Qtd.</label>
                                <input type="number" id="qtd-{{ $produto->id }}"
                                       class="item-qtd"
                                       name="itens[{{ $produto->id }}][quantidade]"
                                       min="1" max="{{ $produto->estoque ?? 999 }}"
                                       value="{{ $quantidade }}"
                                       @disabled(!$checado || $semEstoque)>
                            </li>
                        @endforeach
                    </ul>

                    <noscript>
                        <div class="alerta alerta-erro">Ative o JavaScript para selecionar os itens do pacote.</div>
                    </noscript>
                </div>
            </div>

            <aside class="resumo">
                <h3>Resumo do pacote</h3>

                <div class="linha">
                    <span>Itens selecionados</span>
                    <strong id="resumo-qtd">0</strong>
                </div>
                <div class="linha">
                    <span>Soma dos itens</span>
                    <strong id="resumo-subtotal">R$ 0,00</strong>
                </div>

                <div class="campo" style="margin-top:14px;">
                    <label for="valor_desconto" style="color:var(--branco);">Desconto (R$)</label>
                    <input type="number" id="valor_desconto" name="valor_desconto" step="0.01" min="0"
                           value="{{ old('valor_desconto', $agendamento->valor_desconto ?? 0) }}">
                    @error('valor_desconto')
                        <div class="erro-campo">{{ $message }}</div>
                    @enderror
                </div>

                <div class="linha">
                    <span>Desconto aplicado</span>
                    <strong id="resumo-desconto">- R$ 0,00</strong>
                </div>

                <div class="linha total">
                    <span>Total</span>
                    <span id="resumo-total">R$ 0,00</span>
                </div>

                <div class="form-acoes">
                    <button type="submit" class="btn btn-destaque" style="width:100%;">
                        {{ $agendamento->exists ? 'Salvar alterações' : 'Confirmar agendamento' }}
                    </button>
                    <a href="{{ route('agendamentos.index') }}" class="btn btn-outline" style="width:100%; text-align:center;">
                        Cancelar
                    </a>
                </div>
            </aside>
        </div>
    </form>

    <script>
        (function () {
            const formatoMoeda = valor => 'R$ ' + valor.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            function recalcular() {
                let subtotal = 0;
                let quantidade = 0;

                document.querySelectorAll('.item-check').forEach(check => {
                    const li = check.closest('li');
                    const qtdInput = li.querySelector('.item-qtd');
                    const ativo = check.checked && !check.disabled;

                    qtdInput.disabled = !ativo;

                    if (ativo) {
                        const qtd = Math.max(1, parseInt(qtdInput.value || '1', 10));
                        subtotal += parseFloat(check.dataset.preco) * qtd;
                        quantidade += qtd;
                    }
                });

                const descontoInput = document.getElementById('valor_desconto');
                let desconto = parseFloat(descontoInput.value || '0');
                if (isNaN(desconto) || desconto < 0) { desconto = 0; }
                if (desconto > subtotal) { desconto = subtotal; }

                const total = Math.max(0, subtotal - desconto);

                document.getElementById('resumo-qtd').textContent = quantidade;
                document.getElementById('resumo-subtotal').textContent = formatoMoeda(subtotal);
                document.getElementById('resumo-desconto').textContent = '- ' + formatoMoeda(desconto);
                document.getElementById('resumo-total').textContent = formatoMoeda(total);
            }

            document.querySelectorAll('.item-check, .item-qtd').forEach(el => {
                el.addEventListener('change', recalcular);
                el.addEventListener('input', recalcular);
            });

            document.getElementById('valor_desconto').addEventListener('input', recalcular);

            recalcular();
        })();
    </script>
@endsection
