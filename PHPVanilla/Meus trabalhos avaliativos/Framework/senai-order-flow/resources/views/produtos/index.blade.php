{{-- ====================================================================
     SEMANA 18 — Listagem de PRODUTOS (catálogo de insumos industriais)

     A coluna de imagem usa Storage::url() porque a foto fica em
     storage/app/public/produtos e é exposta via link simbólico:
         php artisan storage:link  ->  public/storage -> storage/app/public
     ==================================================================== --}}
@extends('layouts.app')

@section('titulo', 'Catálogo de Produtos')

@section('conteudo')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2 style="color: #38bdf8; margin: 0;">Catálogo de Insumos Industriais</h2>
        {{-- Link para o formulário protegido por CSRF (@csrf) --}}
        <a href="{{ route('produtos.create') }}" class="btn">+ Novo Produto</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>SKU</th>
                <th>Nome</th>
                <th>Categoria (1:N)</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th style="text-align: right;">Ação</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produtos as $produto)
                <tr>
                    <td>
                        @if ($produto->imagem)
                            {{-- Imagem pública: disco "public" + caminho salvo na coluna --}}
                            <img src="{{ Storage::url($produto->imagem) }}" alt="{{ $produto->nome }}"
                                 style="width: 42px; height: 42px; object-fit: cover; border-radius: 4px; border: 1px solid #334155;">
                        @else
                            <span style="color: #64748b; font-size: 0.78rem;">sem foto</span>
                        @endif
                    </td>
                    <td><code>{{ $produto->sku }}</code></td>
                    <td><strong>{{ $produto->nome }}</strong></td>
                    {{-- Categoria já carregada com Eager Loading (with('categoria')) --}}
                    <td>{{ $produto->categoria->nome }}</td>
                    <td style="color: #38bdf8; font-weight: bold;">R$ {{ number_format((float)$produto->preco, 2, ',', '.') }}</td>
                    <td>{{ $produto->estoque }} un</td>
                    <td style="text-align: right;">
                        <a href="{{ route('produtos.edit', $produto) }}" class="btn">Editar</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align: center; color: #94a3b8;">Nenhum produto cadastrado.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Paginação (12 por página) gerada pelo ->paginate(12) no Controller --}}
    <div style="margin-top: 18px;">
        {{ $produtos->links() }}
    </div>
</div>
@endsection
