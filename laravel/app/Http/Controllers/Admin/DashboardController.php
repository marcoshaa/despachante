<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consulta;
use App\Models\User;
use App\Models\CreditTransaction;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_clientes'  => User::where('role', 'client')->count(),
            'clientes_ativos' => User::where('role', 'client')->where('active', true)->count(),
            'consultas_hoje'  => Consulta::whereDate('created_at', today())->count(),
            'consultas_mes'   => Consulta::whereMonth('created_at', now()->month)->count(),
            'receita_hoje'    => Consulta::whereDate('created_at', today())->sum('cost_charged'),
            'receita_mes'     => Consulta::whereMonth('created_at', now()->month)->sum('cost_charged'),
        ];

        $consultasPorTipo = Consulta::whereMonth('created_at', now()->month)
            ->select('type', DB::raw('count(*) as total'), DB::raw('sum(cost_charged) as receita'))
            ->groupBy('type')
            ->get();

        $ultimasConsultas = Consulta::with('user:id,name')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'consultasPorTipo', 'ultimasConsultas'));
    }
}
