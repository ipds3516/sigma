<?php

return [
    'early_warning' => [
        'thresholds' => [
            'waspada' => 1.0, // 1% to < 3%
            'siaga' => 3.0,   // >= 3%
        ],
        'levels' => [
            'aman' => 'Aman',
            'waspada' => 'Waspada',
            'siaga' => 'Siaga',
        ],
    ],
];
