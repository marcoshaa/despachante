<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta — Despachante SaaS</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #0f1117; color: #e2e8f0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 16px; }
        .card { background: #1e2330; border: 1px solid #2d3748; border-radius: 12px; padding: 32px; width: 100%; max-width: 380px; }
        h1 { font-size: 1.3rem; margin-bottom: 4px; }
        .subtitle { font-size: 0.82rem; color: #64748b; margin-bottom: 24px; }
        label { display: block; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 6px; }
        input { width: 100%; background: #0f1117; border: 1px solid #374151; border-radius: 6px; padding: 10px 12px; font-size: 0.95rem; color: #f1f5f9; outline: none; margin-bottom: 16px; }
        input:focus { border-color: #3b82f6; }
        .btn { width: 100%; background: #3b82f6; color: #fff; border: none; border-radius: 6px; padding: 11px; font-size: 0.95rem; font-weight: 600; cursor: pointer; }
        .btn:hover { background: #2563eb; }
        .link { text-align: center; margin-top: 16px; font-size: 0.83rem; color: #64748b; }
        .link a { color: #60a5fa; text-decoration: none; }
        .error { background: #3b1f1f; border: 1px solid #7f1d1d; color: #fca5a5; border-radius: 6px; padding: 10px 14px; font-size: 0.85rem; margin-bottom: 16px; }
    </style>
</head>
<body>
<div class="card">
    <h1>Criar Conta</h1>
    <p class="subtitle">Preencha os dados para acessar o sistema</p>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label>Nome completo</label>
        <input type="text" name="name" value="{{ old('name') }}" required autofocus>

        <label>E-mail</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Telefone <span style="font-weight:400;text-transform:none;">(opcional)</span></label>
        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="(11) 99999-9999">

        <label>Senha</label>
        <input type="password" name="password" required>

        <label>Confirmar Senha</label>
        <input type="password" name="password_confirmation" required>

        <button class="btn" type="submit">Criar Conta</button>
    </form>

    <p class="link">Já tem conta? <a href="{{ route('login') }}">Entrar</a></p>
</div>
</body>
</html>
