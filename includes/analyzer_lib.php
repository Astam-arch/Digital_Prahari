<?php
function analyze_scam_input(string $text, string $officialDomain = 'esewa.com.np'): array
{
    $flags = [];
    $score = 0;
    $lowerText = function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);

    $otpGuard = preg_match('/\b(?:otp|mpin|pin|cvv|password|passcode|verification code|one.time password|kyc)\b|ओटिपी|पासवर्ड|पिन/u', $lowerText) === 1;
    if ($otpGuard) {
        $score += 40;
        $flags[] = 'Credential, OTP/MPIN, or KYC request';
    }

    $urgencyGuard = preg_match('/\b(?:urgent|immediately|blocked|freeze|suspended|verify now|account will close|winner|prize|reward)\b|तुरुन्त|बन्द|पुरस्कार/u', $lowerText) === 1;
    if ($urgencyGuard) {
        $score += 20;
        $flags[] = 'Urgency, threat, or reward pressure';
    }

    $callGuard = preg_match('/\b(?:call|phone|whatsapp|viber|remote access|anydesk|teamviewer|screen share)\b|फोन|कल गर्नुहोस्/u', $lowerText) === 1;
    if ($callGuard) {
        $score += 15;
        $flags[] = 'Unsolicited call or remote-access cue';
    }

    $officialDomain = strtolower(trim($officialDomain));
    $officialDomain = preg_replace('/^https?:\/\//', '', $officialDomain);
    $officialDomain = preg_replace('/^www\./', '', $officialDomain);
    $officialDomain = explode('/', $officialDomain, 2)[0];
    if (!is_string($officialDomain) || !preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/i', $officialDomain)) {
        $officialDomain = 'esewa.com.np';
    }

    preg_match_all('~(?:https?://|www\.)[^\s<>"\']+|(?<![\w@])(?:[a-z0-9-]+\.)+(?:com\.np|org\.np|gov\.np|com|net|org|xyz|info|online|site|app|io)(?:/[^\s<>"\']*)?~i', $text, $matches);
    $domains = [];
    foreach ($matches[0] as $candidate) {
        $candidate = rtrim($candidate, ".,;:!?)\]}");
        $url = preg_match('~^https?://~i', $candidate) ? $candidate : 'https://' . $candidate;
        $host = parse_url($url, PHP_URL_HOST);
        if (!is_string($host)) {
            continue;
        }
        $host = strtolower(preg_replace('/^www\./i', '', $host));
        $isOfficial = $host === $officialDomain || substr($host, -strlen('.' . $officialDomain)) === '.' . $officialDomain;
        $isSecure = strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https';
        $looksLikeIp = filter_var($host, FILTER_VALIDATE_IP) !== false;
        $hasPunycode = strpos($host, 'xn--') !== false;
        $domains[] = [
            'host' => $host,
            'official' => $isOfficial,
            'secure' => $isSecure,
            'ip_address' => $looksLikeIp,
            'punycode' => $hasPunycode,
        ];
        if (!$isOfficial || !$isSecure || $looksLikeIp || $hasPunycode) {
            $score += 35;
            $flags[] = !$isOfficial
                ? 'Domain does not match the entered official website'
                : 'Link uses an unusual or less secure address';
        }
    }

    $score = min(100, $score);
    $level = $score >= 60 ? 'HIGH' : ($score >= 25 ? 'MEDIUM' : 'LOW');

    return [
        'score' => $score,
        'level' => $level,
        'flags' => array_values(array_unique($flags)),
        'domains' => $domains,
        'otp_guard' => $otpGuard,
        'call_guard' => $callGuard,
        'advice' => 'Never share OTP, MPIN, passwords, or remote access. Verify links by opening the official app or typing its known address yourself.',
    ];
}
