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

    $name = trim($input['name'] ?? '');
    $email = trim($input['email'] ?? '');
    $message = trim($input['message'] ?? '');
    $subject = trim($input['subject'] ?? 'General Inquiry');

    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'All fields are required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid email format']);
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

    // Save contact message
    $message_data = [
        'id' => time() . rand(100, 999),
        'name' => htmlspecialchars($name),
        'email' => $email,
        'subject' => htmlspecialchars($subject),
        'message' => htmlspecialchars($message),
        'createdAt' => date('c'),
        'status' => 'new'
    ];

    $messages_file = $data_dir . '/contact_messages.json';
    $messages = [];

    if (file_exists($messages_file)) {
        $messages_data = file_get_contents($messages_file);
        if ($messages_data !== false) {
            $messages = json_decode($messages_data, true) ?: [];
        }
    }

    $messages[] = $message_data;

    if (file_put_contents($messages_file, json_encode($messages, JSON_PRETTY_PRINT))) {
        echo json_encode([
            'success' => true, 
            'message' => 'Message sent successfully! We will get back to you soon.',
            'message_id' => $message_data['id']
        ]);
    } else {
        throw new Exception('Failed to save message');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Failed to send message',
        'message' => 'Please try again later'
    ]);
}
?>