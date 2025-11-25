<?php
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors, log them instead

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Check if cURL is available
if (!function_exists('curl_init')) {
    http_response_code(500);
    echo json_encode(['error' => 'cURL is not enabled on this server']);
    exit;
}

// API Key - Hidden from frontend
$apiKey = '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';

// Get request body
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request data']);
    exit;
}

// Prepare the request to OpenRouter
$ch = curl_init('https://openrouter.ai/api/v1/chat/completions');

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
    CURLOPT_TIMEOUT => 60,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $apiKey,
        'Content-Type: application/json',
        'HTTP-Referer: ' . (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : $_SERVER['HTTP_HOST']),
        'X-Title: The Pumpfun Company PFP Generator'
    ]
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

// Check for cURL errors
if ($error) {
    http_response_code(500);
    echo json_encode(['error' => 'cURL Error: ' . $error]);
    exit;
}

// Check if response is empty
if (empty($response)) {
    http_response_code(500);
    echo json_encode(['error' => 'Empty response from API', 'httpCode' => $httpCode]);
    exit;
}

// Log for debugging (optional, remove in production)
error_log("API Response Code: " . $httpCode);
error_log("API Response: " . substr($response, 0, 200));

http_response_code($httpCode);
echo $response;
?>
