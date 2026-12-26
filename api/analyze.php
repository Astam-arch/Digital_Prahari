<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['error' => 'Use POST with a JSON request body.']);
    exit;
}

require_once __DIR__ . '/../includes/csrf.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!csrf_token_is_valid($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
    http_response_code(403);
    echo json_encode(['error' => 'The analysis request could not be verified. Refresh the page and try again.']);
    exit;
}
session_write_close();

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

$lang = ($payload['lang'] ?? 'en') === 'np' ? 'np' : 'en';

require_once __DIR__ . '/../includes/analyzer_lib.php';
echo json_encode(
    analyze_scam_input($text, $lang),
    JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
);
