<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Pricing;
use App\Services\InfosimplesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultaController extends Controller
{
    public function __construct(private InfosimplesService $infosimples) {}

    public function veiculo(Request $request): JsonResponse
    {
        $request->validate([
            'placa'   => 'required|string|max:8',
            'renavam' => 'required|string|max:11',
        ]);

        return $this->executar('veiculo', $request, function () use ($request) {
            return $this->infosimples->consultarVeiculo(
                $request->input('placa'),
                $request->input('renavam')
            );
        }, [
            'input_placa'   => strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $request->input('placa'))),
            'input_renavam' => preg_replace('/\D/', '', $request->input('renavam')),
        ]);
    }

    public function cnh(Request $request): JsonResponse
    {
        $request->validate([
            'cpf' => 'required|string|max:14',
        ]);

        return $this->executar('cnh', $request, function () use ($request) {
            return $this->infosimples->consultarCNH($request->input('cpf'));
        }, [
            'input_cpf' => preg_replace('/\D/', '', $request->input('cpf')),
        ]);
    }

    private function executar(string $type, Request $request, callable $apiCall, array $inputs): JsonResponse
    {
        $pricing = Pricing::forType($type);
        $user    = $request->user();

        if (!$pricing) {
            return response()->json(['erro' => 'Tipo de consulta não configurado.'], 422);
        }

        if (!$user->hasBalance($pricing->price)) {
            return response()->json([
                'erro'   => 'Saldo insuficiente.',
                'saldo'  => $user->balanceFormatted(),
                'necessario' => $pricing->priceFormatted(),
            ], 402);
        }

        try {
            DB::transaction(function () use ($type, $user, $pricing, $apiCall, $inputs, &$resultado) {
                $resultado = $apiCall();

                $user->debitCredits(
                    $pricing->price,
                    "Consulta {$pricing->label}",
                    "consulta_{$type}"
                );

                Consulta::create(array_merge($inputs, [
                    'user_id'      => $user->id,
                    'type'         => $type,
                    'cost_charged' => $pricing->price,
                    'result'       => $resultado,
                    'status'       => isset($resultado['erro']) ? 'error' : 'success',
                    'error_message'=> $resultado['erro'] ?? null,
                ]));
            });

            return response()->json([
                'data'  => $resultado,
                'saldo' => $user->fresh()->balanceFormatted(),
            ]);

        } catch (\RuntimeException $e) {
            return response()->json(['erro' => $e->getMessage()], 402);
        } catch (\Throwable $e) {
            return response()->json(['erro' => 'Erro interno. Tente novamente.'], 500);
        }
    }

    public function historico(Request $request): JsonResponse
    {
        $consultas = $request->user()
            ->consultas()
            ->latest()
            ->limit(30)
            ->get(['id', 'type', 'input_placa', 'input_renavam', 'input_cpf', 'cost_charged', 'status', 'created_at']);

        return response()->json($consultas);
    }
}
