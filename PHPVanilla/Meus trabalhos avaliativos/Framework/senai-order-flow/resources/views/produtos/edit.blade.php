{{-- ====================================================================
     SEMANA 18 — Formulário de EDIÇÃO de produto

     DIFERENÇAS em relação ao cadastro:
       1) @method('PUT')  -> o formulário usa POST + método falsificado,
          porque HTML não tem <form method="PUT">. O Laravel lê o campo
          _method e trata como PUT (rota produtos.update).
       2) action aponta para produtos.update com o id do produto.
       3) Os inputs vêm PRÉ-PREENCHIDOS com os dados atuais ($produto->...).
       4) O unique do SKU usa ->ignore($produto) no UpdateProdutoRequest,
          permitindo manter o mesmo SKU sem falso erro de duplicidade.
     ==================================================================== --}}
@extends('layouts.app')

@section('titulo', 'Editar Produto')

@section('conteudo')
<div class="card" style="max-width: 720px; margin: 0 auto;">

    <h1 style="color: #38bdf8; font-size: 1.4rem; margin-top: 0;">Editar: {{ $produto->nome }}</h1>

    {{-- Resumo de erros da validação (mesmo padrão do cadastro) --}}
    @if ($errors->any())
        <div style="margin-bottom: 18px; padding: 14px; background: #7f1d1d; border: 1px solid #ef4444; color: #fecaca; border-radius: 6px;">
            <strong>Corrija os erros abaixo antes de continuar:</strong>
            <ul style="margin: 8px 0 0; padding-left: 20px;">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produtos.update', $produto) }}" method="POST" enctype="multipart/form-data">
        @csrf                {{-- Token CSRF obrigatório em toda requisição mutante --}}

        {{-- @method('PUT') finge um PUT: o Laravel converte POST -> PUT na rota --}}
        @method('PUT')

        {{-- ================= CATEGORIA ================= --}}
        <div style="margin-bottom: 16px;">
            <label for="categoria_id" style="display: block; font-weight: 600; color: #cbd5e1;">Categoria</label>
            <select name="categoria_id" id="categoria_id"
                    style="width: 100%; padding: 9px; background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 4px;">
                <option value="">Selecione...</option>
                @foreach ($categorias as $categoria)
                    {{-- Seleciona: o valor antigo (se houve erro) OU o valor atual do registro --}}
                    <option value="{{ $categoria->id }}"
                            @selected(old('categoria_id', $produto->categoria_id) == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id')
                <p style="color: #f87171; font-size: 0.8rem; margin: 4px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        {{-- ================= SKU ================= --}}
        <div style="margin-bottom: 16px;">
            <label for="sku" style="display: block; font-weight: 600; color: #cbd5e1;">Código SKU (ex.: PRD-1042)</label>
            <input type="text" name="sku" id="sku" value="{{ old('sku', $produto->sku) }}"
                   style="width: 100%; padding: 9px; background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 4px;">
            @error('sku')
                <p style="color: #f87171; font-size: 0.8rem; margin: 4px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        {{-- ================= NOME ================= --}}
        <div style="margin-bottom: 16px;">
            <label for="nome" style="display: block; font-weight: 600; color: #cbd5e1;">Nome do Produto</label>
            <input type="text" name="nome" id="nome" value="{{ old('nome', $produto->nome) }}"
                   style="width: 100%; padding: 9px; background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 4px;">
            @error('nome')
                <p style="color: #f87171; font-size: 0.8rem; margin: 4px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        {{-- ================= PREÇO + ESTOQUE ================= --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
            <div>
                <label for="preco" style="display: block; font-weight: 600; color: #cbd5e1;">Preço Unitário (R$)</label>
                <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco', $produto->preco) }}"
                       style="width: 100%; padding: 9px; background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 4px;">
                @error('preco')
                    <p style="color: #f87171; font-size: 0.8rem; margin: 4px 0 0;">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="estoque" style="display: block; font-weight: 600; color: #cbd5e1;">Estoque</label>
                <input type="number" name="estoque" id="estoque" value="{{ old('estoque', $produto->estoque) }}"
                       style="width: 100%; padding: 9px; background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 4px;">
                @error('estoque')
                    <p style="color: #f87171; font-size: 0.8rem; margin: 4px 0 0;">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- ================= IMAGEM (opcional na edição) ================= --}}
        <div style="margin-bottom: 20px;">
            <label for="imagem" style="display: block; font-weight: 600; color: #cbd5e1;">Foto do Produto (JPG, PNG, WEBP — máx. 2MB)</label>

            @if ($produto->imagem)
                <div style="margin-bottom: 8px;">
                    <img src="{{ Storage::url($produto->imagem) }}" alt="{{ $produto->nome }}"
                         style="width: 70px; height: 70px; object-fit: cover; border-radius: 4px; border: 1px solid #334155;">
                    <span style="color: #94a3b8; font-size: 0.8rem; margin-left: 8px;">
                        Foto atual — enviar outra substitui (a antiga é apagada do disco)
                    </span>
                </div>
            @endif

            {{-- Se enviar foto nova, o Controller apaga a antiga e grava a nova --}}
            <input type="file" name="imagem" id="imagem"
                   style="width: 100%; padding: 7px; background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 4px;">
            @error('imagem')
                <p style="color: #f87171; font-size: 0.8rem; margin: 4px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                style="background: #0284c7; color: white; padding: 10px 22px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
            Atualizar Produto
        </button>
    </form>

    <div style="margin-top: 20px;">
        <a href="{{ route('produtos.index') }}" class="btn">← Voltar ao Catálogo</a>
    </div>
</div>
@endsection
