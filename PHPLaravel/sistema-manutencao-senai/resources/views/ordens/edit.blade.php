@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')
<div class="card" style="max-width: 650px; margin: 0 auto;">
    <h2>{{ $titulo }}</h2>
    <p style="color: #94a3b8; font-size: 0.85rem;">Edite os dados técnicos da ordem de manutenção.</p>

    {{-- Exibe resumo de validação do UpdateOrdemServicoRequest --}}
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

    <form action="{{ route('ordens.update', $ordem) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label for="titulo" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Título da Ocorrência</label>
            <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $ordem->titulo) }}" required placeholder="Ex.: Superaquecimento do mancal frontal" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
            @error('titulo')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="equipamento_id" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Equipamento Alvo</label>
            <select id="equipamento_id" name="equipamento_id" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
                <option value="">-- Selecione a Máquina --</option>
                @foreach($equipamentos as $e)
                    <option value="{{ $e->id }}" @selected(old('equipamento_id', $ordem->equipamento_id) == $e->id)>{{ $e->tag }} - {{ $e->nome }} ({{ $e->setor }})</option>
                @endforeach
            </select>
            @error('equipamento_id')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="tipo" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Tipo de Manutenção</label>
            <select id="tipo" name="tipo" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
                <option value="PREVENTIVA" @selected(old('tipo', $ordem->tipo) === 'PREVENTIVA')>Preventiva</option>
                <option value="CORRETIVA" @selected(old('tipo', $ordem->tipo) === 'CORRETIVA')>Corretiva</option>
                <option value="PREDITIVA" @selected(old('tipo', $ordem->tipo) === 'PREDITIVA')>Preditiva</option>
            </select>
            @error('tipo')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="prioridade" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Grau de Prioridade</label>
            <select id="prioridade" name="prioridade" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
                <option value="BAIXA" @selected(old('prioridade', $ordem->prioridade) === 'BAIXA')>Baixa (Rotina preventiva)</option>
                <option value="MEDIA" @selected(old('prioridade', $ordem->prioridade) === 'MEDIA')>Média (Atendimento em até 48h)</option>
                <option value="ALTA" @selected(old('prioridade', $ordem->prioridade) === 'ALTA')>Alta (Risco potencial de parada)</option>
                <option value="CRITICA" @selected(old('prioridade', $ordem->prioridade) === 'CRITICA')>Crítica (Linha parada / Emergência)</option>
            </select>
            @error('prioridade')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="status" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Status da Ordem</label>
            <select id="status" name="status" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
                <option value="ABERTA" @selected(old('status', $ordem->status) === 'ABERTA')>Aberta</option>
                <option value="EM_ANDAMENTO" @selected(old('status', $ordem->status) === 'EM_ANDAMENTO')>Em Andamento</option>
                <option value="CONCLUIDA" @selected(old('status', $ordem->status) === 'CONCLUIDA')>Concluída</option>
            </select>
            @error('status')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="tecnico" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Técnico Responsável</label>
            <input type="text" id="tecnico" name="tecnico" value="{{ old('tecnico', $ordem->tecnico) }}" required placeholder="Ex.: Carlos Eduardo" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
            @error('tecnico')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="prazo_limite" style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Prazo Limite</label>
            <input type="date" id="prazo_limite" name="prazo_limite" value="{{ old('prazo_limite', $ordem->prazo_limite?->format('Y-m-d')) }}" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
            @error('prazo_limite')
                <p class="erro-campo">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 25px;">
            <a href="{{ route('ordens.index') }}" style="color: #94a3b8; text-decoration: none; font-size: 0.9rem;">← Cancelar</a>
            <button type="submit" class="btn btn-success">Salvar Alterações</button>
        </div>
    </form>
</div>
@endsection
