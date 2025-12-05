<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://eez.page.gd');

try {
    // Get input data
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid input data']);
        exit;
    }

    $name = trim($input['name'] ?? '');
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';

    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'All fields are required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid email format']);
        exit;
    }

    if (strlen($password) < 6) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Password must be at least 6 characters']);
        exit;
    }

    // InfinityFree safe data directory
    $data_dir = 'data';
    if (!is_dir($data_dir)) {
        if (!mkdir($data_dir, 0755, true)) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Server configuration error']);
            exit;
        }
    }

    // Load existing users
    $users_file = $data_dir . '/users.json';
    $users = [];

    if (file_exists($users_file)) {
        $users_data = file_get_contents($users_file);
        if ($users_data !== false) {
            $users = json_decode($users_data, true) ?: [];
        }
    }

    // Check if email exists
    foreach ($users as $user) {
        if ($user['email'] === $email) {
            http_response_code(409);
            echo json_encode(['success' => false, 'error' => 'Email already registered']);
            exit;
        }
    }

    // Create new user
    $new_user = [
        'id' => time() . rand(100, 999),
        'name' => htmlspecialchars($name),
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'createdAt' => date('c'),
        'lastLogin' => null,
        'status' => 'active'
    ];

    $users[] = $new_user;

    // Save users with error handling
    if (file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT))) {
        // Remove password from response
        unset($new_user['password']);
        
        echo json_encode([
            'success' => true,
            'message' => 'Registration successful!',
            'user' => $new_user
        ]);
    } else {
        throw new Exception('Failed to save user data');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Registration failed',
        'message' => 'Please try again later'
    ]);
}
?>