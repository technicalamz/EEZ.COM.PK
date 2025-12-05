<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://eez.page.gd');

try {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid input data']);
        exit;
    }

    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';

    // Validation
    if (empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Email and password are required']);
        exit;
    }

    // InfinityFree safe data directory
    $data_dir = 'data';
    $users_file = $data_dir . '/users.json';
    $users = [];

    // Load users from file
    if (file_exists($users_file)) {
        $users_data = file_get_contents($users_file);
        if ($users_data !== false) {
            $users = json_decode($users_data, true) ?: [];
        }
    }

    // Demo user for testing
    $demo_user = [
        'id' => 1001,
        'name' => 'Demo Customer',
        'email' => 'customer@eez.page.gd',
        'password' => password_hash('demo123', PASSWORD_DEFAULT),
        'createdAt' => date('c'),
        'lastLogin' => date('c'),
        'status' => 'active'
    ];

    // Add demo user if no users exist
    if (empty($users)) {
        $users[] = $demo_user;
        if (!is_dir($data_dir)) {
            mkdir($data_dir, 0755, true);
        }
        file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT));
    }

    // Find user
    $user = null;
    foreach ($users as $u) {
        if ($u['email'] === $email) {
            $user = $u;
            break;
        }
    }

    // Check demo credentials (for testing)
    $isDemoUser = ($email === 'customer@eez.page.gd' && $password === 'demo123');
    
    if ($user && ($isDemoUser || password_verify($password, $user['password']))) {
        // Update last login
        $user['lastLogin'] = date('c');
        
        // Update in file if not demo user
        if (!$isDemoUser) {
            foreach ($users as &$u) {
                if ($u['email'] === $email) {
                    $u['lastLogin'] = $user['lastLogin'];
                    break;
                }
            }
            file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT));
        }
        
        // Remove password from response
        unset($user['password']);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Login successful',
            'user' => $user,
            'token' => 'auth_' . $user['id']
        ]);
    } else {
        http_response_code(401);
        echo json_encode([
            'success' => false, 
            'error' => 'Invalid email or password',
            'demo_credentials' => 'Try: customer@eez.page.gd / demo123'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Login failed',
        'message' => 'Please try again later'
    ]);
}
?>