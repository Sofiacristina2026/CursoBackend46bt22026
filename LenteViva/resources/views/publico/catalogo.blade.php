@extends('layouts.publico')
@section('titulo', 'Pacotes e produtos')
@section('conteudo')
<div class="page-heading">
    <p class="eyebrow">Lente Viva Estúdio</p>
    <h1>Pacotes e produtos</h1>
    <p class="muted">Escolha um ensaio e acrescente fotos, álbuns ou outros itens ao carrinho.</p>
</div>
<form method="GET" action="{{ route('publico.catalogo') }}" class="filter-bar" aria-label="Filtrar catálogo">
    <div class="field"><label for="busca">Buscar por nome</label><input id="busca" type="search" name="busca" value="{{ $filtros['busca'] ?? '' }}" placeholder="Ex.: gestante ou book"></div>
    <div class="field"><label for="tipo">Tipo</label><select id="tipo" name="tipo"><option value="">Todos</option><option value="servico" @selected(($filtros['tipo'] ?? '') === 'servico')>Serviços</option><option value="produto" @selected(($filtros['tipo'] ?? '') === 'produto')>Produtos</option></select></div>
    <div class="field"><label for="categoria">Categoria</label><select id="categoria" name="categoria"><option value="">Todas</option>@foreach($categorias as $codigo => $nome)<option value="{{ $codigo }}" @selected(($filtros['categoria'] ?? '') === $codigo)>{{ $nome }}</option>@endforeach</select></div>
    <div class="field"><label for="ordem">Ordenar</label><select id="ordem" name="ordem"><option value="nome" @selected(($filtros['ordem'] ?? 'nome') === 'nome')>Nome</option><option value="preco_asc" @selected(($filtros['ordem'] ?? '') === 'preco_asc')>Menor preço</option><option value="preco_desc" @selected(($filtros['ordem'] ?? '') === 'preco_desc')>Maior preço</option></select></div>
    <button class="btn" type="submit">Filtrar</button>
</form>
<div class="catalog-grid">
    @forelse($produtos as $produto)
        <article class="product-card">
            <span class="tag">{{ $produto->tipoFormatado() }} · {{ $produto->categoriaFormatada() }}</span>
            <h2>{{ $produto->nome }}</h2>
            <p class="muted">{{ $produto->descricao }}</p>
            @if($produto->tipo === 'servico' && $produto->duracao_minutos)<small>Duração: {{ $produto->duracao_minutos }} min</small>@endif
            @if($produto->tipo === 'produto')<small>Em estoque: {{ $produto->estoque }}</small>@endif
            <div class="price">R$ {{ number_format($produto->preco, 2, ',', '.') }}</div>
            <form method="POST" action="{{ route('carrinho.store') }}">@csrf
                <input type="hidden" name="produto_id" value="{{ $produto->id }}">
                @if($produto->tipo === 'produto')<div class="field"><label for="q-{{ $produto->id }}">Quantidade</label><input id="q-{{ $produto->id }}" type="number" name="quantidade" min="1" max="{{ min(99, $produto->estoque ?? 99) }}" value="1" required></div>@else<input type="hidden" name="quantidade" value="1">@endif
                <button class="btn btn-red" type="submit" @disabled($produto->tipo === 'produto' && $produto->estoque < 1)>Adicionar</button>
            </form>
        </article>
    @empty
        <p>Nenhum item encontrado para estes filtros.</p>
    @endforelse
</div>
<div style="margin-top:28px">{{ $produtos->links('partials.paginacao') }}</div>
@endsection
