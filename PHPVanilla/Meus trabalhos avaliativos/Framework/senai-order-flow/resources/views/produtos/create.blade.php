{{-- ====================================================================
     SEMANA 18 — Formulário de CADASTRO de produto

     Técnicas de segurança ensinadas na atividade:
       1) @csrf                  -> token CSRF (sem ele => HTTP 419 Page Expired)
       2) enctype multipart      -> necessário para o upload de imagem
       3) old('campo')           -> preserva o que o usuário digitou ao voltar
       4) @error('campo')        -> exibe a mensagem vinda do Form Request (pt-BR)
       5) @selected(...)         -> re-seleciona a opção escolhida após erro
       6) $errors->any()         -> bloco resumo com TODOS os erros

     ATENÇÃO: a validação de segurança acontece no BACK-END
     (StoreProdutoRequest). O HTML só ajuda na experiência (UX).
     ==================================================================== --}}
@extends('layouts.app')

@section('titulo', 'Cadastrar Novo Produto')

@section('conteudo')
<div class="card" style="max-width: 720px; margin: 0 auto;">

    <h1 style="color: #38bdf8; font-size: 1.4rem; margin-top: 0;">Cadastrar Novo Produto Industrial</h1>

    {{-- BLOCO DE RESUMO: lista todas as mensagens de erro da validação --}}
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

    {{-- enctype="multipart/form-data" é OBRIGATÓRIO para aceitar upload de arquivo --}}
    <form action="{{ route('produtos.store') }}" method="POST" enctype="multipart/form-data">

        {{-- @csrf compila em <input type="hidden" name="_token" value="...">.
             Sem este token, o middleware ValidateCsrfToken bloqueia => 419. --}}
        @csrf

        {{-- ================= CATEGORIA (select) ================= --}}
        <div style="margin-bottom: 16px;">
            <label for="categoria_id" style="display: block; font-weight: 600; color: #cbd5e1;">Categoria</label>
            <select name="categoria_id" id="categoria_id"
                    style="width: 100%; padding: 9px; background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 4px;">
                <option value="">Selecione...</option>
                @foreach ($categorias as $categoria)
                    {{-- @selected re-marcava a opção escolhida depois de uma falha (old()) --}}
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
            {{-- @error exibe a mensagem do Form Request para ESTE campo --}}
            @error('categoria_id')
                <p style="color: #f87171; font-size: 0.8rem; margin: 4px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        {{-- ================= SKU ================= --}}
        <div style="margin-bottom: 16px;">
            <label for="sku" style="display: block; font-weight: 600; color: #cbd5e1;">Código SKU (ex.: PRD-1042)</label>
            {{-- old('sku') = valor digitado anteriormente (sobrevive ao redirecionamento) --}}
            <input type="text" name="sku" id="sku" value="{{ old('sku') }}" placeholder="PRD-1042"
                   style="width: 100%; padding: 9px; background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 4px;">
            @error('sku')
                <p style="color: #f87171; font-size: 0.8rem; margin: 4px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        {{-- ================= NOME ================= --}}
        <div style="margin-bottom: 16px;">
            <label for="nome" style="display: block; font-weight: 600; color: #cbd5e1;">Nome do Produto</label>
            <input type="text" name="nome" id="nome" value="{{ old('nome') }}"
                   style="width: 100%; padding: 9px; background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 4px;">
            @error('nome')
                <p style="color: #f87171; font-size: 0.8rem; margin: 4px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        {{-- ================= PREÇO + ESTOQUE (grid 2 colunas) ================= --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
            <div>
                <label for="preco" style="display: block; font-weight: 600; color: #cbd5e1;">Preço Unitário (R$)</label>
                {{-- step="0.01" aceita centavos; a regra gt:0 barra valores negativos no BACK-END --}}
                <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco') }}"
                       style="width: 100%; padding: 9px; background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 4px;">
                @error('preco')
                    <p style="color: #f87171; font-size: 0.8rem; margin: 4px 0 0;">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="estoque" style="display: block; font-weight: 600; color: #cbd5e1;">Estoque Inicial</label>
                {{-- old('estoque', 0) = valor padrão 0 quando ainda não houve tentativa --}}
                <input type="number" name="estoque" id="estoque" value="{{ old('estoque', 0) }}"
                       style="width: 100%; padding: 9px; background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 4px;">
                @error('estoque')
                    <p style="color: #f87171; font-size: 0.8rem; margin: 4px 0 0;">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- ================= UPLOAD DE IMAGEM ================= --}}
        <div style="margin-bottom: 20px;">
            <label for="imagem" style="display: block; font-weight: 600; color: #cbd5e1;">Foto do Produto (JPG, PNG, WEBP — máx. 2MB)</label>
            {{-- As regras 'image', 'mimes:...' e 'max:2048' bloqueiam arquivos .php/.txt
                 maliciosos enviados direto via Postman/cURL (fora do navegador) --}}
            <input type="file" name="imagem" id="imagem"
                   style="width: 100%; padding: 7px; background: #0f172a; color: #f8fafc; border: 1px solid #334155; border-radius: 4px;">
            @error('imagem')
                <p style="color: #f87171; font-size: 0.8rem; margin: 4px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                style="background: #0284c7; color: white; padding: 10px 22px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
            Salvar Produto
        </button>
    </form>

    <div style="margin-top: 20px;">
        <a href="{{ route('produtos.index') }}" class="btn">← Voltar ao Catálogo</a>
    </div>
</div>
@endsection
