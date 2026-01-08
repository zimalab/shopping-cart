<?php

return [
    'order' => [
        'number' => [
            'generator' => 'sequential_number',

            'sequential_number' => [
                'start_sequence_from' => 1,
                'prefix'              => 'PO-',
                'pad_length'          => 4,
                'pad_string'          => '0',
            ],

            'time_hash' => [
                'high_variance'   => false,
                'start_base_date' => '2000-01-01',
                'uppercase'       => false,
            ],
        ],
    ],
];
