<?php

return [
    'basic' => [
        'label'         => 'Basic',
        'price'         => 50000,
        'duration_days' => 30,
        'max_images'    => 1,
        'max_chars'     => 200,
        'description'   => 'Perfect for small businesses',
        'features'      => [
            '1 ad on the grid',
            '1 image',
            'Short description (200 chars)',
            'Admin verification',
            'Views/clicks report',
        ],
    ],
    'premium' => [
        'label'         => 'Premium',
        'price'         => 150000,
        'duration_days' => 60,
        'max_images'    => 3,
        'max_chars'     => 500,
        'description'   => 'For growing businesses',
        'features'      => [
            '1 highlighted ad',
            'Up to 3 images',
            'Full description (500 chars)',
            'Priority on the grid',
            'Detailed performance report',
        ],
    ],
    'featured' => [
        'label'         => 'Featured',
        'price'         => 500000,
        'duration_days' => 90,
        'max_images'    => 6,
        'max_chars'     => 1000,
        'description'   => 'For large companies',
        'features'      => [
            'Homepage carousel',
            'Up to 6 gallery images',
            'Full description + video/link',
            'Featured badge on the ad',
            'Full report + analytics',
        ],
    ],
];