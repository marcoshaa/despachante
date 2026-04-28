<?php

namespace Database\Seeders;

use App\Models\Pricing;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin padrão — troque a senha após o primeiro login
        User::firstOrCreate(
            ['email' => 'admin@despachante.com'],
            [
                'name'     => 'Admin',
                'role'     => 'admin',
                'active'   => true,
                'balance'  => 0,
                'password' => bcrypt('admin123'),
            ]
        );

        // Tabela de preços inicial
        $precos = [
            ['type' => 'veiculo', 'label' => 'Consulta Veículo',     'price' => 200, 'cost' => 80],
            ['type' => 'cnh',     'label' => 'Consulta CNH',         'price' => 150, 'cost' => 60],
            ['type' => 'combo',   'label' => 'Veículo + CNH (combo)','price' => 300, 'cost' => 130],
        ];

        foreach ($precos as $preco) {
            Pricing::firstOrCreate(['type' => $preco['type']], $preco);
        }
    }
}
