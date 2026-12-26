<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['error' => 'Use POST with a JSON request body.']);
    exit;
}

$rawBody = file_get_contents('php://input');
if (!is_string($rawBody) || strlen($rawBody) > 20000) {
    http_response_code(413);
    echo json_encode(['error' => 'Request is too large.']);
    exit;
}

$payload = json_decode($rawBody, true);
if (!is_array($payload) || !isset($payload['text']) || !is_string($payload['text'])) {
    http_response_code(400);
    echo json_encode(['error' => 'A text string is required.']);
    exit;
}

$text = trim($payload['text']);
if ($text === '' || strlen($text) > 12000) {
    http_response_code(422);
    echo json_encode(['error' => 'Text must be between 1 and 12,000 bytes.']);
    exit;
}

$officialDomain = isset($payload['official_domain']) && is_string($payload['official_domain'])
    ? $payload['official_domain']
    : 'esewa.com.np';

require_once __DIR__ . '/../includes/analyzer_lib.php';
echo json_encode(analyze_scam_input($text, $officialDomain), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
