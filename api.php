<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://eez.page.gd');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

// Disable display errors in production (InfinityFree safe)
error_reporting(0);
ini_set('display_errors', 0);

// Get request path
$request_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Remove base path for InfinityFree
$base_path = '/api.php';
if (strpos($request_path, $base_path) === 0) {
    $request_path = substr($request_path, strlen($base_path));
}

// Simple routing with better error handling
try {
    if ($request_path === '/api/products' && $method == 'GET') {
        include 'products.php';
    } elseif ($request_path === '/api/orders' && $method == 'POST') {
        include 'create_order.php';
    } elseif ($request_path === '/api/register' && $method == 'POST') {
        include 'register.php';
    } elseif ($request_path === '/api/login' && $method == 'POST') {
        include 'login.php';
    } elseif ($request_path === '/api/contact' && $method == 'POST') {
        include 'contact.php';
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false, 
            'error' => 'Endpoint not found',
            'requested_path' => $request_path,
            'method' => $method,
            'available_endpoints' => [
                'GET /api/products',
                'POST /api/orders', 
                'POST /api/register',
                'POST /api/login',
                'POST /api/contact'
            ]
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Internal server error',
        'message' => 'Please try again later'
    ]);
}
?>