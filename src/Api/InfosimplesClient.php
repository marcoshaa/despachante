<?php

namespace App\Api;

class InfosimplesClient
{
    private string $baseUrl = 'https://api.infosimples.com/api/v2/consultas';
    private string $token;

    public function __construct()
    {
        $this->token = env('INFOSIMPLES_TOKEN');
    }

    /**
     * Consulta débitos e restrições do veículo no DETRAN-SP.
     * Requer placa + renavam.
     */
    public function consultarDebitosDetranSP(string $placa, string $renavam): array
    {
        return $this->post('/detran/sp/veiculo/debitos-restricoes', [
            'placa'   => strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $placa)),
            'renavam' => preg_replace('/\D/', '', $renavam),
        ]);
    }

    /**
     * Consulta dados do veículo no SENATRAN (federal).
     * Requer placa + renavam.
     */
    public function consultarVeiculoSenatran(string $placa, string $renavam): array
    {
        return $this->post('/senatran/veiculo', [
            'placa'   => strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $placa)),
            'renavam' => preg_replace('/\D/', '', $renavam),
        ]);
    }

    /**
     * Consulta situação da CNH pelo CPF do condutor.
     */
    public function consultarCNH(string $cpf): array
    {
        return $this->post('/senatran/cnh', [
            'cpf' => preg_replace('/\D/', '', $cpf),
        ]);
    }

    private function post(string $endpoint, array $params): array
    {
        if (!$this->token) {
            return ['erro' => 'Token da API não configurado.'];
        }

        $payload = array_merge(['token' => $this->token, 'timeout' => 600], $params);

        $ch = curl_init($this->baseUrl . $endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_TIMEOUT        => 60,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            return ['erro' => 'Erro de conexão: ' . $curlError];
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['erro' => 'Resposta inválida da API.'];
        }

        // Infosimples retorna code 200 para sucesso
        if (($data['code'] ?? 0) !== 200) {
            $mensagem = $data['errors'][0] ?? $data['message'] ?? 'Erro desconhecido da API.';
            return ['erro' => $mensagem];
        }

        return $data;
    }
}
