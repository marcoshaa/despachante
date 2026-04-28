@extends('layouts.app')
@section('title', $user->name . ' — Admin')

@push('styles')
<style>
    h1 { font-size: 1.3rem; font-weight: 600; margin-bottom: 4px; }
    .subtitle { font-size: 0.85rem; color: #64748b; margin-bottom: 24px; }
    .card { background: #1e2330; border: 1px solid #2d3748; border-radius: 10px; padding: 20px; margin-bottom: 16px; }
    .section-label { font-size: 0.72rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 14px; }
    .info-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 10px; margin-bottom: 16px; }
    .info-item { background: #161b27; border: 1px solid #2d3748; border-radius: 8px; padding: 12px; }
    .info-chave { font-size: 0.72rem; color: #64748b; margin-bottom: 3px; }
    .info-valor { font-size: 0.92rem; color: #f1f5f9; font-weight: 500; }
    table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
    th { text-align: left; font-size: 0.72rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.06em; padding: 0 0 10px; border-bottom: 1px solid #2d3748; }
    td { padding: 9px 0; border-bottom: 1px solid #1a2030; color: #e2e8f0; }
    tr:last-child td { border-bottom: none; }
    .receita { color: #4ade80; font-weight: 600; }
    .debito-tx { color: #f87171; font-weight: 600; }
    input[type="number"], input[type="text"] { background: #0f1117; border: 1px solid #374151; border-radius: 6px; padding: 8px 12px; font-size: 0.9rem; color: #f1f5f9; outline: none; width: 100%; margin-bottom: 10px; }
    .btn { background: #3b82f6; color: #fff; border: none; border-radius: 6px; padding: 9px 22px; font-size: 0.88rem; font-weight: 600; cursor: pointer; }
    .btn:hover { background: #2563eb; }
    .btn-danger { background: #7f1d1d; color: #fca5a5; border: 1px solid #991b1b; border-radius: 6px; padding: 9px 22px; font-size: 0.88rem; font-weight: 600; cursor: pointer; }
    .btn-danger:hover { background: #991b1b; }
    .form-row { display: flex; gap: 10px; align-items: flex-end; }
    .form-group { flex: 1; }
    label { display: block; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 6px; }
    a { color: #60a5fa; text-decoration: none; font-size: 0.85rem; }
</style>
@endpush

@section('content')
<a href="{{ route('admin.users.index') }}">← Voltar</a>
<h1 style="margin-top:12px;">{{ $user->name }}</h1>
<p class="subtitle">{{ $user->email }} · {{ $user->phone ?? 'sem telefone' }}</p>

<div class="info-grid">
    <div class="info-item"><div class="info-chave">Saldo</div><div class="info-valor" style="color:#4ade80;">{{ $user->balanceFormatted() }}</div></div>
    <div class="info-item"><div class="info-chave">Status</div><div class="info-valor">{{ $user->active ? 'Ativo' : 'Suspenso' }}</div></div>
    <div class="info-item"><div class="info-chave">Cadastro</div><div class="info-valor">{{ $user->created_at->format('d/m/Y') }}</div></div>
    <div class="info-item"><div class="info-chave">Total consultas</div><div class="info-valor">{{ $consultas->total() }}</div></div>
</div>

{{-- Adicionar créditos --}}
<div class="card">
    <p class="section-label">Adicionar Créditos</p>
    <form method="POST" action="{{ route('admin.users.credits', $user) }}">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Valor (em centavos) — ex: 5000 = R$50,00</label>
                <input type="number" name="amount" min="100" step="100" placeholder="5000" required>
            </div>
            <div class="form-group">
                <label>Descrição</label>
                <input type="text" name="description" placeholder="Recarga via PIX" required>
            </div>
            <button type="submit" class="btn">Adicionar</button>
        </div>
    </form>
</div>

{{-- Toggle ativo --}}
<div class="card">
    <p class="section-label">Acesso</p>
    <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
        @csrf
        @if($user->active)
            <button type="submit" class="btn-danger">Suspender cliente</button>
        @else
            <button type="submit" class="btn">Reativar cliente</button>
        @endif
    </form>
</div>

{{-- Consultas --}}
<div class="card">
    <p class="section-label">Consultas</p>
    <table>
        <thead><tr><th>Tipo</th><th>Placa / CPF</th><th>Valor</th><th>Status</th><th>Data</th></tr></thead>
        <tbody>
            @foreach($consultas as $c)
            <tr>
                <td>{{ $c->typeLabel() }}</td>
                <td>{{ $c->input_placa ?? $c->input_cpf ?? '—' }}</td>
                <td class="receita">{{ $c->costFormatted() }}</td>
                <td>{{ $c->status }}</td>
                <td>{{ $c->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:12px;">{{ $consultas->links() }}</div>
</div>

{{-- Transações de crédito --}}
<div class="card">
    <p class="section-label">Extrato de Créditos</p>
    <table>
        <thead><tr><th>Tipo</th><th>Valor</th><th>Saldo após</th><th>Descrição</th><th>Data</th></tr></thead>
        <tbody>
            @foreach($transacoes as $tx)
            <tr>
                <td>{{ $tx->type === 'credit' ? 'Entrada' : 'Saída' }}</td>
                <td class="{{ $tx->type === 'credit' ? 'receita' : 'debito-tx' }}">{{ $tx->amountFormatted() }}</td>
                <td>R$ {{ number_format($tx->balance_after / 100, 2, ',', '.') }}</td>
                <td>{{ $tx->description }}</td>
                <td>{{ $tx->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:12px;">{{ $transacoes->links() }}</div>
</div>
@endsection
