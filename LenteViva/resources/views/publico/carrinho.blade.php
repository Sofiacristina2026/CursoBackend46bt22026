@extends('layouts.publico')
@section('titulo', 'Carrinho')
@section('conteudo')
<div class="page-heading">
    <p class="eyebrow">Seu pacote</p>
    <h1>Carrinho</h1>
    <p class="muted">O valor é calculado com os preços atuais do catálogo. O agendamento fica pendente até a confirmação do estúdio.</p>
</div>
@if($linhas->isEmpty())
    <div class="panel"><p>Seu carrinho está vazio.</p><a class="btn btn-red" href="{{ route('publico.catalogo') }}">Ver pacotes e produtos</a></div>
@else
<div class="cart-layout">
    <section class="panel" aria-label="Itens do carrinho">
        <h2>Itens selecionados</h2>
        @foreach($linhas as $linha)
            <div class="cart-item">
                <div>
                    <span class="tag">{{ $linha['produto']->tipoFormatado() }}</span>
                    <h3>{{ $linha['produto']->nome }}</h3>
                    <p class="muted">R$ {{ number_format($linha['produto']->preco, 2, ',', '.') }} por item</p>
                    <strong>Subtotal: R$ {{ number_format($linha['subtotal'], 2, ',', '.') }}</strong>
                </div>
                <div class="cart-actions">
                    @if($linha['produto']->tipo === 'produto')
                        <form method="POST" action="{{ route('carrinho.update', $linha['produto']) }}" class="cart-actions">@csrf @method('PATCH')
                            <div class="field"><label for="quantidade-{{ $linha['produto']->id }}">Qtd.</label><input id="quantidade-{{ $linha['produto']->id }}" type="number" name="quantidade" min="1" max="{{ min(99, $linha['produto']->estoque ?? 99) }}" value="{{ $linha['quantidade'] }}" required></div>
                            <button class="btn btn-small" type="submit">Atualizar</button>
                        </form>
                    @else <span>1 sessão</span> @endif
                    <form method="POST" action="{{ route('carrinho.destroy', $linha['produto']) }}">@csrf @method('DELETE')<button class="btn btn-small" type="submit">Remover</button></form>
                </div>
            </div>
        @endforeach
        <div class="cart-total"><span>Total</span><span>R$ {{ number_format($total, 2, ',', '.') }}</span></div>
        <a class="btn" href="{{ route('publico.catalogo') }}">Adicionar mais itens</a>
    </section>
    <section class="panel" aria-label="Agendar sessão">
        <h2>Agendar sessão</h2>
        <p class="muted">Escolha pelo menos um ensaio e reserve o cenário.</p>
        @if(auth()->user()->cliente)
            <form method="POST" action="{{ route('carrinho.finalizar') }}" class="checkout-form">@csrf
                <div class="field"><label for="recurso_id">Cenário</label><select id="recurso_id" name="recurso_id" required><option value="">Selecione</option>@foreach($cenarios as $cenario)<option value="{{ $cenario->id }}" @selected(old('recurso_id') == $cenario->id)>{{ $cenario->nome }}</option>@endforeach</select></div>
                <div class="field"><label for="data">Data</label><input id="data" type="date" name="data" min="{{ now()->toDateString() }}" value="{{ old('data') }}" required></div>
                <div class="field"><label for="horario_inicio">Horário</label><input id="horario_inicio" type="time" name="horario_inicio" value="{{ old('horario_inicio') }}" required></div>
                <div class="field"><label for="observacao">Observações (opcional)</label><textarea id="observacao" name="observacao" rows="3">{{ old('observacao') }}</textarea></div>
                <button class="btn btn-red" type="submit">Solicitar agendamento</button>
            </form>
        @else
            <p class="muted">O agendamento pelo carrinho está disponível para contas de clientes.</p>
        @endif
    </section>
</div>
@endif
@endsection
