<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://eez.page.gd');

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid JSON data']);
        exit;
    }

    // Required fields validation
    $required_fields = ['items', 'shipping', 'total', 'paymentMethod'];
    foreach ($required_fields as $field) {
        if (empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => "Missing required field: $field"]);
            exit;
        }
    }

    // InfinityFree safe data directory
    $data_dir = 'data';
    if (!is_dir($data_dir)) {
        if (!mkdir($data_dir, 0755, true)) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Server storage error']);
            exit;
        }
    }

    // Generate unique order ID
    $order_id = 'EEZ-' . date('Ymd-His') . '-' . rand(1000, 9999);

    // Create order data with sanitization
    $order_data = [
        'id' => $order_id,
        'items' => $input['items'],
        'shipping' => [
            'name' => htmlspecialchars($input['shipping']['name'] ?? ''),
            'email' => $input['shipping']['email'] ?? '',
            'address' => htmlspecialchars($input['shipping']['address'] ?? ''),
            'phone' => htmlspecialchars($input['shipping']['phone'] ?? ''),
            'city' => htmlspecialchars($input['shipping']['city'] ?? ''),
            'zip' => htmlspecialchars($input['shipping']['zip'] ?? '')
        ],
        'total' => floatval($input['total']),
        'paymentMethod' => $input['paymentMethod'],
        'status' => 'pending',
        'createdAt' => date('c'),
        'updatedAt' => date('c'),
        'customerNote' => htmlspecialchars($input['customerNote'] ?? '')
    ];

    // Load existing orders
    $orders_file = $data_dir . '/orders.json';
    $orders = [];

    if (file_exists($orders_file)) {
        $orders_data = file_get_contents($orders_file);
        if ($orders_data !== false) {
            $orders = json_decode($orders_data, true) ?: [];
        }
    }

    // Add new order
    $orders[] = $order_data;

    // Save orders with error handling
    if (file_put_contents($orders_file, json_encode($orders, JSON_PRETTY_PRINT))) {
        echo json_encode([
            'success' => true, 
            'message' => 'Order placed successfully!',
            'orderId' => $order_id,
            'order' => $order_data
        ]);
    } else {
        throw new Exception('Failed to save order data');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Order processing failed',
        'message' => 'Please try again later'
    ]);
}
?>