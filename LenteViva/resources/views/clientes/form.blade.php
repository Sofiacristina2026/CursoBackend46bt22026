@extends('layouts.app')

@section('titulo', $cliente->exists ? 'Editar Cliente' : 'Novo Cliente')

@section('conteudo')
    <div class="pagina-titulo">
        <div>
            <h1>{{ $cliente->exists ? 'Editar' : 'Novo' }} <span>Cliente</span></h1>
            <p class="subtitulo">Campos com <span class="obrigatorio">*</span> são obrigatórios.</p>
        </div>
        <a href="{{ route('clientes.index') }}" class="btn btn-outline">Voltar para a listagem</a>
    </div>

    <div class="cartao" style="max-width: 860px;">
        <form method="POST"
              action="{{ $cliente->exists ? route('clientes.update', $cliente) : route('clientes.store') }}">
            @csrf
            @if ($cliente->exists)
                @method('PUT')
            @endif

            <div class="form-linha">
                <div class="campo">
                    <label for="nome">Nome completo <span class="obrigatorio">*</span></label>
                    <input type="text" id="nome" name="nome" value="{{ old('nome', $cliente->nome) }}"
                           placeholder="Ex.: Maria da Silva" required>
                    @error('nome') <div class="erro-campo">{{ $message }}</div> @enderror
                </div>

                <div class="campo">
                    <label for="email">E-mail <span class="obrigatorio">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $cliente->email) }}"
                           placeholder="cliente@email.com" required>
                    @error('email') <div class="erro-campo">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-linha">
                <div class="campo">
                    <label for="telefone">Telefone <span class="obrigatorio">*</span></label>
                    <input type="text" id="telefone" name="telefone" value="{{ old('telefone', $cliente->telefone) }}"
                           placeholder="(11) 98765-4321" required>
                    @error('telefone') <div class="erro-campo">{{ $message }}</div> @enderror
                </div>

                <div class="campo">
                    <label for="cpf">CPF</label>
                    <input type="text" id="cpf" name="cpf" value="{{ old('cpf', $cliente->cpf) }}"
                           placeholder="123.456.789-00">
                    @error('cpf') <div class="erro-campo">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-linha">
                <div class="campo">
                    <label for="data_nascimento">Data de nascimento</label>
                    <input type="date" id="data_nascimento" name="data_nascimento"
                           value="{{ old('data_nascimento', $cliente->data_nascimento?->format('Y-m-d')) }}">
                    @error('data_nascimento') <div class="erro-campo">{{ $message }}</div> @enderror
                </div>

                <div class="campo">
                    <label for="tipo_ensaio_preferido">Tipo de ensaio preferido <span class="obrigatorio">*</span></label>
                    <select id="tipo_ensaio_preferido" name="tipo_ensaio_preferido" required>
                        <option value="">Selecione...</option>
                        @foreach ($tiposEnsaio as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('tipo_ensaio_preferido', $cliente->tipo_ensaio_preferido) === $valor)>
                                {{ $rotulo }}
                            </option>
                        @endforeach
                    </select>
                    @error('tipo_ensaio_preferido') <div class="erro-campo">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="campo">
                <label for="observacoes">Observações</label>
                <textarea id="observacoes" name="observacoes"
                          placeholder="Preferências, restrições, contato adicional...">{{ old('observacoes', $cliente->observacoes) }}</textarea>
                @error('observacoes') <div class="erro-campo">{{ $message }}</div> @enderror
            </div>

            <div class="form-acoes">
                <button type="submit" class="btn btn-destaque">
                    {{ $cliente->exists ? 'Salvar alterações' : 'Cadastrar cliente' }}
                </button>
                <a href="{{ route('clientes.index') }}" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
