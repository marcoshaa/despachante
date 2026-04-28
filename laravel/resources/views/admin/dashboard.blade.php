@extends('layouts.app')
@section('title', 'Admin — Despachante SaaS')

@push('styles')
<style>
    h1 { font-size: 1.3rem; font-weight: 600; margin-bottom: 20px; }
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px; margin-bottom: 24px; }
    .stat-card { background: #1e2330; border: 1px solid #2d3748; border-radius: 10px; padding: 16px; }
    .stat-label { font-size: 0.72rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 6px; }
    .stat-value { font-size: 1.5rem; font-weight: 700; color: #f8fafc; }
    .stat-sub { font-size: 0.78rem; color: #475569; margin-top: 2px; }
    .card { background: #1e2330; border: 1px solid #2d3748; border-radius: 10px; padding: 20px; margin-bottom: 16px; }
    .section-label { font-size: 0.72rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 14px; }
    table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    th { text-align: left; font-size: 0.72rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.06em; padding: 0 0 10px; border-bottom: 1px solid #2d3748; }
    td { padding: 10px 0; border-bottom: 1px solid #1a2030; color: #e2e8f0; vertical-align: middle; }
    tr:last-child td { border-bottom: none; }
    .badge { display: inline-block; font-size: 0.7rem; padding: 2px 8px; border-radius: 10px; font-weight: 600; }
    .badge-veiculo { background: #1e3a5f; color: #60a5fa; }
    .badge-cnh     { background: #2d1f5e; color: #a78bfa; }
    .badge-combo   { background: #1f3b2a; color: #4ade80; }
    .receita { color: #4ade80; font-weight: 600; }
    a { color: #60a5fa; text-decoration: none; font-size: 0.85rem; }
    a:hover { text-decoration: underline; }
</style>
@endpush

@section('content')
<h1>Painel Admin</h1>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Clientes</div>
        <div class="stat-value">{{ $stats['total_clientes'] }}</div>
        <div class="stat-sub">{{ $stats['clientes_ativos'] }} ativos</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Consultas hoje</div>
        <div class="stat-value">{{ $stats['consultas_hoje'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Consultas no mês</div>
        <div class="stat-value">{{ $stats['consultas_mes'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Receita hoje</div>
        <div class="stat-value receita">R$ {{ number_format($stats['receita_hoje'] / 100, 2, ',', '.') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Receita no mês</div>
        <div class="stat-value receita">R$ {{ number_format($stats['receita_mes'] / 100, 2, ',', '.') }}</div>
    </div>
</div>

<div class="card">
    <p class="section-label">Por tipo — mês atual</p>
    <table>
        <thead><tr><th>Tipo</th><th>Consultas</th><th>Receita</th></tr></thead>
        <tbody>
            @foreach($consultasPorTipo as $item)
            <tr>
                <td><span class="badge badge-{{ $item->type }}">{{ ucfirst($item->type) }}</span></td>
                <td>{{ $item->total }}</td>
                <td class="receita">R$ {{ number_format($item->receita / 100, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card">
    <p class="section-label">Últimas consultas <a href="{{ route('admin.users.index') }}" style="float:right;">Ver clientes →</a></p>
    <table>
        <thead><tr><th>Cliente</th><th>Tipo</th><th>Placa / CPF</th><th>Valor</th><th>Data</th></tr></thead>
        <tbody>
            @foreach($ultimasConsultas as $c)
            <tr>
                <td>{{ $c->user->name ?? '—' }}</td>
                <td><span class="badge badge-{{ $c->type }}">{{ $c->typeLabel() }}</span></td>
                <td>{{ $c->input_placa ?? $c->input_cpf ?? '—' }}</td>
                <td class="receita">{{ $c->costFormatted() }}</td>
                <td>{{ $c->created_at->format('d/m H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
