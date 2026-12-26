<?php
function parse_windows_wlan_interfaces(string $output): array
{
    $interfaces = [];
    $current = null;

    foreach (preg_split('/\r\n|\n|\r/', $output) as $line) {
        if (preg_match('/^\s*Name\s*:\s*(.*?)\s*$/i', $line, $matches)) {
            if (is_array($current)) {
                $interfaces[] = $current;
            }
            $current = [
                'name' => trim($matches[1]),
                'state' => 'unknown',
                'ssid' => '',
                'authentication' => '',
                'cipher' => '',
            ];
            continue;
        }

        if (!is_array($current)) {
            continue;
        }

        foreach (['State' => 'state', 'SSID' => 'ssid', 'Authentication' => 'authentication', 'Cipher' => 'cipher'] as $label => $key) {
            if (preg_match('/^\s*' . preg_quote($label, '/') . '\s*:\s*(.*?)\s*$/i', $line, $matches)) {
                $current[$key] = trim($matches[1]);
                break;
            }
        }
    }

    if (is_array($current)) {
        $interfaces[] = $current;
    }

    $interfaces = array_values(array_filter($interfaces, static function (array $interface): bool {
        return $interface['name'] !== '';
    }));

    foreach ($interfaces as &$interface) {
        $state = strtolower($interface['state']);
        $connected = $state === 'connected' || ($interface['ssid'] !== '' && $state !== 'disconnected');
        $interface['state'] = $connected ? 'connected' : ($state === 'disconnected' || $interface['ssid'] === '' ? 'disconnected' : 'unknown');
        if (!$connected) {
            $interface['ssid'] = '';
            $interface['authentication'] = '';
            $interface['cipher'] = '';
        }
    }
    unset($interface);

    return $interfaces;
}
