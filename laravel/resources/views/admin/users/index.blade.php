@extends('layouts.app')
@section('title', 'Clientes — Admin')

@push('styles')
<style>
    h1 { font-size: 1.3rem; font-weight: 600; margin-bottom: 20px; }
    .card { background: #1e2330; border: 1px solid #2d3748; border-radius: 10px; padding: 20px; }
    table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    th { text-align: left; font-size: 0.72rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.06em; padding: 0 0 10px; border-bottom: 1px solid #2d3748; }
    td { padding: 10px 0; border-bottom: 1px solid #1a2030; color: #e2e8f0; vertical-align: middle; }
    tr:last-child td { border-bottom: none; }
    .saldo { color: #4ade80; font-weight: 600; }
    .badge-ok   { background: #14532d; color: #4ade80; display:inline-block; padding:2px 8px; border-radius:10px; font-size:0.72rem; font-weight:700; }
    .badge-off  { background: #3b1f1f; color: #f87171; display:inline-block; padding:2px 8px; border-radius:10px; font-size:0.72rem; font-weight:700; }
    a { color: #60a5fa; text-decoration: none; }
    a:hover { text-decoration: underline; }
</style>
@endpush

@section('content')
<h1>Clientes</h1>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Saldo</th>
                <th>Consultas</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td class="saldo">{{ $user->balanceFormatted() }}</td>
                <td>{{ $user->consultas_count }}</td>
                <td>
                    @if($user->active)
                        <span class="badge-ok">Ativo</span>
                    @else
                        <span class="badge-off">Suspenso</span>
                    @endif
                </td>
                <td><a href="{{ route('admin.users.show', $user) }}">Ver →</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top:16px;">{{ $users->links() }}</div>
</div>
@endsection
