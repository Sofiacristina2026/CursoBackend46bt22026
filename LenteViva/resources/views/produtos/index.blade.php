@extends('layouts.app')

@section('titulo', 'Catálogo de Produtos e Serviços')

@section('conteudo')
    <div class="pagina-titulo">
        <div>
            <h1>Catálogo de <span>Produtos e Serviços</span></h1>
            <p class="subtitulo">Pilar 2 &mdash; ensaios, álbuns impressos, fotos extras e acessórios.</p>
        </div>
        <a href="{{ route('produtos.create') }}" class="btn btn-destaque">+ Novo Item</a>
    </div>

    <form method="GET" action="{{ route('produtos.index') }}" class="filtros">
        <div class="campo">
            <label for="busca">Buscar</label>
            <input type="text" id="busca" name="busca" value="{{ $filtros['busca'] ?? '' }}" placeholder="Nome ou descrição">
        </div>

        <div class="campo">
            <label for="tipo">Tipo</label>
            <select id="tipo" name="tipo">
                <option value="">Todos</option>
                @foreach ($tipos as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(($filtros['tipo'] ?? null) === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label for="categoria">Categoria</label>
            <select id="categoria" name="categoria">
                <option value="">Todas</option>
                @foreach ($categorias as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(($filtros['categoria'] ?? null) === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Todos</option>
                @foreach ($status as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(($filtros['status'] ?? null) === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label for="ordenar">Ordenar por</label>
            <select id="ordenar" name="ordenar">
                <option value="nome_asc" @selected(($filtros['ordenar'] ?? null) === 'nome_asc')>Nome (A-Z)</option>
                <option value="nome_desc" @selected(($filtros['ordenar'] ?? null) === 'nome_desc')>Nome (Z-A)</option>
                <option value="preco_asc" @selected(($filtros['ordenar'] ?? null) === 'preco_asc')>Preço: menor primeiro</option>
                <option value="preco_desc" @selected(($filtros['ordenar'] ?? null) === 'preco_desc')>Preço: maior primeiro</option>
            </select>
        </div>

        <div class="campo">
            <button type="submit" class="btn">Filtrar</button>
            <a href="{{ route('produtos.index') }}" class="btn btn-outline">Limpar</a>
        </div>
    </form>

    @if ($produtos->isEmpty())
        <div class="vazio">Nenhum item encontrado com os filtros selecionados.</div>
    @else
        <div class="grade">
            @foreach ($produtos as $produto)
                <article class="card-produto">
                    <div class="acoes">
                        <span class="badge badge-{{ $produto->tipo }}">{{ $produto->tipoFormatado() }}</span>
                        @if ($produto->status === 'inativo')
                            <span class="badge badge-inativo">Inativo</span>
                        @endif
                    </div>

                    <h3>
                        <a href="{{ route('produtos.show', $produto) }}">{{ $produto->nome }}</a>
                    </h3>

                    <p class="descricao">{{ \Illuminate\Support\Str::limit($produto->descricao, 90) }}</p>

                    <div class="preco">R$ {{ number_format($produto->preco, 2, ',', '.') }}</div>

                    <div class="meta">
                        <strong>Categoria:</strong> {{ $produto->categoriaFormatada() }}<br>
                        @if ($produto->tipo === 'servico')
                            <strong>Duração estimada:</strong> {{ $produto->duracao_minutos }} min
                        @else
                            <strong>Estoque:</strong> {{ $produto->estoque }} unidade(s)
                        @endif
                    </div>

                    <div class="rodape-card">
                        <a href="{{ route('produtos.show', $produto) }}" class="btn btn-outline btn-pequeno">Detalhes</a>
                        <a href="{{ route('produtos.edit', $produto) }}" class="btn btn-pequeno">Editar</a>
                    </div>
                </article>
            @endforeach
        </div>

        {{ $produtos->links('partials.paginacao') }}
    @endif
@endsection
