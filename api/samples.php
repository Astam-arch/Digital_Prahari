<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['error' => 'Use GET to load the sample messages.']);
    exit;
}

$samplePath = __DIR__ . '/../assets/samples/nepal_scams.json';
$sampleJson = is_readable($samplePath) ? file_get_contents($samplePath) : false;
$samples = is_string($sampleJson) ? json_decode($sampleJson, true) : null;
if (!is_array($samples) || json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(500);
    echo json_encode(['error' => 'Sample messages are unavailable.']);
    exit;
}

echo json_encode($samples, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

