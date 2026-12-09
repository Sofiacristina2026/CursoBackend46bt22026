@extends('layouts.app')

@section('titulo', $produto->exists ? 'Editar Item' : 'Novo Item')

@section('conteudo')
    <div class="pagina-titulo">
        <div>
            <h1>{{ $produto->exists ? 'Editar' : 'Novo' }} <span>Item do Catálogo</span></h1>
            <p class="subtitulo">Campos com <span class="obrigatorio">*</span> são obrigatórios.</p>
        </div>
        <a href="{{ route('produtos.index') }}" class="btn btn-outline">Voltar para o catálogo</a>
    </div>

    <div class="cartao" style="max-width: 860px;">
        <form method="POST"
              action="{{ $produto->exists ? route('produtos.update', $produto) : route('produtos.store') }}">
            @csrf
            @if ($produto->exists)
                @method('PUT')
            @endif

            <div class="form-linha">
                <div class="campo">
                    <label for="nome">Nome <span class="obrigatorio">*</span></label>
                    <input type="text" id="nome" name="nome" value="{{ old('nome', $produto->nome) }}"
                           placeholder="Ex.: Álbum Impresso 40 Fotos" required>
                    @error('nome') <div class="erro-campo">{{ $message }}</div> @enderror
                </div>

                <div class="campo">
                    <label for="categoria">Categoria <span class="obrigatorio">*</span></label>
                    <select id="categoria" name="categoria" required>
                        <option value="">Selecione...</option>
                        @foreach ($categorias as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('categoria', $produto->categoria) === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                    @error('categoria') <div class="erro-campo">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="campo">
                <label for="descricao">Descrição <span class="obrigatorio">*</span></label>
                <textarea id="descricao" name="descricao"
                          placeholder="Descreva o que está incluso neste item..." required>{{ old('descricao', $produto->descricao) }}</textarea>
                @error('descricao') <div class="erro-campo">{{ $message }}</div> @enderror
            </div>

            <div class="form-linha">
                <div class="campo">
                    <label for="tipo">Tipo <span class="obrigatorio">*</span></label>
                    <select id="tipo" name="tipo" required>
                        <option value="">Selecione...</option>
                        @foreach ($tipos as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('tipo', $produto->tipo) === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                    @error('tipo') <div class="erro-campo">{{ $message }}</div> @enderror
                </div>

                <div class="campo">
                    <label for="preco">Preço (R$) <span class="obrigatorio">*</span></label>
                    <input type="number" id="preco" name="preco" step="0.01" min="0.01"
                           value="{{ old('preco', $produto->preco) }}" placeholder="149.90" required>
                    @error('preco') <div class="erro-campo">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-linha">
                <div class="campo" id="campo-duracao">
                    <label for="duracao_minutos">Duração estimada (minutos)</label>
                    <input type="number" id="duracao_minutos" name="duracao_minutos" min="1" max="1440"
                           value="{{ old('duracao_minutos', $produto->duracao_minutos) }}" placeholder="Ex.: 60">
                    <div class="muted">Obrigatório quando o tipo for <strong>Serviço</strong>.</div>
                    @error('duracao_minutos') <div class="erro-campo">{{ $message }}</div> @enderror
                </div>

                <div class="campo" id="campo-estoque">
                    <label for="estoque">Quantidade em estoque</label>
                    <input type="number" id="estoque" name="estoque" min="0"
                           value="{{ old('estoque', $produto->estoque) }}" placeholder="Ex.: 20">
                    <div class="muted">Obrigatório quando o tipo for <strong>Produto</strong>.</div>
                    @error('estoque') <div class="erro-campo">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="campo">
                <label for="status">Status <span class="obrigatorio">*</span></label>
                <select id="status" name="status" required>
                    @foreach ($status as $valor => $rotulo)
                        <option value="{{ $valor }}" @selected(old('status', $produto->status ?: 'ativo') === $valor)>{{ $rotulo }}</option>
                    @endforeach
                </select>
                @error('status') <div class="erro-campo">{{ $message }}</div> @enderror
            </div>

            <div class="form-acoes">
                <button type="submit" class="btn btn-destaque">
                    {{ $produto->exists ? 'Salvar alterações' : 'Adicionar ao catálogo' }}
                </button>
                <a href="{{ route('produtos.index') }}" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const tipo = document.getElementById('tipo');
            const duracao = document.getElementById('duracao_minutos');
            const estoque = document.getElementById('estoque');

            function atualizar() {
                const eServico = tipo.value === 'servico';
                document.getElementById('campo-duracao').style.display = eServico ? 'block' : 'none';
                document.getElementById('campo-estoque').style.display = eServico ? 'none' : 'block';
                duracao.required = eServico;
                estoque.required = !eServico;
                if (!eServico) { duracao.value = ''; }
                if (eServico) { estoque.value = ''; }
            }

            tipo.addEventListener('change', atualizar);
            atualizar();
        })();
    </script>
@endsection
