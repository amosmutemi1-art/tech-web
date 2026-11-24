<?php
/**
 * Nexora Tech - Lead & Inquiry Intake API
 * Processes consultation requests, performs server-side validation,
 * and saves incoming leads to data/inquiries.json.
 */

header('Content-Type: application/json; charset=UTF-8');

// Restrict to POST method only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method Not Allowed. Please send a POST request.'
    ]);
    exit;
}

// Read raw JSON request body
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid JSON payload received.'
    ]);
    exit;
}

// Extract and sanitize input fields
$name    = trim($data['name'] ?? '');
$email   = trim($data['email'] ?? '');
$company = trim($data['company'] ?? 'Independent / Startup');
$service = trim($data['service'] ?? 'General Consultation');
$budget  = trim($data['budget'] ?? 'Unspecified');
$message = trim($data['message'] ?? '');

// Strict Server-Side Validation
if (empty($name)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please provide your full name.']);
    exit;
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please provide a valid business email address.']);
    exit;
}

if (empty($message) || strlen($message) < 10) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Please provide a brief description of your project (min 10 characters).']);
    exit;
}

// Prepare secure record
$inquiryId = 'INQ-' . mt_rand(1000, 9999);
$record = [
    'id'         => $inquiryId,
    'name'       => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
    'email'      => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
    'company'    => htmlspecialchars($company, ENT_QUOTES, 'UTF-8'),
    'service'    => htmlspecialchars($service, ENT_QUOTES, 'UTF-8'),
    'budget'     => htmlspecialchars($budget, ENT_QUOTES, 'UTF-8'),
    'message'    => htmlspecialchars($message, ENT_QUOTES, 'UTF-8'),
    'status'     => 'New',
    'created_at' => date('Y-m-d H:i:s')
];

// Persistence to JSON file
$storageDir = __DIR__ . '/../data';
$storageFile = $storageDir . '/inquiries.json';

if (!is_dir($storageDir)) {
    mkdir($storageDir, 0755, true);
}

$inquiries = [];
if (file_exists($storageFile)) {
    $existing = file_get_contents($storageFile);
    $inquiries = json_decode($existing, true) ?? [];
}

// Prepend so the newest inquiry appears first
array_unshift($inquiries, $record);

if (file_put_contents($storageFile, json_encode($inquiries, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error: Unable to save inquiry. Please check file permissions.']);
    exit;
}

// Success response
echo json_encode([
    'success'   => true,
    'message'   => "Thank you {$name}! Your inquiry ({$inquiryId}) has been received. A senior engineer will review your scope within 24 hours.",
    'inquiryId' => $inquiryId
]);
