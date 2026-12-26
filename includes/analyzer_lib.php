<?php
function normalize_official_domain(string $value): ?string
{
    $candidate = trim($value);
    if ($candidate === '') {
        return null;
    }
    if (preg_match('/^https?:\/\//i', $candidate) === 1) {
        $candidate = parse_url($candidate, PHP_URL_HOST);
    } else {
        $candidate = explode('/', $candidate, 2)[0];
    }
    if (!is_string($candidate)) {
        return null;
    }

    $candidate = strtolower(preg_replace('/^www\./i', '', $candidate));
    return preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/i', $candidate) === 1
        ? $candidate
        : null;
}

function analyze_scam_input(string $text, string $officialDomain, string $lang = 'en'): array
{
    $officialDomain = normalize_official_domain($officialDomain);
    if ($officialDomain === null) {
        throw new InvalidArgumentException('Enter a valid official website domain.');
    }

    $language = $lang === 'np' ? 'np' : 'en';
    $messages = [
        'en' => [
            'credential' => 'Credential, OTP/MPIN, or KYC request',
            'urgency' => 'Urgency, threat, or reward pressure',
            'call' => 'Unsolicited call or remote-access cue',
            'domain' => 'Domain does not match the entered official website',
            'unusual_link' => 'Link uses an unusual or less secure address',
            'advice' => 'Never share OTP, MPIN, passwords, or remote access. Verify links by opening the official app or typing its known address yourself.',
        ],
        'np' => [
            'credential' => 'खाता विवरण, OTP/MPIN वा KYC अनुरोध',
            'urgency' => 'हतार, धम्की वा पुरस्कारको दबाब',
            'call' => 'अनपेक्षित कल वा रिमोट पहुँचको सङ्केत',
            'domain' => 'डोमेन लेखिएको आधिकारिक वेबसाइटसँग मेल खाँदैन',
            'unusual_link' => 'लिङ्कमा असामान्य वा कम सुरक्षित ठेगाना छ',
            'advice' => 'OTP, MPIN, पासवर्ड वा रिमोट पहुँच नदिनुहोस्। आधिकारिक एप खोल्नुहोस् वा आफूले चिनेको ठेगाना टाइप गरेर लिङ्क पुष्टि गर्नुहोस्।',
        ],
    ][$language];

    $flags = [];
    $score = 0;
    $lowerText = function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);

    $otpGuard = preg_match('/\b(?:otp|mpin|pin|cvv|password|passcode|verification code|one.time password|kyc)\b|ओटिपी|पासवर्ड|पिन/u', $lowerText) === 1;
    if ($otpGuard) {
        $score += 40;
        $flags[] = $messages['credential'];
    }

    $urgencyGuard = preg_match('/\b(?:urgent|immediately|blocked|freeze|suspended|verify now|account will close|winner|prize|reward)\b|तुरुन्त|बन्द|पुरस्कार/u', $lowerText) === 1;
    if ($urgencyGuard) {
        $score += 20;
        $flags[] = $messages['urgency'];
    }

    $callGuard = preg_match('/\b(?:call|phone|whatsapp|viber|remote access|anydesk|teamviewer|screen share)\b|फोन|कल गर्नुहोस्/u', $lowerText) === 1;
    if ($callGuard) {
        $score += 15;
        $flags[] = $messages['call'];
    }

    preg_match_all('~(?:https?://|www\.)[^\s<>"\']+|(?<![\w@])(?:\d{1,3}(?:\.\d{1,3}){3}|(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63})(?:/[^\s<>"\']*)?~i', $text, $matches);
    $domains = [];
    $seenLinks = [];
    foreach ($matches[0] as $candidate) {
        $candidate = rtrim($candidate, ".,;:!?)\]}");
        $url = preg_match('~^https?://~i', $candidate) ? $candidate : 'https://' . $candidate;
        $host = parse_url($url, PHP_URL_HOST);
        if (!is_string($host)) {
            continue;
        }
        $host = strtolower(preg_replace('/^www\./i', '', trim($host, '[]')));
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $linkKey = $scheme . '://' . $host;
        if (isset($seenLinks[$linkKey])) {
            continue;
        }
        $seenLinks[$linkKey] = true;
        $isOfficial = $host === $officialDomain || substr($host, -strlen('.' . $officialDomain)) === '.' . $officialDomain;
        $isSecure = $scheme === 'https';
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
                ? $messages['domain']
                : $messages['unusual_link'];
        }
    }

    $score = min(100, $score);
    $level = $score === 0 ? 'NONE' : ($score >= 60 ? 'HIGH' : ($score >= 25 ? 'MEDIUM' : 'LOW'));

    return [
        'score' => $score,
        'level' => $level,
        'flags' => array_values(array_unique($flags)),
        'domains' => $domains,
        'otp_guard' => $otpGuard,
        'call_guard' => $callGuard,
        'advice' => $messages['advice'],
    ];
}
