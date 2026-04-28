# Despachante Consulta

Sistema interno de consulta veicular para despachante — São Paulo, SP.

## Requisitos

- PHP 8.0+
- Servidor local: [Laragon](https://laragon.org/) (recomendado) ou XAMPP

## Setup

```bash
# Clonar/copiar projeto para o www do Laragon
# Ex: C:\laragon\www\despachante-consulta

# Instalar dependências (opcional — só necessário para .env)
composer install

# Copiar .env de exemplo
cp .env.example .env
```

Acessar: `http://despachante-consulta.test/public/` (Laragon) ou `http://localhost/despachante-consulta/public/`

## O que o sistema faz

- Recebe placa ou RENAVAM
- Abre os portais oficiais contextualizados em uma tela só
- Salva histórico das últimas 100 consultas localmente

## Portais integrados (Fase 1 — gratuito)

| Portal | Dado | Custo |
|--------|------|-------|
| IPVANET — Fazenda SP | IPVA por placa/RENAVAM | Gratuito |
| SP.GOV.BR | Débitos e restrições | Gratuito (Gov.br) |
| Transferência Digital DETRAN-SP | Rastreamento de processos | Gratuito |
| Portal SENATRAN | Situação da CNH | Gratuito (titular) |

## Fase 2 — Automatização (futura)

Quando o volume de consultas justificar (~50+/mês):
- Contratar [Infosimples](https://infosimples.com/consultas/) (~R$100/mês)
- Preencher `INFOSIMPLES_TOKEN` no `.env`
- Implementar `InfosimplesClient.php`
