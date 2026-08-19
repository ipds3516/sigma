<?php

return [
    'early_warning' => [
        'thresholds' => [
            'waspada' => 1.0, // 1% to < 3%
            'siaga'   => 3.0, // >= 3%
        ],
        'levels'     => [
            'aman'    => 'Aman',
            'waspada' => 'Waspada',
            'siaga'   => 'Siaga',
        ],
    ],
    'insights'      => [
        'stable_daily_change_percent'        => 1.0,
        'minimum_consecutive_trend_days'     => 3,
        'minimum_observations'               => 3,
        'minimum_volatile_direction_changes' => 2,
        'significant_jump_percent'           => 5.0,
    ],
];