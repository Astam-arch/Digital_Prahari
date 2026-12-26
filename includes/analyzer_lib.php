<?php
function check_domain_online_status(string $host): array
{
    if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
        return ['status' => 'ip_address', 'http_status' => null];
    }
    if (preg_match('/[^\x00-\x7F]/', $host) === 1) {
        return ['status' => 'unsupported_hostname', 'http_status' => null];
    }
    if (!function_exists('curl_init') || !function_exists('dns_get_record')) {
        return ['status' => 'unavailable', 'http_status' => null];
    }

    $records = @dns_get_record($host, DNS_A | DNS_AAAA);
    if ($records === false) {
        return ['status' => 'dns_error', 'http_status' => null];
    }
    if ($records === []) {
        return ['status' => 'dns_unresolved', 'http_status' => null];
    }

    $publicAddresses = [];
    foreach ($records as $record) {
        $address = $record['ip'] ?? $record['ipv6'] ?? null;
        if (is_string($address)
            && filter_var(
                $address,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            ) !== false) {
            $publicAddresses[] = $address;
        }
    }
    $publicAddresses = array_slice(array_values(array_unique($publicAddresses)), 0, 2);
    if ($publicAddresses === []) {
        return ['status' => 'no_public_address', 'http_status' => null];
    }

    $tlsVerificationFailed = false;
    foreach ($publicAddresses as $address) {
        $curl = curl_init('https://' . $host . '/');
        if ($curl === false) {
            return ['status' => 'unavailable', 'http_status' => null];
        }
        $curlAddress = strpos($address, ':') === false ? $address : '[' . $address . ']';
        $options = [
            CURLOPT_NOBODY => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_MAXREDIRS => 0,
            CURLOPT_CONNECTTIMEOUT_MS => 1200,
            CURLOPT_TIMEOUT_MS => 2500,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_RESOLVE => [$host . ':443:' . $curlAddress],
            CURLOPT_PROXY => '',
            CURLOPT_USERAGENT => 'DigitalPrahari-Link-Check/1.0',
        ];
        if (!curl_setopt_array($curl, $options)) {
            curl_close($curl);
            return ['status' => 'unavailable', 'http_status' => null];
        }

        $response = curl_exec($curl);
        $errorCode = curl_errno($curl);
        $httpStatus = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        curl_close($curl);

        if ($response !== false && $httpStatus >= 100) {
            return ['status' => 'reachable', 'http_status' => $httpStatus];
        }
        if (in_array($errorCode, [CURLE_SSL_CONNECT_ERROR, CURLE_SSL_PEER_CERTIFICATE, CURLE_SSL_CERTPROBLEM], true)) {
            $tlsVerificationFailed = true;
        }
    }

    return [
        'status' => $tlsVerificationFailed ? 'tls_unverified' : 'https_unreachable',
        'http_status' => null,
    ];
}

function get_domain_suffix_details(string $host, string $lang = 'en'): array
{
    $isNepali = $lang === 'np';
    $host = strtolower(rtrim(trim($host, '[]'), '.'));
    if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
        return [
            'domain_label' => '',
            'suffix' => '',
            'tld' => '',
            'tld_type' => 'IP address',
            'tld_country' => '',
        ];
    }
    $labels = explode('.', $host);
    $compoundSuffixes = [
        'com.np', 'org.np', 'net.np', 'edu.np', 'gov.np', 'mil.np',
        'ac.uk', 'co.uk', 'gov.uk', 'net.uk', 'org.uk',
        'com.au', 'edu.au', 'gov.au', 'net.au', 'org.au',
        'ac.nz', 'co.nz', 'govt.nz', 'net.nz', 'org.nz',
        'ac.in', 'co.in', 'firm.in', 'gen.in', 'ind.in', 'net.in', 'org.in',
        'com.bd', 'edu.bd', 'gov.bd', 'net.bd', 'org.bd',
        'com.br', 'gov.br', 'net.br', 'org.br',
        'com.cn', 'edu.cn', 'gov.cn', 'net.cn', 'org.cn',
        'com.hk', 'edu.hk', 'gov.hk', 'net.hk', 'org.hk',
        'co.jp', 'go.jp', 'ne.jp', 'or.jp',
        'com.my', 'edu.my', 'gov.my', 'net.my', 'org.my',
        'com.sg', 'edu.sg', 'gov.sg', 'net.sg', 'org.sg',
        'com.tr', 'edu.tr', 'gov.tr', 'net.tr', 'org.tr',
    ];
    $lastTwoLabels = count($labels) >= 2 ? implode('.', array_slice($labels, -2)) : '';
    $suffixLength = in_array($lastTwoLabels, $compoundSuffixes, true) ? 2 : 1;
    $topLevelDomain = count($labels) >= 2 ? '.' . end($labels) : '';
    $suffix = count($labels) > $suffixLength
        ? '.' . implode('.', array_slice($labels, -$suffixLength))
        : '';
    $domainLabel = count($labels) > $suffixLength
        ? $labels[count($labels) - $suffixLength - 1]
        : '';
    $countryNames = $isNepali
        ? ['fr' => 'फ्रान्स', 'np' => 'नेपाल', 'us' => 'संयुक्त राज्य अमेरिका']
        : ['fr' => 'France', 'np' => 'Nepal', 'us' => 'United States'];
    $tld = strtolower(ltrim($topLevelDomain, '.'));
    $genericTlds = [
        'aero', 'app', 'asia', 'biz', 'blog', 'cat', 'cloud', 'club', 'com', 'coop',
        'dev', 'edu', 'gov', 'info', 'int', 'jobs', 'link', 'live', 'mil', 'mobi',
        'museum', 'name', 'net', 'online', 'org', 'post', 'pro', 'shop', 'site',
        'space', 'store', 'tech', 'tel', 'top', 'travel', 'vip', 'website', 'world',
        'xyz', 'xxx',
    ];
    $tldType = preg_match('/^(?:[a-z]{2}|\p{L}{2})$/iu', $tld) === 1
        ? ($isNepali ? 'देश-कोड TLD' : 'Country-code TLD')
        : (in_array($tld, $genericTlds, true)
            ? ($isNepali ? 'सामान्य TLD' : 'Generic TLD')
            : ($isNepali ? 'अवर्गीकृत अन्त्य' : 'Unclassified suffix'));

    return [
        'domain_label' => $domainLabel,
        'suffix' => $suffix,
        'tld' => $topLevelDomain,
        'tld_type' => $tldType,
        'tld_country' => $countryNames[$tld] ?? '',
    ];
}

function analyze_scam_input(string $text, string $lang = 'en'): array
{
    $language = $lang === 'np' ? 'np' : 'en';
    $messages = [
        'en' => [
            'credential' => 'Credential, OTP/MPIN, or KYC request',
            'urgency' => 'Urgency, threat, or reward pressure',
            'call' => 'Unsolicited call or remote-access cue',
            'http' => 'Link explicitly uses HTTP, which does not encrypt the connection',
            'certificate' => 'HTTPS TLS certificate could not be verified; do not trust this connection',
            'other_scheme' => 'Link uses an unusual address scheme',
            'ip' => 'Link uses a raw IP address instead of a recognizable domain',
            'idn' => 'Internationalized or punycode hostname may hide look-alike characters',
            'advice' => 'Never enter passwords or OTPs from a message link. Open the organization’s official app or type its known address yourself. HTTPS and familiar endings do not prove a site is genuine.',
        ],
        'np' => [
            'credential' => 'खाता विवरण, OTP/MPIN वा KYC अनुरोध',
            'urgency' => 'हतार, धम्की वा पुरस्कारको दबाब',
            'call' => 'अनपेक्षित कल वा रिमोट पहुँचको सङ्केत',
            'http' => 'लिङ्कमा HTTP छ, जसले जडान इन्क्रिप्ट गर्दैन',
            'certificate' => 'HTTPS TLS प्रमाणपत्र प्रमाणीकरण भएन; यो जडानमा विश्वास नगर्नुहोस्',
            'other_scheme' => 'लिङ्कमा असामान्य ठेगाना योजना छ',
            'ip' => 'लिङ्कले परिचित डोमेनको सट्टा सीधै IP ठेगाना प्रयोग गर्छ',
            'idn' => 'अन्तर्राष्ट्रियकृत वा punycode होस्टनामले उस्तै देखिने अक्षर लुकाउन सक्छ',
            'advice' => 'सन्देशको लिङ्कबाट पासवर्ड वा OTP नराख्नुहोस्। संस्थाको आधिकारिक एप खोल्नुहोस् वा आफूले चिनेको ठेगाना आफैँ टाइप गर्नुहोस्। HTTPS र परिचित डोमेन अन्त्यले साइट वास्तविक हो भन्ने प्रमाणित गर्दैन।',
        ],
    ][$language];

    $flags = [];
    $hasHttpLink = false;
    $hasOtherScheme = false;
    $hasIpAddress = false;
    $hasInternationalizedDomain = false;
    $hasUnverifiedCertificate = false;
    $hasUnverifiedOnlineStatus = false;
    $lowerText = function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);

    $otpGuard = preg_match('/\b(?:otp|mpin|pin|cvv|password|passcode|verification code|one.time password|kyc)\b|ओटिपी|पासवर्ड|पिन/u', $lowerText) === 1;
    if ($otpGuard) {
        $flags[] = $messages['credential'];
    }

    $urgencyGuard = preg_match('/\b(?:urgent|immediately|blocked|freeze|suspended|verify now|account will close|winner|prize|reward)\b|तुरुन्त|बन्द|पुरस्कार/u', $lowerText) === 1;
    if ($urgencyGuard) {
        $flags[] = $messages['urgency'];
    }

    $callGuard = preg_match('/\b(?:call|phone|whatsapp|viber|remote access|anydesk|teamviewer|screen share)\b|फोन|कल गर्नुहोस्/u', $lowerText) === 1;
    if ($callGuard) {
        $flags[] = $messages['call'];
    }

    preg_match_all('~(?:[a-z][a-z0-9+.-]*://|www\.)[^\s<>"\']+|(?<![\p{L}\p{N}_@])(?:\d{1,3}(?:\.\d{1,3}){3}|(?:[\p{L}\p{N}](?:[\p{L}\p{N}-]{0,61}[\p{L}\p{N}])?\.)+[\p{L}]{2,63})(?:/[^\s<>"\']*)?~iu', $text, $matches);
    $domains = [];
    $seenLinks = [];
    $onlineChecksByHost = [];
    foreach ($matches[0] as $candidate) {
        $candidate = rtrim($candidate, ".,;:!?)\]}");
        $hasExplicitScheme = preg_match('~^[a-z][a-z0-9+.-]*://~i', $candidate) === 1;
        $url = $hasExplicitScheme ? $candidate : 'https://' . $candidate;
        $host = parse_url($url, PHP_URL_HOST);
        if (!is_string($host)) {
            continue;
        }
        $host = preg_replace('/^www\./i', '', trim($host, '[]'));
        $host = function_exists('mb_strtolower') ? mb_strtolower($host, 'UTF-8') : strtolower($host);
        $scheme = $hasExplicitScheme ? strtolower((string) parse_url($url, PHP_URL_SCHEME)) : 'unspecified';
        $linkKey = $scheme . '://' . $host;
        if (isset($seenLinks[$linkKey])) {
            continue;
        }
        $seenLinks[$linkKey] = true;
        $isSecure = $scheme === 'https';
        $looksLikeIp = filter_var($host, FILTER_VALIDATE_IP) !== false;
        $hasPunycode = strpos($host, 'xn--') !== false;
        $hasUnicode = preg_match('/[^\x00-\x7F]/', $host) === 1;
        $isInternationalized = $hasPunycode || $hasUnicode;
        $domainParts = get_domain_suffix_details($host, $language);
        if (!array_key_exists($host, $onlineChecksByHost)) {
            $onlineChecksByHost[$host] = count($onlineChecksByHost) < 4
                ? check_domain_online_status($host)
                : ['status' => 'check_limit', 'http_status' => null];
        }
        if ($onlineChecksByHost[$host]['status'] === 'tls_unverified') {
            $hasUnverifiedCertificate = true;
            $flags[] = $messages['certificate'] . ' (' . $host . ')';
        }
        if ($onlineChecksByHost[$host]['status'] !== 'reachable') {
            $hasUnverifiedOnlineStatus = true;
        }
        $domains[] = [
            'host' => $host,
            'secure' => $isSecure,
            'ip_address' => $looksLikeIp,
            'punycode' => $hasPunycode,
            'internationalized' => $isInternationalized,
            'online_check' => $onlineChecksByHost[$host],
            'scheme' => $scheme,
            'domain_label' => $domainParts['domain_label'],
            'suffix' => $domainParts['suffix'],
            'tld' => $domainParts['tld'],
            'tld_type' => $domainParts['tld_type'],
            'tld_country' => $domainParts['tld_country'],
        ];
        if ($scheme === 'http') {
            $hasHttpLink = true;
            $flags[] = $messages['http'];
        } elseif ($hasExplicitScheme && $scheme !== 'https') {
            $hasOtherScheme = true;
            $flags[] = $messages['other_scheme'];
        }
        if ($looksLikeIp) {
            $hasIpAddress = true;
            $flags[] = $messages['ip'];
        }
        if ($isInternationalized) {
            $hasInternationalizedDomain = true;
            $flags[] = $messages['idn'];
        }
    }

    $riskFactors = [
        ['label' => $messages['credential'], 'points' => 40, 'detected' => $otpGuard],
        ['label' => $messages['urgency'], 'points' => 20, 'detected' => $urgencyGuard],
        ['label' => $messages['call'], 'points' => 15, 'detected' => $callGuard],
        ['label' => $messages['http'], 'points' => 20, 'detected' => $hasHttpLink],
        ['label' => $messages['certificate'], 'points' => 25, 'detected' => $hasUnverifiedCertificate],
        ['label' => $messages['other_scheme'], 'points' => 20, 'detected' => $hasOtherScheme],
        ['label' => $messages['ip'], 'points' => 25, 'detected' => $hasIpAddress],
        ['label' => $messages['idn'], 'points' => 25, 'detected' => $hasInternationalizedDomain],
        [
            'label' => $language === 'np'
                ? 'डोमेन अन्त्य (.com, .np, .fr, .us, .xyz) आफैँले जोखिम अङ्क दिँदैन'
                : 'TLD ending (.com, .np, .fr, .us, .xyz) alone adds no risk points',
            'points' => 0,
            'detected' => false,
        ],
    ];
    $score = 0;
    foreach ($riskFactors as $factor) {
        if ($factor['detected']) {
            $score += $factor['points'];
        }
    }
    $score = min(100, $score);
    $level = $score === 0
        ? ($hasUnverifiedOnlineStatus ? 'UNVERIFIED' : 'NONE')
        : ($score >= 60 ? 'HIGH' : ($score >= 25 ? 'MEDIUM' : 'LOW'));

    return [
        'score' => $score,
        'level' => $level,
        'flags' => array_values(array_unique($flags)),
        'domains' => $domains,
        'risk_factors' => $riskFactors,
        'otp_guard' => $otpGuard,
        'call_guard' => $callGuard,
        'advice' => $messages['advice'],
    ];
}
