<?php

return [
    'reward' => 12.50,
    'recycling' => [
        ['date' => '2026-12-08', 'material' => 'Paper', 'weight' => 5, 'status' => 'Verified'],
        ['date' => '2026-12-06', 'material' => 'Glass', 'weight' => 1, 'status' => 'Pending'],
        ['date' => '2026-12-04', 'material' => 'Metal', 'weight' => 2, 'status' => 'Verified'],
    ],
    'reports' => [
        ['created_at' => '2026-12-08', 'description' => 'Illegal dumping near Block A', 'status' => 'Pending'],
        ['created_at' => '2026-12-06', 'description' => 'Overflowing rubbish bin', 'status' => 'Resolved'],
        ['created_at' => '2026-12-04', 'description' => 'Uncollected waste', 'status' => 'In Progress'],
    ],
];
