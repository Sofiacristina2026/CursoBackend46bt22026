{{-- ====================================================================
     SEMANA 17 — COMPONENTE ANÔNIMO: badge de status (etiqueta colorida)

     Componentes Blade ficam em resources/views/components/ e são invocados
     com a sintaxe <x-nome-do-arquivo>. Este recebe UMA propriedade "status":

         <x-badge-status :status="$pedido->status" />

     O ":" antes de status diz ao Blade que é uma EXPRESSÃO PHP
     (sem dois-pontos seria a string literal "status").
 ==================================================================== --}}

{{-- @props declara as propriedades aceitas pelo componente --}}
@props(['status'])

@php
    // Paleta de cores conforme o valor do status (match = switch do PHP 8)
    $config = match(strtoupper((string)$status)) {
        'APROVADO', 'FATURADO', 'VIP' => ['fundo' => '#166534', 'texto' => '#bbf7d0'], // verde
        'PENDENTE'                     => ['fundo' => '#854d0e', 'texto' => '#fef08a'], // âmbar
        'CANCELADO', 'BLOQUEADO'       => ['fundo' => '#991b1b', 'texto' => '#fecaca'], // vermelho
        default                        => ['fundo' => '#334155', 'texto' => '#cbd5e1'], // cinza (fallback)
    };
@endphp

{{-- Etiqueta com cores dinâmicas interplicadas no style --}}
<span style="background: {{ $config['fundo'] }}; color: {{ $config['texto'] }}; padding: 3px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold;">
    {{ $status }}
</span>
