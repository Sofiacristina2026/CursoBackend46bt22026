<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * SEMANA 17 — PedidoController (Gestão de Pedidos B2B).
 *
 * FOCO DA SEMANA: aniquilar o PROBLEMA N+1 com EAGER LOADING.
 *
 * O erro clássico seria:
 *   $pedidos = Pedido::all();                 // 1 query
 *   // e na Blade: $pedido->cliente->...       // +1 query POR PEDIDO (N+1!)
 *
 * A solução profissional usada aqui:
 *   Pedido::with(['cliente.perfilFinanceiro', 'produtos.categoria'])
 * carrega tudo em LOTE com poucas queries usando WHERE IN (...).
 */
final class PedidoController extends Controller
{
    /**
     * Lista os pedidos corporativos com Eager Loading (Zero N+1).
     *
     * Consultas executadas (otimizadas):
     *   1) SELECT * FROM pedidos ORDER BY data_pedido DESC LIMIT 10;
     *   2) SELECT * FROM clientes WHERE id IN (...)          <- eager do cliente
     *   3) SELECT * FROM perfis_financeiros WHERE cliente_id IN (...)
     *   4) SELECT * FROM produtos / categorias (pivô + categorias)
     *   5) SELECT COUNT(*) ... (withCount('produtos'))
     * Ou seja: nº fixo de queries, independente de quantos pedidos existirem.
     */
    public function index(Request $request): View
    {
        // Filtro opcional de status vindo da query string (?status=aprovado)
        $statusFiltro = (string) $request->query('status', '');

        // EAGER LOADING ANINHADO (notação de ponto):
        //  - cliente.perfilFinanceiro  -> relacionamento 1:1 dentro do 1:N
        //  - produtos.categoria        -> categoria de cada produto do pivô
        // withCount('produtos') cria a coluna virtual $pedido->produtos_count
        //   contando itens SEM carregar os produtos de verdade (agregação leve).
        $query = Pedido::with(['cliente.perfilFinanceiro', 'produtos.categoria'])
            ->withCount('produtos');

        // Filtro condicional: só aplica o WHERE se o usuário escolheu um status
        if ($statusFiltro !== '') {
            $query->where('status', strtoupper($statusFiltro));
        }

        // recentes() = LOCAL SCOPE definido no modelo (orderByDesc data_pedido)
        $pedidos = $query->recentes()->paginate(10);

        return view('pedidos.index', [
            'pedidos'       => $pedidos,
            'statusFiltro'  => $statusFiltro,
            // Agregador leve: o SUM roda NO BANCO, não no PHP
            'totalFaturado' => (float) Pedido::aprovados()->sum('valor_total'),
            'totalPedidos'  => Pedido::count(),
        ]);
    }

    /**
     * Exibe a ficha detalhada do pedido com os itens da tabela PIVÔ.
     *
     * firstWhere() = busca o PRIMEIRO registro que atende ao critério
     * (aqui o número comercial único do pedido).
     * abort_if() dispara 404 automaticamente caso não encontre.
     */
    public function show(string $numero): View
    {
        // Mesmo Eager Loading da listagem, evitando N+1 também no detalhe
        $pedido = Pedido::with(['cliente.perfilFinanceiro', 'produtos.categoria'])
            ->firstWhere('numero_pedido', $numero);

        // Se não existir, responde HTTP 404 com mensagem amigável
        abort_if(!$pedido, 404, 'Pedido industrial não localizado.');

        return view('pedidos.show', [
            'pedido' => $pedido,
            'titulo' => "Detalhamento: {$pedido->numero_pedido}",
        ]);
    }
}
