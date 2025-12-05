<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://eez.page.gd');

try {
    $products = [
        [
            'id' => 1,
            'name' => 'Smart Laptop Pro',
            'price' => 89999, // Pakistani Rupees
            'stock' => 15,
            'category' => 'laptops',
            'description' => 'Powerful laptop for work and gaming with high-performance processor and graphics.',
            'image' => 'laptop',
            'images' => [],
            'status' => 'active',
            'featured' => true
        ],
        [
            'id' => 2,
            'name' => 'Mobile Phone X', 
            'price' => 59999, // Pakistani Rupees
            'stock' => 25,
            'category' => 'smartphones',
            'description' => 'Latest smartphone with advanced camera and long-lasting battery.',
            'image' => 'mobile-alt',
            'images' => [],
            'status' => 'active',
            'featured' => true
        ],
        [
            'id' => 3,
            'name' => 'Wireless Headset',
            'price' => 14999, // Pakistani Rupees
            'stock' => 30,
            'category' => 'headsets', 
            'description' => 'Premium wireless headphones with noise cancellation and superior sound quality.',
            'image' => 'headphones',
            'images' => [],
            'status' => 'active',
            'featured' => false
        ],
        [
            'id' => 4,
            'name' => 'Smart Watch Pro',
            'price' => 24999, // Pakistani Rupees
            'stock' => 18,
            'category' => 'wearables',
            'description' => 'Feature-rich smartwatch with health monitoring and smartphone integration.',
            'image' => 'smartwatch',
            'images' => [],
            'status' => 'active',
            'featured' => true
        ],
        [
            'id' => 5,
            'name' => 'Tablet Pro Max',
            'price' => 44999, // Pakistani Rupees
            'stock' => 12,
            'category' => 'tablets',
            'description' => 'Versatile tablet perfect for both work and entertainment with stunning display.',
            'image' => 'tablet',
            'images' => [],
            'status' => 'active',
            'featured' => false
        ],
        [
            'id' => 6,
            'name' => 'Gaming Console X',
            'price' => 39999, // Pakistani Rupees
            'stock' => 8,
            'category' => 'gaming',
            'description' => 'Next-gen gaming console with immersive gaming experience and 4K support.',
            'image' => 'gamepad',
            'images' => [],
            'status' => 'active',
            'featured' => true
        ]
    ];

    $response = [
        'success' => true, 
        'products' => $products,
        'timestamp' => time(),
        'total' => count($products),
        'currency' => 'PKR',
        'currencySymbol' => 'Rs '
    ];

    echo json_encode($response);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Failed to load products',
        'message' => 'Please try again later'
    ]);
}
?>