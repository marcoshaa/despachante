<?php

return [
    'infosimples' => [
        'token' => env('INFOSIMPLES_TOKEN'),
    ],

    'pricing' => [
        'veiculo' => (int) env('PRECO_VEICULO', 200),
        'cnh'     => (int) env('PRECO_CNH', 150),
        'combo'   => (int) env('PRECO_COMBO', 300),
    ],
];
