<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$zone = $data['zone'];

// Validate input
if (empty($zone)) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing weather zone'
    ]);
    exit();
}

// Define packing lists for each zone
$packing_lists = [
    'EXTREME COLD' => [
        'Heavy winter coat',
        'Thermal underwear (top and bottom)',
        'Wool socks',
        'Insulated gloves',
        'Winter hat/beanie',
        'Scarf',
        'Waterproof boots',
        'Hand warmers',
        'Sunglasses (for snow glare)',
        'Moisturizer and lip balm',
        'Thermal sleeping bag (if camping)',
        'Hot water bottle',
        'Emergency blanket',
        'First aid kit'
    ],
    'COLD' => [
        'Winter jacket',
        'Sweaters/hoodies',
        'Long-sleeve shirts',
        'Thermal underwear',
        'Warm socks',
        'Gloves',
        'Winter hat',
        'Scarf',
        'Waterproof shoes/boots',
        'Moisturizer',
        'Lip balm',
        'Umbrella'
    ],
    'COOL' => [
        'Light jacket/sweater',
        'Long-sleeve shirts',
        'Jeans/pants',
        'Comfortable walking shoes',
        'Socks',
        'Light scarf',
        'Umbrella',
        'Light gloves (optional)',
        'Moisturizer'
    ],
    'WARM' => [
        'Light, breathable clothing',
        'T-shirts',
        'Shorts/capris',
        'Light pants',
        'Comfortable walking shoes',
        'Sandals',
        'Sunglasses',
        'Sunscreen',
        'Hat/cap',
        'Light jacket (for evenings)',
        'Swimsuit (if applicable)',
        'Insect repellent'
    ],
    'HOT' => [
        'Light, loose-fitting clothing',
        'T-shirts/tank tops',
        'Shorts',
        'Light, breathable fabrics',
        'Sandals',
        'Sunglasses',
        'Sunscreen (high SPF)',
        'Wide-brimmed hat',
        'Swimsuit',
        'Light scarf (for sun protection)',
        'Insect repellent',
        'Portable fan',
        'Water bottle',
        'Electrolyte tablets'
    ]
];

// Get the packing list for the specified zone
$items = isset($packing_lists[$zone]) ? $packing_lists[$zone] : [];

if (empty($items)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid weather zone'
    ]);
    exit();
}

echo json_encode([
    'success' => true,
    'zone' => $zone,
    'items' => $items
]); 