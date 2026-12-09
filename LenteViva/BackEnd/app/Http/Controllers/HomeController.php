<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Painel inicial com os indicadores dos 3 pilares.
 */
class HomeController extends Controller
{
    public function index(): View
    {
        $hoje = now()->toDateString();

        $proximos = Agendamento::query()
            ->with(['cliente:id,nome', 'recurso:id,nome,tipo'])
            ->where('data', '>=', $hoje)
            ->whereIn('status', ['pendente', 'confirmado'])
            ->orderBy('data')
            ->orderBy('horario_inicio')
            ->limit(6)
            ->get();

        return view('home', [
            'totalClientes' => Cliente::count(),
            'totalProdutos' => Produto::ativos()->count(),
            'agendamentosMes' => Agendamento::whereMonth('data', now()->month)
                ->whereYear('data', now()->year)
                ->count(),
            'pendentes' => Agendamento::where('status', 'pendente')->count(),
            'proximos' => $proximos,
            'usuario' => Auth::user(),
        ]);
    }
}
