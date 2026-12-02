{{-- ====================================================================
     SEMANA 17 — COMPONENTE ANÔNIMO: cartão de KPI (indicador numérico)

     Exibe um rótulo + um número grande (faturamento, total de pedidos...).

     Uso em qualquer view:
         <x-card-kpi
             rotulo="Faturamento Aprovado"
             valor="R$ 6.400,00"
             cor="#4ade80"
         />

     Observação: é apenas estilização — os valores vêm calculados
     no Controller com métodos agregadores (count, sum, avg...).
 ==================================================================== --}}

{{-- Propriedades aceitas: rótulo, valor e cor do número --}}
@props(['rotulo', 'valor', 'cor' => '#38bdf8'])

<div style="background: #0f172a; padding: 18px; border-radius: 8px; border: 1px solid #334155; text-align: center;">
    {{-- Rótulo pequeno e apagado no topo --}}
    <span style="font-size: 0.78rem; color: #94a3b8; font-weight: bold;">{{ $rotulo }}</span>

    {{-- Valor grande em destaque (cor configurável) --}}
    <strong style="display: block; font-size: 1.8rem; color: {{ $cor }}; margin-top: 6px;">{{ $valor }}</strong>
</div>
