@extends('layouts.publico')
@section('titulo', 'Minhas sessões')
@section('conteudo')
<div class="page-heading"><p class="eyebrow">Sua agenda</p><h1>Minhas sessões</h1><p class="muted">Acompanhe seus pedidos e o status de cada sessão.</p></div>
@forelse($agendamentos as $agendamento)
    <article class="session-card">
        <span class="tag">{{ $agendamento->statusFormatado() }}</span>
        <h2>{{ $agendamento->data->format('d/m/Y') }} às {{ $agendamento->horario_inicio }}</h2>
        <p><strong>Cenário:</strong> {{ $agendamento->recurso->nome }}</p>
        <ul>@foreach($agendamento->produtos as $produto)<li>{{ $produto->nome }} × {{ $produto->pivot->quantidade }}</li>@endforeach</ul>
        <strong>Total: R$ {{ number_format($agendamento->valor_total, 2, ',', '.') }}</strong>
    </article>
@empty
    <div class="panel"><p>Você ainda não solicitou uma sessão.</p><a class="btn btn-red" href="{{ route('publico.catalogo') }}">Escolher ensaio</a></div>
@endforelse
<div style="margin-top:24px">{{ $agendamentos->links('partials.paginacao') }}</div>
@endsection
