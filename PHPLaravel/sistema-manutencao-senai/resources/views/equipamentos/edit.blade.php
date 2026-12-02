@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')
<div class="card" style="max-width: 650px; margin: 0 auto;">
    <h2>{{ $titulo }}</h2>

    {{-- Bloco resumido de erros retornados pelo UpdateEquipamentoRequest --}}
    @if ($errors->any())
        <div class="alerta-erros">
            <strong>Corrija os erros abaixo antes de continuar:</strong>
            <ul style="margin: 6px 0 0 18px; padding: 0;">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulário de edição com @csrf, @method('PUT') e enctype para troca opcional de foto --}}
    <form action="{{ route('equipamentos.update', $equipamento) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label for="tag" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">TAG do Patrimônio (ex.: CNC-01)</label>
            <input type="text" id="tag" name="tag" value="{{ old('tag', $equipamento->tag) }}" required placeholder="Ex.: CNC-01" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
            @error('tag')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="nome" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Nome do Equipamento</label>
            <input type="text" id="nome" name="nome" value="{{ old('nome', $equipamento->nome) }}" required placeholder="Ex.: Torno CNC 5 Eixos Romi" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
            @error('nome')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="setor" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Setor Fabril</label>
            <input type="text" id="setor" name="setor" value="{{ old('setor', $equipamento->setor) }}" required placeholder="Ex.: Usinagem" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
            @error('setor')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="criticidade" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Criticidade</label>
            <select id="criticidade" name="criticidade" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
                @foreach(['BAIXA', 'MEDIA', 'ALTA', 'CRITICA'] as $nivel)
                    <option value="{{ $nivel }}" @selected(old('criticidade', $equipamento->criticidade) === $nivel)>{{ $nivel }}</option>
                @endforeach
            </select>
            @error('criticidade')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="status" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Status Operacional</label>
            <select id="status" name="status" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
                @foreach(['OPERANDO', 'MANUTENCAO', 'PARADO'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $equipamento->status) === $st)>{{ $st }}</option>
                @endforeach
            </select>
            @error('status')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="imagem" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Substituir Foto do Equipamento (opcional)</label>
            @if($equipamento->imagem)
                <div style="margin-bottom: 8px;">
                    <img src="{{ asset('storage/' . $equipamento->imagem) }}" alt="Foto atual" class="img-miniatura">
                </div>
            @endif
            <input type="file" id="imagem" name="imagem" accept="image/*" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
            @error('imagem')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 25px;">
            <a href="{{ route('equipamentos.index') }}" style="color: #94a3b8; text-decoration: none;">← Cancelar</a>
            <button type="submit" class="btn btn-success">Salvar Alterações</button>
        </div>
    </form>
</div>
@endsection
