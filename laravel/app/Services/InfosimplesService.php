<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class InfosimplesService
{
    private string $token;
    private string $baseUrl = 'https://api.infosimples.com/api/v2/consultas';

    public function __construct()
    {
        $this->token = config('services.infosimples.token');
    }

    public function consultarVeiculo(string $placa, string $renavam): array
    {
        $placa   = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $placa));
        $renavam = preg_replace('/\D/', '', $renavam);

        $debitos = $this->post('/detran/sp/veiculo/debitos-restricoes', compact('placa', 'renavam'));
        $veiculo = $this->post('/senatran/veiculo', compact('placa', 'renavam'));

        return compact('debitos', 'veiculo');
    }

    public function consultarCNH(string $cpf): array
    {
        $cpf = preg_replace('/\D/', '', $cpf);
        return $this->post('/senatran/cnh', compact('cpf'));
    }

    private function post(string $endpoint, array $params): array
    {
        $response = Http::timeout(60)
            ->post($this->baseUrl . $endpoint, array_merge(
                ['token' => $this->token, 'timeout' => 600],
                $params
            ));

        if ($response->failed()) {
            return ['erro' => 'Erro na API (' . $response->status() . ')'];
        }

        $data = $response->json();

        if (($data['code'] ?? 0) !== 200) {
            return ['erro' => $data['errors'][0] ?? $data['message'] ?? 'Erro desconhecido.'];
        }

        return $data;
    }
}
