<?php

namespace App\Controllers;

use App\Api\InfosimplesClient;

class ConsultaController
{
    private InfosimplesClient $api;
    private string $historicoFile;

    public function __construct()
    {
        $this->api           = new InfosimplesClient();
        $this->historicoFile = BASE_PATH . '/historico.json';
    }

    /**
     * Consulta veículo (débitos DETRAN-SP + dados SENATRAN).
     * POST: placa + renavam
     */
    public function consultarVeiculo(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $placa   = trim($_POST['placa']   ?? '');
        $renavam = trim($_POST['renavam'] ?? '');

        if (!$placa || !$renavam) {
            echo json_encode(['erro' => 'Informe a placa e o RENAVAM para consultar o veículo.']);
            return;
        }

        $debitos = $this->api->consultarDebitosDetranSP($placa, $renavam);
        $veiculo = $this->api->consultarVeiculoSenatran($placa, $renavam);

        $this->salvarHistorico([
            'tipo'    => 'veiculo',
            'placa'   => strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $placa)),
            'renavam' => preg_replace('/\D/', '', $renavam),
        ]);

        echo json_encode([
            'debitos' => $debitos,
            'veiculo' => $veiculo,
        ], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Consulta CNH pelo CPF.
     * POST: cpf
     */
    public function consultarCNH(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $cpf = trim($_POST['cpf'] ?? '');

        if (!$cpf) {
            echo json_encode(['erro' => 'Informe o CPF para consultar a CNH.']);
            return;
        }

        $resultado = $this->api->consultarCNH($cpf);

        $this->salvarHistorico([
            'tipo' => 'cnh',
            'cpf'  => preg_replace('/\D/', '', $cpf),
        ]);

        echo json_encode(['cnh' => $resultado], JSON_UNESCAPED_UNICODE);
    }

    public function historico(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $dados = $this->lerHistorico();
        echo json_encode(array_slice(array_reverse($dados), 0, 30), JSON_UNESCAPED_UNICODE);
    }

    private function salvarHistorico(array $entry): void
    {
        $dados   = $this->lerHistorico();
        $dados[] = array_merge($entry, ['consultado' => date('d/m/Y H:i')]);

        if (count($dados) > 100) {
            $dados = array_slice($dados, -100);
        }

        file_put_contents(
            $this->historicoFile,
            json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );
    }

    private function lerHistorico(): array
    {
        if (!file_exists($this->historicoFile)) return [];
        return json_decode(file_get_contents($this->historicoFile), true) ?? [];
    }
}
