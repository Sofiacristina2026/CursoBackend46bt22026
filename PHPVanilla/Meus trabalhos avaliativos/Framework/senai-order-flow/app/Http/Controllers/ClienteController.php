<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Contracts\View\View;

/**
 * SEMANA 17 — ClienteController (Carteira de Clientes e Crédito 1:1).
 *
 * Demonstra o relacionamento 1:1 (perfilFinanceiro) e o 1:N (pedidos)
 * carregados com Eager Loading — nenhuma query extra por cliente na Blade.
 */
final class ClienteController extends Controller
{
    /**
     * Lista clientes com perfil financeiro (1:1) e contagem de pedidos (1:N).
     *
     * Otimizações aplicadas:
     *  - with('perfilFinanceiro')     -> 1 query extra no total (WHERE IN)
     *  - withCount('pedidos')         -> coluna virtual $cliente->pedidos_count
     *                                     calculada com COUNT(*) no banco
     *  - orderBy('razao_social')      -> ordenação alfabética já no SQL
     *
     * Sem essas técnicas, a listagem disparamia 1 + (2 x nº de clientes) queries.
     */
    public function index(): View
    {
        $clientes = Cliente::with('perfilFinanceiro')   // relação 1:1 eager
            ->withCount('pedidos')                      // agregação leve (1:N)
            ->orderBy('razao_social')                   // ordenação no banco
            ->get();                                    // 1 consulta principal

        return view('clientes.index', [
            'clientes' => $clientes,
            'titulo'   => 'Carteira de Clientes Industriais Homologados',
        ]);
    }
}
