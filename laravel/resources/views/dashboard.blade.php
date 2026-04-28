@extends('layouts.app')

@section('title', 'Dashboard — Despachante SaaS')

@push('styles')
<style>
    h1 { font-size: 1.3rem; font-weight: 600; margin-bottom: 4px; }
    .subtitle { font-size: 0.85rem; color: #64748b; margin-bottom: 24px; }
    .tabs { display: flex; gap: 4px; margin-bottom: 16px; }
    .tab { padding: 8px 20px; border-radius: 6px; font-size: 0.88rem; font-weight: 600; cursor: pointer; border: 1px solid #2d3748; background: #1e2330; color: #64748b; transition: all 0.15s; }
    .tab.active { background: #3b82f6; color: #fff; border-color: #3b82f6; }
    .tab-content { display: none; }
    .tab-content.active { display: block; }
    .card { background: #1e2330; border: 1px solid #2d3748; border-radius: 10px; padding: 20px; margin-bottom: 16px; }
    .form-row { display: flex; gap: 12px; flex-wrap: wrap; }
    .form-group { flex: 1; min-width: 180px; }
    label { display: block; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 6px; }
    input[type="text"] { width: 100%; background: #0f1117; border: 1px solid #374151; border-radius: 6px; padding: 10px 12px; font-size: 0.95rem; color: #f1f5f9; outline: none; }
    input[type="text"]:focus { border-color: #3b82f6; }
    .btn { background: #3b82f6; color: #fff; border: none; border-radius: 6px; padding: 10px 28px; font-size: 0.9rem; font-weight: 600; cursor: pointer; align-self: flex-end; white-space: nowrap; }
    .btn:hover { background: #2563eb; }
    .btn:disabled { background: #374151; cursor: not-allowed; }
    .section-label { font-size: 0.72rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 10px; }
    .dados-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 10px; margin-bottom: 16px; }
    .dado-item { background: #161b27; border: 1px solid #2d3748; border-radius: 8px; padding: 12px; }
    .dado-chave { font-size: 0.72rem; color: #64748b; margin-bottom: 3px; }
    .dado-valor { font-size: 0.92rem; color: #f1f5f9; font-weight: 500; }
    .debito-item { background: #1a0f0f; border: 1px solid #7f1d1d; border-radius: 8px; padding: 12px 14px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center; }
    .debito-desc { font-size: 0.88rem; color: #fca5a5; }
    .debito-valor { font-size: 0.95rem; font-weight: 700; color: #f87171; }
    .sem-debitos { background: #0d1f17; border: 1px solid #14532d; border-radius: 8px; padding: 12px 16px; color: #4ade80; font-size: 0.9rem; font-weight: 500; }
    .status-badge { display: inline-block; padding: 4px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; }
    .status-ok { background: #14532d; color: #4ade80; }
    .status-alerta { background: #3b2f10; color: #f59e0b; }
    .status-bloq { background: #3b1f1f; color: #f87171; }
    #historico-lista { list-style: none; }
    #historico-lista li { display: flex; justify-content: space-between; align-items: center; padding: 9px 0; border-bottom: 1px solid #1a2030; font-size: 0.85rem; cursor: pointer; }
    #historico-lista li:hover .hist-id { color: #60a5fa; }
    .hist-tipo { font-size: 0.7rem; padding: 2px 8px; border-radius: 10px; font-weight: 600; }
    .hist-tipo-veiculo { background: #1e3a5f; color: #60a5fa; }
    .hist-tipo-cnh { background: #2d1f5e; color: #a78bfa; }
    .hist-id { font-weight: 700; color: #e2e8f0; }
    .hist-data { color: #475569; font-size: 0.78rem; }
    .erro-box { background: #3b1f1f; border: 1px solid #7f1d1d; color: #fca5a5; border-radius: 6px; padding: 10px 14px; font-size: 0.88rem; margin-top: 12px; display: none; }
    .loading { color: #64748b; font-size: 0.88rem; margin-top: 12px; display: none; }
    .resultado { display: none; }
    hr { border: none; border-top: 1px solid #2d3748; margin: 14px 0; }
</style>
@endpush

@section('content')
<h1>Consulta Veicular</h1>
<p class="subtitle">Saldo disponível: <strong>{{ auth()->user()->balanceFormatted() }}</strong></p>

<div class="tabs">
    <div class="tab active" onclick="trocarAba('veiculo')">Veículo</div>
    <div class="tab" onclick="trocarAba('cnh')">CNH</div>
</div>

{{-- ABA VEÍCULO --}}
<div class="tab-content active" id="aba-veiculo">
    <div class="card">
        <form id="form-veiculo">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label>Placa</label>
                    <input type="text" name="placa" placeholder="ABC1D23" maxlength="8">
                </div>
                <div class="form-group">
                    <label>RENAVAM</label>
                    <input type="text" name="renavam" placeholder="00000000000" maxlength="11">
                </div>
                <div style="display:flex;align-items:flex-end;">
                    <button type="submit" class="btn" id="btn-veiculo">Consultar</button>
                </div>
            </div>
            <div class="loading" id="loading-veiculo">Consultando DETRAN-SP e SENATRAN...</div>
            <div class="erro-box" id="erro-veiculo"></div>
        </form>
    </div>
    <div class="card resultado" id="resultado-veiculo"></div>
</div>

{{-- ABA CNH --}}
<div class="tab-content" id="aba-cnh">
    <div class="card">
        <form id="form-cnh">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label>CPF do Condutor</label>
                    <input type="text" name="cpf" placeholder="000.000.000-00" maxlength="14">
                </div>
                <div style="display:flex;align-items:flex-end;">
                    <button type="submit" class="btn" id="btn-cnh">Consultar CNH</button>
                </div>
            </div>
            <div class="loading" id="loading-cnh">Consultando SENATRAN...</div>
            <div class="erro-box" id="erro-cnh"></div>
        </form>
    </div>
    <div class="card resultado" id="resultado-cnh"></div>
</div>

{{-- HISTÓRICO --}}
<div class="card">
    <p class="section-label">Histórico recente</p>
    <ul id="historico-lista"><li style="color:#475569;cursor:default;">Carregando...</li></ul>
</div>
@endsection

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

function trocarAba(aba) {
    document.querySelectorAll('.tab').forEach((t, i) => t.classList.toggle('active', ['veiculo','cnh'][i] === aba));
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
    document.getElementById('aba-' + aba).classList.add('active');
}

document.getElementById('form-veiculo').addEventListener('submit', async (e) => {
    e.preventDefault();
    await consultar({ action: '{{ route("consulta.veiculo") }}', formId: 'form-veiculo', btnId: 'btn-veiculo', loadingId: 'loading-veiculo', erroId: 'erro-veiculo', resultadoId: 'resultado-veiculo', renderFn: renderVeiculo });
});

document.getElementById('form-cnh').addEventListener('submit', async (e) => {
    e.preventDefault();
    await consultar({ action: '{{ route("consulta.cnh") }}', formId: 'form-cnh', btnId: 'btn-cnh', loadingId: 'loading-cnh', erroId: 'erro-cnh', resultadoId: 'resultado-cnh', renderFn: renderCNH });
});

async function consultar({ action, formId, btnId, loadingId, erroId, resultadoId, renderFn }) {
    const btn = document.getElementById(btnId);
    const loading = document.getElementById(loadingId);
    const erroEl = document.getElementById(erroId);
    const resultado = document.getElementById(resultadoId);
    erroEl.style.display = resultado.style.display = 'none';
    loading.style.display = 'block';
    btn.disabled = true;
    try {
        const data = new FormData(document.getElementById(formId));
        const res = await fetch(action, { method: 'POST', body: data, headers: { 'X-CSRF-TOKEN': CSRF } });
        const json = await res.json();
        if (json.erro) { erroEl.textContent = json.erro; erroEl.style.display = 'block'; }
        else { resultado.innerHTML = renderFn(json); resultado.style.display = 'block'; carregarHistorico(); }
    } catch { erroEl.textContent = 'Erro de conexão.'; erroEl.style.display = 'block'; }
    finally { loading.style.display = 'none'; btn.disabled = false; }
}

function renderVeiculo(json) {
    const v = json.data?.veiculo?.data?.[0] ?? {};
    const d = json.data?.debitos?.data?.[0] ?? {};
    let html = '';
    if (Object.keys(v).length) {
        html += `<p class="section-label">Dados do Veículo</p><div class="dados-grid">`;
        const campos = { 'Placa': v.placa, 'RENAVAM': v.renavam, 'Marca/Modelo': v.marca_modelo, 'Ano Fab.': v.ano_fabricacao, 'Cor': v.cor, 'Combustível': v.combustivel, 'Município': v.municipio, 'Situação': v.situacao };
        for (const [k, val] of Object.entries(campos)) { if (val) html += `<div class="dado-item"><div class="dado-chave">${k}</div><div class="dado-valor">${val}</div></div>`; }
        html += `</div><hr>`;
    }
    html += `<p class="section-label">Débitos e Restrições</p>`;
    const debitos = d.debitos ?? [], restricoes = d.restricoes ?? [];
    if (!debitos.length && !restricoes.length) { html += `<div class="sem-debitos">✓ Nenhum débito ou restrição encontrado</div>`; }
    else {
        debitos.forEach(deb => { html += `<div class="debito-item"><div class="debito-desc">${deb.descricao ?? 'Débito'}</div><div class="debito-valor">${deb.valor ? 'R$ ' + deb.valor : '—'}</div></div>`; });
        restricoes.forEach(r => { html += `<div class="debito-item"><div class="debito-desc">⚠ ${r.descricao ?? 'Restrição'}</div><div class="debito-valor">—</div></div>`; });
    }
    if (json.saldo) html += `<p style="font-size:0.8rem;color:#475569;margin-top:12px;">Saldo restante: ${json.saldo}</p>`;
    return html;
}

function renderCNH(json) {
    const c = json.data?.cnh?.data?.[0] ?? {};
    if (!Object.keys(c).length) return `<div class="erro-box" style="display:block;">Nenhum dado retornado.</div>`;
    const sit = (c.situacao ?? '').toLowerCase();
    let badgeCls = 'status-alerta';
    if (sit.includes('valid') || sit.includes('ativ')) badgeCls = 'status-ok';
    if (sit.includes('bloq') || sit.includes('cass') || sit.includes('susp')) badgeCls = 'status-bloq';
    let html = `<p class="section-label">Situação da CNH</p><div style="margin-bottom:14px;"><span class="status-badge ${badgeCls}">${c.situacao ?? '—'}</span></div><div class="dados-grid">`;
    const campos = { 'Nome': c.nome, 'CPF': c.cpf, 'Categoria': c.categoria, 'Validade': c.data_validade, 'Pontuação': c.pontuacao != null ? c.pontuacao + ' pts' : null, '1ª Habilitação': c.data_primeira_habilitacao };
    for (const [k, val] of Object.entries(campos)) { if (val) html += `<div class="dado-item"><div class="dado-chave">${k}</div><div class="dado-valor">${val}</div></div>`; }
    html += `</div>`;
    if (json.saldo) html += `<p style="font-size:0.8rem;color:#475569;margin-top:12px;">Saldo restante: ${json.saldo}</p>`;
    return html;
}

async function carregarHistorico() {
    const res = await fetch('{{ route("consulta.historico") }}');
    const list = await res.json();
    const ul = document.getElementById('historico-lista');
    if (!list.length) { ul.innerHTML = '<li style="color:#475569;cursor:default;">Nenhuma consulta ainda</li>'; return; }
    ul.innerHTML = list.map(item => {
        const isV = item.type === 'veiculo';
        const id = isV ? item.input_placa : item.input_cpf;
        return `<li onclick="preencherForm(${JSON.stringify(item)})">
            <div style="display:flex;gap:8px;align-items:center;">
                <span class="hist-tipo ${isV ? 'hist-tipo-veiculo' : 'hist-tipo-cnh'}">${isV ? 'Veículo' : 'CNH'}</span>
                <span class="hist-id">${id ?? '—'}</span>
            </div>
            <span class="hist-data">${item.created_at ? new Date(item.created_at).toLocaleString('pt-BR') : ''}</span>
        </li>`;
    }).join('');
}

function preencherForm(item) {
    if (item.type === 'veiculo') {
        trocarAba('veiculo');
        document.querySelector('#form-veiculo [name="placa"]').value = item.input_placa ?? '';
        document.querySelector('#form-veiculo [name="renavam"]').value = item.input_renavam ?? '';
    } else {
        trocarAba('cnh');
        document.querySelector('#form-cnh [name="cpf"]').value = item.input_cpf ?? '';
    }
}

carregarHistorico();
</script>
@endpush
