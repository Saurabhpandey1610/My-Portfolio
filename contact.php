<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['name']) || !isset($input['email']) || !isset($input['subject']) || !isset($input['message'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Sanitize and validate input
$name = trim($input['name']);
$email = filter_var(trim($input['email']), FILTER_SANITIZE_EMAIL);
$subject = trim($input['subject']);
$message = trim($input['message']);
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

if (strlen($message) < 10) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Message too short']);
    exit;
}

// Rate limiting (simple IP-based)
$rate_limit_file = "rate_limit_$ip.txt";
if (file_exists($rate_limit_file) && (time() - filemtime($rate_limit_file)) < 60) {
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Too many requests. Try again in 1 minute.']);
    exit;
}
file_put_contents($rate_limit_file, time());

// Insert using prepared statement (SQL injection proof)
$db = new Database();
$conn = $db->getConnection();

$stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message, ip_address) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $email, $subject, $message, $ip);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you! I\'ll get back to you within 24 hours.',
        'id' => $conn->insert_id
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to send message']);
}

$stmt->close();
$conn->close();
?>