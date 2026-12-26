<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');

function wifi_status_response(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    wifi_status_response(405, ['error' => 'Use POST to check the local Windows computer.']);
}

$httpHost = (string) ($_SERVER['HTTP_HOST'] ?? '');
$host = parse_url('http://' . $httpHost, PHP_URL_HOST);
$host = is_string($host) ? strtolower(trim($host, '[]')) : '';
$remoteAddress = strtolower((string) ($_SERVER['REMOTE_ADDR'] ?? ''));
$loopbackHosts = ['localhost', '127.0.0.1', '::1'];
$loopbackAddresses = ['127.0.0.1', '::1', '::ffff:127.0.0.1'];
if (!in_array($host, $loopbackHosts, true) || !in_array($remoteAddress, $loopbackAddresses, true)) {
    wifi_status_response(403, ['error' => 'Automatic detection is limited to this computer through localhost.']);
}

$origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
if ($origin !== '') {
    $originHost = parse_url($origin, PHP_URL_HOST);
    $originHost = is_string($originHost) ? strtolower(trim($originHost, '[]')) : '';
    $originScheme = strtolower((string) parse_url($origin, PHP_URL_SCHEME));
    $requestScheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $originPort = parse_url($origin, PHP_URL_PORT);
    $hostPort = parse_url('http://' . $httpHost, PHP_URL_PORT);
    $originPort = is_int($originPort) ? $originPort : ($originScheme === 'https' ? 443 : 80);
    $requestPort = is_int($hostPort) ? $hostPort : (int) ($_SERVER['SERVER_PORT'] ?? 80);
    if ($originHost !== $host || $originScheme !== $requestScheme || $originPort !== $requestPort) {
        wifi_status_response(403, ['error' => 'Cross-origin requests are not allowed.']);
    }
}

require_once __DIR__ . '/../includes/csrf.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!csrf_token_is_valid($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
    wifi_status_response(403, ['error' => 'The local detection request could not be verified. Refresh the page and try again.']);
}

if (PHP_OS_FAMILY !== 'Windows') {
    wifi_status_response(501, ['error' => 'Automatic adapter detection is supported only on Windows.']);
}

$disabledFunctions = array_map('trim', explode(',', (string) ini_get('disable_functions')));
if (!function_exists('proc_open') || in_array('proc_open', $disabledFunctions, true)) {
    wifi_status_response(503, ['error' => 'Windows network detection is unavailable because process access is disabled in PHP.']);
}

$script = <<<'PS'
$ErrorActionPreference = 'Stop'
[Console]::OutputEncoding = [System.Text.UTF8Encoding]::new($false)
$adapters = @(
    Get-CimInstance -ClassName Win32_NetworkAdapter -ErrorAction Stop |
    Where-Object { $_.PhysicalAdapter -and $_.NetEnabled -and $_.NetConnectionStatus -eq 2 } |
    ForEach-Object {
        $kind = switch ($_.AdapterTypeID) {
            0 { 'ethernet' }
            9 { 'wifi' }
            default { 'other' }
        }
        $name = if ([string]::IsNullOrWhiteSpace($_.NetConnectionID)) { $_.Name } else { $_.NetConnectionID }
        $speed = if ($_.Speed) { [Math]::Round(([double]$_.Speed / 1000000), 0) } else { $null }
        [pscustomobject]@{ name = $name; kind = $kind; speed_mbps = $speed }
    }
)
$wlan = (& netsh.exe wlan show interfaces 2>$null | Out-String)
[pscustomobject]@{ adapters = $adapters; wlan = $wlan } | ConvertTo-Json -Depth 4 -Compress
PS;

$pipes = [];
$process = proc_open(
    ['powershell.exe', '-NoLogo', '-NoProfile', '-NonInteractive', '-Command', $script],
    [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ],
    $pipes,
    null,
    null,
    ['bypass_shell' => true]
);

if (!is_resource($process)) {
    wifi_status_response(503, ['error' => 'Could not start the local Windows network check.']);
}

fclose($pipes[0]);
$output = stream_get_contents($pipes[1]);
stream_get_contents($pipes[2]);
fclose($pipes[1]);
fclose($pipes[2]);
$exitCode = proc_close($process);

if (!is_string($output) || trim($output) === '' || $exitCode !== 0) {
    error_log('Local Windows network detection failed with exit code ' . $exitCode . '.');
    wifi_status_response(502, ['error' => 'Windows could not return network details. Check that PowerShell and WLAN AutoConfig are available.']);
}

$details = json_decode($output, true);
if (!is_array($details) || !is_string($details['wlan'] ?? null) || !is_array($details['adapters'] ?? null)) {
    error_log('Local Windows network detection returned an invalid response.');
    wifi_status_response(502, ['error' => 'Windows returned network details in an unexpected format.']);
}

require_once __DIR__ . '/../includes/windows_network.php';
$adapters = [];
foreach ($details['adapters'] as $adapter) {
    if (!is_array($adapter) || !is_string($adapter['name'] ?? null) || !is_string($adapter['kind'] ?? null)) {
        continue;
    }
    $adapters[] = [
        'name' => $adapter['name'],
        'type' => in_array($adapter['kind'], ['wifi', 'ethernet'], true) ? $adapter['kind'] : 'other',
        'speed_mbps' => is_numeric($adapter['speed_mbps'] ?? null) ? (int) $adapter['speed_mbps'] : null,
    ];
}

wifi_status_response(200, [
    'wifi_interfaces' => parse_windows_wlan_interfaces($details['wlan']),
    'connected_adapters' => $adapters,
]);
