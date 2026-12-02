<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\OrdemServico;
use Illuminate\Contracts\View\View;

/**
 * Controller do painel executivo com indicadores em tempo real e Local Scopes.
 */
final class DashboardController extends Controller
{
    /**
     * Exibe os KPIs de manutenção utilizando agregadores SQL e Local Scopes.
     */
    public function index(): View
    {
        return view('dashboard.index', [
            'totalEquipamentos' => Equipamento::count(),
            'equipamentosOperando' => Equipamento::where('status', 'OPERANDO')->count(),
            // Uso de Local Scopes definidos no modelo OrdemServico
            'ordensAbertas' => OrdemServico::abertas()->count(),
            'ordensCriticas' => OrdemServico::criticas()->count(),
            'ultimasOrdens' => OrdemServico::with('equipamento')->recentes()->take(3)->get(),
        ]);
    }
}
