<?php

require_once dirname(__DIR__) . '/src/config.php';
require_once dirname(__DIR__) . '/src/Api/InfosimplesClient.php';
require_once dirname(__DIR__) . '/src/Controllers/ConsultaController.php';

use App\Controllers\ConsultaController;

$controller = new ConsultaController();
$action     = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    match ($action) {
        'veiculo'  => $controller->consultarVeiculo(),
        'cnh'      => $controller->consultarCNH(),
        default    => http_response_code(404),
    };
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'historico') {
    $controller->historico();
    exit;
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Despachante — Consulta Veicular</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #0f1117;
            color: #e2e8f0;
            min-height: 100vh;
            padding: 24px 16px;
            max-width: 900px;
            margin: 0 auto;
        }

        h1 { font-size: 1.4rem; font-weight: 600; color: #f8fafc; margin-bottom: 4px; }
        .subtitle { font-size: 0.85rem; color: #64748b; margin-bottom: 24px; }

        /* Abas */
        .tabs { display: flex; gap: 4px; margin-bottom: 16px; }
        .tab {
            padding: 8px 20px;
            border-radius: 6px;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid #2d3748;
            background: #1e2330;
            color: #64748b;
            transition: all 0.15s;
        }
        .tab.active { background: #3b82f6; color: #fff; border-color: #3b82f6; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        /* Cards */
        .card {
            background: #1e2330;
            border: 1px solid #2d3748;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 16px;
        }

        .form-row { display: flex; gap: 12px; flex-wrap: wrap; }
        .form-group { flex: 1; min-width: 180px; }

        label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        input[type="text"] {
            width: 100%;
            background: #0f1117;
            border: 1px solid #374151;
            border-radius: 6px;
            padding: 10px 12px;
            font-size: 0.95rem;
            color: #f1f5f9;
            outline: none;
            transition: border-color 0.15s;
            letter-spacing: 0.05em;
        }
        input[type="text"]:focus { border-color: #3b82f6; }

        .btn {
            background: #3b82f6;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 10px 28px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            align-self: flex-end;
            transition: background 0.15s;
            white-space: nowrap;
        }
        .btn:hover { background: #2563eb; }
        .btn:disabled { background: #374151; cursor: not-allowed; }

        /* Resultado */
        .resultado { display: none; margin-top: 0; }

        .section-label {
            font-size: 0.72rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 10px;
        }

        .dados-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 10px;
            margin-bottom: 16px;
        }

        .dado-item {
            background: #161b27;
            border: 1px solid #2d3748;
            border-radius: 8px;
            padding: 12px;
        }
        .dado-chave { font-size: 0.72rem; color: #64748b; margin-bottom: 3px; }
        .dado-valor { font-size: 0.95rem; color: #f1f5f9; font-weight: 500; }

        /* Débitos */
        .debito-item {
            background: #1a0f0f;
            border: 1px solid #7f1d1d;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .debito-desc { font-size: 0.88rem; color: #fca5a5; }
        .debito-valor { font-size: 0.95rem; font-weight: 700; color: #f87171; }

        .sem-debitos {
            background: #0d1f17;
            border: 1px solid #14532d;
            border-radius: 8px;
            padding: 12px 16px;
            color: #4ade80;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Status CNH */
        .status-badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 700;
        }
        .status-ok      { background: #14532d; color: #4ade80; }
        .status-alerta  { background: #3b2f10; color: #f59e0b; }
        .status-bloq    { background: #3b1f1f; color: #f87171; }

        /* Histórico */
        #historico-lista { list-style: none; }
        #historico-lista li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 9px 0;
            border-bottom: 1px solid #1e2330;
            font-size: 0.85rem;
            cursor: pointer;
            gap: 8px;
        }
        #historico-lista li:hover .hist-id { color: #60a5fa; }
        .hist-tipo { font-size: 0.7rem; padding: 2px 8px; border-radius: 10px; font-weight: 600; }
        .hist-tipo-veiculo { background: #1e3a5f; color: #60a5fa; }
        .hist-tipo-cnh     { background: #2d1f5e; color: #a78bfa; }
        .hist-id   { font-weight: 700; color: #e2e8f0; }
        .hist-data { color: #475569; font-size: 0.78rem; }

        /* Erro / Loading */
        .erro {
            background: #3b1f1f; border: 1px solid #7f1d1d;
            color: #fca5a5; border-radius: 6px;
            padding: 10px 14px; font-size: 0.88rem;
            margin-top: 12px; display: none;
        }
        .loading { color: #64748b; font-size: 0.88rem; margin-top: 12px; display: none; }
        .separador { border: none; border-top: 1px solid #2d3748; margin: 14px 0; }
    </style>
</head>
<body>

<h1>Consulta Veicular</h1>
<p class="subtitle">Sistema interno — Despachante SP</p>

<div class="tabs">
    <div class="tab active" onclick="trocarAba('veiculo')">Veículo</div>
    <div class="tab" onclick="trocarAba('cnh')">CNH</div>
</div>

<!-- ABA VEÍCULO -->
<div class="tab-content active" id="aba-veiculo">
    <div class="card">
        <form id="form-veiculo">
            <div class="form-row">
                <div class="form-group">
                    <label for="placa">Placa</label>
                    <input type="text" id="placa" name="placa" placeholder="ABC1D23" maxlength="8">
                </div>
                <div class="form-group">
                    <label for="renavam">RENAVAM</label>
                    <input type="text" id="renavam" name="renavam" placeholder="00000000000" maxlength="11">
                </div>
                <div style="display:flex;align-items:flex-end;">
                    <button type="submit" class="btn" id="btn-veiculo">Consultar</button>
                </div>
            </div>
            <div class="loading" id="loading-veiculo">Consultando DETRAN-SP e SENATRAN...</div>
            <div class="erro" id="erro-veiculo"></div>
        </form>
    </div>

    <div class="card resultado" id="resultado-veiculo"></div>
</div>

<!-- ABA CNH -->
<div class="tab-content" id="aba-cnh">
    <div class="card">
        <form id="form-cnh">
            <div class="form-row">
                <div class="form-group">
                    <label for="cpf">CPF do Condutor</label>
                    <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" maxlength="14">
                </div>
                <div style="display:flex;align-items:flex-end;">
                    <button type="submit" class="btn" id="btn-cnh">Consultar CNH</button>
                </div>
            </div>
            <div class="loading" id="loading-cnh">Consultando SENATRAN...</div>
            <div class="erro" id="erro-cnh"></div>
        </form>
    </div>

    <div class="card resultado" id="resultado-cnh"></div>
</div>

<!-- HISTÓRICO -->
<div class="card">
    <p class="section-label">Histórico recente</p>
    <ul id="historico-lista"><li style="color:#475569;cursor:default;">Nenhuma consulta ainda</li></ul>
</div>

<script>
// --- Abas ---
function trocarAba(aba) {
    document.querySelectorAll('.tab').forEach((t, i) => t.classList.toggle('active', ['veiculo','cnh'][i] === aba));
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
    document.getElementById('aba-' + aba).classList.add('active');
}

// --- Formulário Veículo ---
document.getElementById('form-veiculo').addEventListener('submit', async (e) => {
    e.preventDefault();
    await consultar({
        action:     'veiculo',
        formId:     'form-veiculo',
        btnId:      'btn-veiculo',
        loadingId:  'loading-veiculo',
        erroId:     'erro-veiculo',
        resultadoId:'resultado-veiculo',
        renderFn:   renderVeiculo,
    });
});

// --- Formulário CNH ---
document.getElementById('form-cnh').addEventListener('submit', async (e) => {
    e.preventDefault();
    await consultar({
        action:     'cnh',
        formId:     'form-cnh',
        btnId:      'btn-cnh',
        loadingId:  'loading-cnh',
        erroId:     'erro-cnh',
        resultadoId:'resultado-cnh',
        renderFn:   renderCNH,
    });
});

async function consultar({ action, formId, btnId, loadingId, erroId, resultadoId, renderFn }) {
    const btn       = document.getElementById(btnId);
    const loading   = document.getElementById(loadingId);
    const erroEl    = document.getElementById(erroId);
    const resultado = document.getElementById(resultadoId);

    erroEl.style.display    = 'none';
    resultado.style.display = 'none';
    loading.style.display   = 'block';
    btn.disabled            = true;

    try {
        const data = new FormData(document.getElementById(formId));
        const res  = await fetch('?action=' + action, { method: 'POST', body: data });
        const json = await res.json();

        if (json.erro) {
            erroEl.textContent   = json.erro;
            erroEl.style.display = 'block';
        } else {
            resultado.innerHTML     = renderFn(json);
            resultado.style.display = 'block';
            carregarHistorico();
        }
    } catch (err) {
        erroEl.textContent   = 'Erro de conexão. Verifique o servidor.';
        erroEl.style.display = 'block';
    } finally {
        loading.style.display = 'none';
        btn.disabled          = false;
    }
}

// --- Render Veículo ---
function renderVeiculo(json) {
    let html = '';
    const v = json.veiculo?.data?.[0] ?? {};
    const d = json.debitos?.data?.[0] ?? {};

    // Dados do veículo
    if (Object.keys(v).length) {
        html += `<p class="section-label">Dados do Veículo</p><div class="dados-grid">`;
        const campos = {
            'Placa': v.placa, 'RENAVAM': v.renavam, 'Marca/Modelo': v.marca_modelo,
            'Ano Fab.': v.ano_fabricacao, 'Ano Modelo': v.ano_modelo,
            'Cor': v.cor, 'Combustível': v.combustivel,
            'Município': v.municipio, 'UF': v.uf,
            'Chassi': v.chassi, 'Situação': v.situacao,
        };
        for (const [k, val] of Object.entries(campos)) {
            if (val) html += `<div class="dado-item"><div class="dado-chave">${k}</div><div class="dado-valor">${val}</div></div>`;
        }
        html += `</div><hr class="separador">`;
    }

    // Débitos
    html += `<p class="section-label">Débitos e Restrições (DETRAN-SP)</p>`;
    const debitos = d.debitos ?? [];
    const restricoes = d.restricoes ?? [];

    if (!debitos.length && !restricoes.length) {
        html += `<div class="sem-debitos">✓ Nenhum débito ou restrição encontrado</div>`;
    } else {
        debitos.forEach(deb => {
            html += `<div class="debito-item">
                <div class="debito-desc">${deb.descricao ?? deb.tipo ?? 'Débito'} ${deb.exercicio ? '— ' + deb.exercicio : ''}</div>
                <div class="debito-valor">${deb.valor ? 'R$ ' + deb.valor : '—'}</div>
            </div>`;
        });
        restricoes.forEach(res => {
            html += `<div class="debito-item">
                <div class="debito-desc">⚠ Restrição: ${res.descricao ?? res.tipo ?? 'Restrição'}</div>
                <div class="debito-valor">—</div>
            </div>`;
        });
    }

    // Erros parciais
    if (json.veiculo?.erro) html += `<div class="erro" style="display:block;margin-top:10px;">SENATRAN: ${json.veiculo.erro}</div>`;
    if (json.debitos?.erro) html += `<div class="erro" style="display:block;margin-top:10px;">DETRAN-SP: ${json.debitos.erro}</div>`;

    return html;
}

// --- Render CNH ---
function renderCNH(json) {
    const c = json.cnh?.data?.[0] ?? {};

    if (json.cnh?.erro) return `<div class="erro" style="display:block;">${json.cnh.erro}</div>`;
    if (!Object.keys(c).length) return `<div class="erro" style="display:block;">Nenhum dado retornado.</div>`;

    const situacao = (c.situacao ?? '').toLowerCase();
    let badgeCls = 'status-alerta', badgeTexto = c.situacao ?? '—';
    if (situacao.includes('valid') || situacao.includes('ativ')) { badgeCls = 'status-ok'; }
    if (situacao.includes('bloq') || situacao.includes('cass') || situacao.includes('susp')) { badgeCls = 'status-bloq'; }

    let html = `<p class="section-label">Situação da CNH</p>`;
    html += `<div style="margin-bottom:14px;"><span class="status-badge ${badgeCls}">${badgeTexto}</span></div>`;
    html += `<div class="dados-grid">`;

    const campos = {
        'Nome': c.nome, 'CPF': c.cpf, 'Nº Registro': c.numero_registro,
        'Categoria': c.categoria, 'Validade': c.data_validade,
        '1ª Habilitação': c.data_primeira_habilitacao,
        'Pontuação': c.pontuacao !== undefined ? c.pontuacao + ' pontos' : null,
        'Renach': c.renach, 'UF': c.uf,
    };

    for (const [k, val] of Object.entries(campos)) {
        if (val) html += `<div class="dado-item"><div class="dado-chave">${k}</div><div class="dado-valor">${val}</div></div>`;
    }
    html += `</div>`;
    return html;
}

// --- Histórico ---
async function carregarHistorico() {
    const res  = await fetch('?action=historico');
    const list = await res.json();
    const ul   = document.getElementById('historico-lista');

    if (!list.length) {
        ul.innerHTML = '<li style="color:#475569;cursor:default;">Nenhuma consulta ainda</li>';
        return;
    }

    ul.innerHTML = list.map(item => {
        const isVeiculo = item.tipo === 'veiculo';
        const id        = isVeiculo ? item.placa : item.cpf;
        const tipoCls   = isVeiculo ? 'hist-tipo-veiculo' : 'hist-tipo-cnh';
        const tipoTexto = isVeiculo ? 'Veículo' : 'CNH';
        return `<li onclick="preencherForm(${JSON.stringify(item)})">
            <div style="display:flex;gap:8px;align-items:center;">
                <span class="hist-tipo ${tipoCls}">${tipoTexto}</span>
                <span class="hist-id">${id ?? '—'}</span>
                ${isVeiculo && item.renavam ? '<span style="color:#475569;font-size:0.78rem;">RENAVAM: ' + item.renavam + '</span>' : ''}
            </div>
            <span class="hist-data">${item.consultado}</span>
        </li>`;
    }).join('');
}

function preencherForm(item) {
    if (item.tipo === 'veiculo') {
        trocarAba('veiculo');
        document.getElementById('placa').value   = item.placa   ?? '';
        document.getElementById('renavam').value = item.renavam ?? '';
    } else {
        trocarAba('cnh');
        document.getElementById('cpf').value = item.cpf ?? '';
    }
}

carregarHistorico();
</script>

</body>
</html>
