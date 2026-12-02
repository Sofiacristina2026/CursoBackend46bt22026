@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #334155; padding-bottom: 15px;">
        <div>
            <h2 style="margin: 0; color: #38bdf8;">{{ $ordem->codigo }}</h2>
            <span style="color: #94a3b8; font-size: 0.85rem;">
                Abertura em {{ $ordem->data_abertura?->format('d/m/Y') }} | Prazo: {{ $ordem->prazo_limite?->format('d/m/Y') }}
            </span>
        </div>
        <div>
            <x-badge-prioridade :nivel="$ordem->prioridade" />
            <x-badge-status :status="$ordem->status" />
        </div>
    </div>

    <div style="margin-top: 20px;">
        <h4 style="color: #cbd5e1; margin-bottom: 6px;">Descrição Técnica do Chamado:</h4>
        <p style="background: #0f172a; padding: 15px; border-radius: 6px; border: 1px solid #334155; margin-top: 0;">
            {{ $ordem->titulo }}
        </p>
        <p style="color: #94a3b8; font-size: 0.88rem;">
            <strong>Tipo:</strong> {{ $ordem->tipo }} | <strong>Técnico Responsável:</strong> {{ $ordem->tecnico }}
        </p>
    </div>

    {{-- Exibição da máquina associada (1:N) e sua ficha técnica (1:1) --}}
    @if($equipamento)
        <div style="margin-top: 20px; background: #0f172a; padding: 18px; border-radius: 8px; border: 1px solid #334155;">
            <h4 style="margin-top: 0; color: #38bdf8;">Ficha da Máquina Associada:</h4>
            <p style="margin: 5px 0;"><strong>TAG:</strong> {{ $equipamento->tag }} | <strong>Máquina:</strong> {{ $equipamento->nome }}</p>
            <p style="margin: 5px 0;"><strong>Setor Fabril:</strong> {{ $equipamento->setor }} | <strong>Criticidade no Processo:</strong> {{ $equipamento->criticidade }}</p>
            @if($equipamento->fichaTecnica)
                <p style="margin: 5px 0; color: #cbd5e1;">
                    <strong>Ficha Técnica (1:1):</strong> {{ $equipamento->fichaTecnica->fabricante }} {{ $equipamento->fichaTecnica->modelo }}
                    | {{ $equipamento->fichaTecnica->potencia_kw }} kW | {{ $equipamento->fichaTecnica->tensao_v }}V ({{ $equipamento->fichaTecnica->ano_fabricacao }})
                </p>
            @endif
        </div>
    @endif

    {{-- Tabela com itens da relação N:N e atributos extras da tabela pivô --}}
    <h3 style="margin-top: 25px;">Peças Aplicadas (Relacionamento N:N com Tabela Pivô)</h3>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Peça / Insumo</th>
                <th>Qtd Aplicada (Pivô)</th>
                <th>Custo Unitário (Pivô)</th>
                <th style="text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ordem->pecas as $peca)
                @php
                    $subtotal = $peca->pivot->quantidade * $peca->pivot->custo_unitario;
                @endphp
                <tr>
                    <td><code>{{ $peca->codigo }}</code></td>
                    <td><strong>{{ $peca->nome }}</strong></td>
                    <td>{{ $peca->pivot->quantidade }} {{ $peca->unidade }}</td>
                    <td>R$ {{ number_format((float) $peca->pivot->custo_unitario, 2, ',', '.') }}</td>
                    <td style="text-align: right; color: #4ade80; font-weight: bold;">
                        R$ {{ number_format((float) $subtotal, 2, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #94a3b8;">Nenhuma peça aplicada nesta ordem até o momento.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 25px; display: flex; justify-content: space-between;">
        <a href="{{ route('ordens.index') }}" class="btn">← Voltar às Ordens</a>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('ordens.edit', $ordem) }}" class="btn" style="background: #0284c7;">Editar Ordem</a>
            <button id="btn-imprimir" class="btn" style="background: #475569;">🖨️ Imprimir Ordem</button>
        </div>
    </div>
</div>
@endsection

{{-- Injeção do script no @stack('scripts') do layout mestre --}}
@push('scripts')
<script>
    document.getElementById('btn-imprimir')?.addEventListener('click', function() {
        window.print();
    });
</script>
@endpush
