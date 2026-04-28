<?php

namespace App\Api;

class IpvanetClient
{
    private string $baseUrl = 'https://www.ipva.fazenda.sp.gov.br/ipvanet_consulta';

    /**
     * Retorna a URL de consulta de IPVA no portal da Fazenda SP.
     * O portal não expõe uma API REST — retornamos a URL para abertura no browser.
     */
    public function getConsultaUrl(string $placa = '', string $renavam = ''): string
    {
        $params = [];
        if ($placa)   $params['placa']   = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $placa));
        if ($renavam) $params['renavam'] = preg_replace('/\D/', '', $renavam);

        return $this->baseUrl . '/Consulta.aspx' . ($params ? '?' . http_build_query($params) : '');
    }

    /**
     * Retorna links contextualizados de todos os portais necessários.
     */
    public function getPortaisLinks(string $placa, string $renavam): array
    {
        $placaClean   = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $placa));
        $renavamClean = preg_replace('/\D/', '', $renavam);

        return [
            'ipva' => [
                'titulo' => 'IPVA — Fazenda SP',
                'url'    => "https://www.ipva.fazenda.sp.gov.br/ipvanet_consulta/Consulta.aspx",
                'nota'   => 'Digite a placa ou RENAVAM no portal',
            ],
            'debitos_restricoes' => [
                'titulo' => 'Débitos e Restrições — SP.GOV.BR',
                'url'    => 'https://servicos.sp.gov.br/fcarta/da746eb5-ce18-43ad-84e6-64263f4aa6fd',
                'nota'   => 'Requer login Gov.br — use RENAVAM: ' . $renavamClean,
            ],
            'transferencia' => [
                'titulo' => 'Rastreamento de Transferências — DETRAN-SP',
                'url'    => 'https://www.transferenciadigital.detran.sp.gov.br/',
                'nota'   => 'Portal de transferência digital',
            ],
            'processos' => [
                'titulo' => 'Acompanhar Processos — SP.GOV.BR',
                'url'    => 'https://servicos.sp.gov.br/fcarta/A28F4745-32D3-45FF-A26C-538719FF504D',
                'nota'   => 'Requer login Gov.br',
            ],
            'cnh' => [
                'titulo' => 'Situação da CNH — SENATRAN',
                'url'    => 'https://portalservicos.senatran.serpro.gov.br/',
                'nota'   => 'Acesso pelo titular da CNH',
            ],
        ];
    }
}
