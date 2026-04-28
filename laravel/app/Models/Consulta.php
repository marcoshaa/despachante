<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    protected $fillable = [
        'user_id', 'type', 'input_placa', 'input_renavam',
        'input_cpf', 'cost_charged', 'result', 'status', 'error_message',
    ];

    protected function casts(): array
    {
        return [
            'result' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function costFormatted(): string
    {
        return 'R$ ' . number_format($this->cost_charged / 100, 2, ',', '.');
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'veiculo' => 'Veículo',
            'cnh'     => 'CNH',
            'combo'   => 'Veículo + CNH',
            default   => $this->type,
        };
    }
}
