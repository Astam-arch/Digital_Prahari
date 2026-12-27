<?php
function get_url_request_error(string $requestTarget, string $scheme, int $port): ?string
{
    if (!in_array($scheme, ['http', 'https'], true)) {
        return 'unsupported_scheme';
    }
    if ($port !== ($scheme === 'https' ? 443 : 80)) {
        return 'unsupported_port';
    }
    if (strlen($requestTarget) > 4096) {
        return 'url_too_long';
    }
    if ($requestTarget === '' || $requestTarget[0] !== '/'
        || preg_match('/[\x00-\x20\x7F\\\\]/', $requestTarget) === 1) {
        return 'invalid_url';
    }

    return null;
}

function check_domain_online_status(string $host, string $requestTarget = '/', string $scheme = 'https', int $port = 443): array
{
    $requestError = get_url_request_error($requestTarget, $scheme, $port);
    if ($requestError !== null) {
        return ['status' => $requestError, 'http_status' => null];
    }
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
        $curl = curl_init($scheme . '://' . $host . ':' . $port . $requestTarget);
        if ($curl === false) {
            return ['status' => 'unavailable', 'http_status' => null];
        }
        $curlAddress = strpos($address, ':') === false ? $address : '[' . $address . ']';
        $responseHeaders = [];
        $headersComplete = true;
        $headerBytes = 0;
        $headerCount = 0;
        $options = [
            CURLOPT_NOBODY => true,
            CURLOPT_PATH_AS_IS => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_MAXREDIRS => 0,
            CURLOPT_CONNECTTIMEOUT_MS => 1200,
            CURLOPT_TIMEOUT_MS => 2500,
            CURLOPT_PROTOCOLS => $scheme === 'https' ? CURLPROTO_HTTPS : CURLPROTO_HTTP,
            CURLOPT_REDIR_PROTOCOLS => $scheme === 'https' ? CURLPROTO_HTTPS : CURLPROTO_HTTP,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_RESOLVE => [$host . ':' . $port . ':' . $curlAddress],
            CURLOPT_PROXY => '',
            CURLOPT_USERAGENT => 'DigitalPrahari-Link-Check/1.0',
            CURLOPT_HEADERFUNCTION => static function ($curlHandle, string $line) use (&$responseHeaders, &$headersComplete, &$headerBytes, &$headerCount): int {
                $length = strlen($line);
                if (preg_match('/^HTTP\/\S+\s+\d+/i', $line) === 1) {
                    $responseHeaders = [];
                    $headerBytes = 0;
                    $headerCount = 0;
                }
                $headerBytes += $length;
                $headerCount++;
                if ($headerBytes > 16384 || $headerCount > 64) {
                    $headersComplete = false;
                    return $length;
                }
                if (strpos($line, ':') !== false) {
                    [$name, $value] = explode(':', $line, 2);
                    $name = strtolower(trim($name));
                    if (in_array($name, [
                        'strict-transport-security',
                        'content-security-policy',
                        'x-content-type-options',
                        'referrer-policy',
                        'x-frame-options',
                        'set-cookie',
                    ], true)) {
                        $responseHeaders[$name][] = trim($value);
                    }
                }
                return $length;
            },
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
            $result = [
                'status' => 'reachable',
                'http_status' => $httpStatus,
            ];
            if ($scheme === 'https') {
                $result['security_posture'] = assess_security_response_headers($responseHeaders, $headersComplete);
            }
            return $result;
        }
        if ($scheme === 'https'
            && in_array($errorCode, [CURLE_SSL_CONNECT_ERROR, CURLE_SSL_PEER_CERTIFICATE, CURLE_SSL_CERTPROBLEM], true)) {
            $tlsVerificationFailed = true;
        }
    }

    return [
        'status' => $tlsVerificationFailed ? 'tls_unverified' : ($scheme === 'https' ? 'https_unreachable' : 'http_unreachable'),
        'http_status' => null,
    ];
}

function assess_security_response_headers(array $headers, bool $complete = true): array
{
    if (!$complete) {
        return [
            'complete' => false,
            'missing' => [],
            'cookies_observed' => null,
            'cookies_missing_secure' => null,
            'cookies_missing_httponly' => null,
            'cookies_missing_samesite' => null,
            'samesite_none_without_secure' => null,
        ];
    }

    $missing = [];
    if (empty($headers['strict-transport-security'])) {
        $missing[] = 'hsts';
    }
    if (empty($headers['content-security-policy'])) {
        $missing[] = 'csp';
    }
    if (empty($headers['x-content-type-options'])
        || !in_array('nosniff', array_map('strtolower', $headers['x-content-type-options']), true)) {
        $missing[] = 'nosniff';
    }
    if (empty($headers['referrer-policy'])) {
        $missing[] = 'referrer_policy';
    }
    $hasFrameProtection = !empty($headers['x-frame-options']);
    foreach ($headers['content-security-policy'] ?? [] as $policy) {
        if (preg_match('/(?:^|;)\s*frame-ancestors(?:\s|;|$)/i', $policy) === 1) {
            $hasFrameProtection = true;
        }
    }
    if (!$hasFrameProtection) {
        $missing[] = 'frame_protection';
    }

    $cookiesObserved = 0;
    $cookiesMissingSecure = 0;
    $cookiesMissingHttpOnly = 0;
    $cookiesMissingSameSite = 0;
    $sameSiteNoneWithoutSecure = 0;
    foreach ($headers['set-cookie'] ?? [] as $cookieHeader) {
        $cookiesObserved++;
        $attributes = array_slice(explode(';', $cookieHeader), 1);
        $hasSecure = false;
        $hasHttpOnly = false;
        $sameSite = null;
        foreach ($attributes as $attribute) {
            $parts = explode('=', trim($attribute), 2);
            $name = strtolower(trim($parts[0]));
            if ($name === 'secure') {
                $hasSecure = true;
            } elseif ($name === 'httponly') {
                $hasHttpOnly = true;
            } elseif ($name === 'samesite') {
                $sameSite = strtolower(trim($parts[1] ?? ''));
            }
        }
        if (!$hasSecure) {
            $cookiesMissingSecure++;
        }
        if (!$hasHttpOnly) {
            $cookiesMissingHttpOnly++;
        }
        if ($sameSite === null || $sameSite === '') {
            $cookiesMissingSameSite++;
        }
        if ($sameSite === 'none' && !$hasSecure) {
            $sameSiteNoneWithoutSecure++;
        }
    }

    return [
        'complete' => true,
        'missing' => $missing,
        'cookies_observed' => $cookiesObserved,
        'cookies_missing_secure' => $cookiesMissingSecure,
        'cookies_missing_httponly' => $cookiesMissingHttpOnly,
        'cookies_missing_samesite' => $cookiesMissingSameSite,
        'samesite_none_without_secure' => $sameSiteNoneWithoutSecure,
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

function classify_social_platform_host(string $host): array
{
    $host = strtolower(rtrim($host, '.'));
    $officialDomains = [
        'WhatsApp' => ['whatsapp.com', 'whatsapp.net', 'wa.me'],
        'Facebook' => ['facebook.com', 'fb.com', 'fb.me'],
        'Instagram' => ['instagram.com', 'ig.me'],
        'Snapchat' => ['snapchat.com', 'snap.com'],
        'Messenger' => ['messenger.com', 'm.me'],
        'TikTok' => ['tiktok.com'],
        'Telegram' => ['telegram.org', 'telegram.me', 't.me'],
        'Viber' => ['viber.com'],
        'X' => ['x.com', 'twitter.com'],
        'YouTube' => ['youtube.com', 'youtu.be'],
        'LinkedIn' => ['linkedin.com'],
        'Discord' => ['discord.com', 'discord.gg'],
    ];

    foreach ($officialDomains as $platform => $domains) {
        foreach ($domains as $domain) {
            if ($host === $domain || substr($host, -strlen($domain) - 1) === '.' . $domain) {
                return [
                    'name' => $platform,
                    'is_official' => true,
                    'is_lookalike' => false,
                ];
            }
        }
    }

    $brandMarkers = [
        'WhatsApp' => 'whatsapp',
        'Facebook' => 'facebook',
        'Instagram' => 'instagram',
        'Snapchat' => 'snapchat',
        'Messenger' => 'messenger',
        'TikTok' => 'tiktok',
        'Telegram' => 'telegram',
        'Viber' => 'viber',
        'X' => 'twitter',
        'YouTube' => 'youtube',
        'LinkedIn' => 'linkedin',
        'Discord' => 'discord',
    ];
    foreach ($brandMarkers as $platform => $marker) {
        if (strpos($host, $marker) !== false) {
            return [
                'name' => $platform,
                'is_official' => false,
                'is_lookalike' => true,
            ];
        }
    }

    return [
        'name' => null,
        'is_official' => false,
        'is_lookalike' => false,
    ];
}

function is_temporary_tunnel_host(string $host): bool
{
    $host = strtolower(rtrim($host, '.'));
    $tunnelDomains = [
        'trycloudflare.com',
        'ngrok-free.app',
        'ngrok.io',
        'ngrok.app',
        'loca.lt',
        'localtunnel.me',
    ];

    foreach ($tunnelDomains as $domain) {
        if ($host === $domain || substr($host, -strlen($domain) - 1) === '.' . $domain) {
            return true;
        }
    }

    return false;
}

function build_url_request_target(array $parsedUrl): string
{
    $target = isset($parsedUrl['path']) && $parsedUrl['path'] !== '' ? $parsedUrl['path'] : '/';
    if (array_key_exists('query', $parsedUrl)) {
        $target .= '?' . $parsedUrl['query'];
    }

    return $target;
}

function analyze_scam_input(string $text, string $lang = 'en'): array
{
    $language = $lang === 'np' ? 'np' : 'en';
    $messages = [
        'en' => [
            'credential' => 'Credential, OTP/MPIN, or KYC request',
            'urgency' => 'Urgency, threat, or reward pressure',
            'call' => 'Sensitive request over a call/chat or a remote-access request',
            'http' => 'Link explicitly uses HTTP, which does not encrypt the connection',
            'certificate' => 'HTTPS TLS certificate could not be verified; do not trust this connection',
            'other_scheme' => 'Link uses an unusual address scheme',
            'ip' => 'Link uses a raw IP address instead of a recognizable domain',
            'idn' => 'Internationalized or punycode hostname may hide look-alike characters',
            'platform_lookalike' => 'Social platform name appears in a hostname outside its known official domains; possible impersonation',
            'url_userinfo' => 'Text or credentials before @ can disguise the actual hostname',
            'tunnel_host' => 'URL uses a temporary tunnel hostname whose operator is not verified',
            'advice' => 'Never enter passwords or OTPs from a message link. Open the organization’s official app or type its known address yourself. HTTPS and familiar endings do not prove a site is genuine.',
        ],
        'np' => [
            'credential' => 'खाता विवरण, OTP/MPIN वा KYC अनुरोध',
            'urgency' => 'हतार, धम्की वा पुरस्कारको दबाब',
            'call' => 'कल/च्याटबाट गोप्य विवरणको अनुरोध वा रिमोट पहुँचको अनुरोध',
            'http' => 'लिङ्कमा HTTP छ, जसले जडान इन्क्रिप्ट गर्दैन',
            'certificate' => 'HTTPS TLS प्रमाणपत्र प्रमाणीकरण भएन; यो जडानमा विश्वास नगर्नुहोस्',
            'other_scheme' => 'लिङ्कमा असामान्य ठेगाना योजना छ',
            'ip' => 'लिङ्कले परिचित डोमेनको सट्टा सीधै IP ठेगाना प्रयोग गर्छ',
            'idn' => 'अन्तर्राष्ट्रियकृत वा punycode होस्टनामले उस्तै देखिने अक्षर लुकाउन सक्छ',
            'platform_lookalike' => 'सामाजिक प्लेटफर्मको नाम त्यसको ज्ञात आधिकारिक डोमेनबाहिर देखिन्छ; प्रतिरूपण हुन सक्छ',
            'url_userinfo' => '@ अघि राखिएको पाठ वा प्रमाणपत्रले वास्तविक होस्टनाम लुकाउन सक्छ',
            'tunnel_host' => 'लिङ्कले अस्थायी टनेल होस्टनाम प्रयोग गर्छ; यसको सञ्चालक पुष्टि भएको छैन',
            'advice' => 'सन्देशको लिङ्कबाट पासवर्ड वा OTP नराख्नुहोस्। संस्थाको आधिकारिक एप खोल्नुहोस् वा आफूले चिनेको ठेगाना आफैँ टाइप गर्नुहोस्। HTTPS र परिचित डोमेन अन्त्यले साइट वास्तविक हो भन्ने प्रमाणित गर्दैन।',
        ],
    ][$language];

    $guidanceCopy = [
        'en' => [
            'credential_impact' => 'If you follow a request for a password, PIN, or OTP, an attacker could take over an account or wallet and attempt unauthorized transfers.',
            'kyc_impact' => 'If this is a malicious KYC request, identity documents or personal details could be misused for impersonation or fraud.',
            'urgency_impact' => 'Threats or rewards can pressure you into paying or sharing details before you verify who sent the message.',
            'contact_impact' => 'A caller or chat contact may pressure you to reveal a one-time code, make a payment, or disclose personal information.',
            'remote_impact' => 'If you install remote-access software or share your screen, another person may view or control the device and reach messages or payment apps.',
            'connection_impact' => 'An unencrypted link or unverified TLS connection may expose information you enter or connect you to an impostor.',
            'address_impact' => 'An unusual, IP-based, or lookalike address may disguise the destination and lead to a fake sign-in page or unsafe download.',
            'platform_impact' => 'A social platform name appears in a hostname outside the platform’s known official domains. This may be an impersonation.',
            'url_userinfo_impact' => 'Text before @ is not the website host. The browser connects to the hostname after @, which can be used to disguise a destination.',
            'tunnel_impact' => 'A temporary tunnel hostname does not identify who controls the page, and its content can change. Treat it as unverified.',
            'verification_impact' => 'The online check could not confirm this host. It may be unreachable, restricted, or unsupported; its identity and safety remain unknown.',
            'no_signal_impact' => 'No specific threat was identified by these checks. New scams or messages without these patterns may still be harmful.',
            'pause_action' => 'Pause. Do not click further, reply, pay, install software, or share passwords, OTPs, or MPINs because of this message.',
            'verify_action' => 'Verify separately: open the organization’s official app or type a website address you already know. Do not use contact details supplied in the message.',
            'credential_action' => 'If you already shared a password, PIN, or OTP, contact the bank or wallet provider immediately through its official channel; secure the account, change credentials from a trusted device, and revoke other sessions.',
            'kyc_action' => 'Do not upload identity documents through a message link. If you already sent them, contact the relevant bank or service through its official channel, save the message, and report suspected misuse.',
            'remote_action' => 'If you installed a remote-access app or shared your screen, disconnect that device from the internet. Use another trusted device to contact your provider and secure accounts before removing the app.',
            'connection_action' => 'Close the link. Do not enter login or payment details over HTTP or an HTTPS connection whose certificate could not be verified.',
            'address_action' => 'Do not download files or install apps from this message. Check the address carefully in the official app or a trusted bookmark.',
            'platform_action' => 'Do not sign in through this link. Open the social platform’s official app or type its known address yourself; verify the exact hostname.',
            'url_userinfo_action' => 'Do not open or sign in through this URL. Read the actual hostname after @ and verify it through the service’s official app or a trusted bookmark.',
            'tunnel_action' => 'Do not enter passwords, payment details, or codes on a temporary tunnel link. Verify the destination through the organization’s official channel.',
            'unknown_action' => 'Because the online check could not verify the site, do not enter information or pay until you confirm it independently. A failed check alone does not prove fraud.',
            'loss_action' => 'If money has already moved, contact your bank or wallet provider immediately to request a block or recall. Save the message, sender details, time, URL, and transaction ID, then report the incident to the Nepal Police Cyber Bureau.',
            'general_action' => 'Never share a one-time code, password, or MPIN with a caller or message sender.',
        ],
        'np' => [
            'credential_impact' => 'पासवर्ड, PIN वा OTP मागेको अनुरोध मान्दा आक्रमणकारीले खाता वा वालेट कब्जा गरी अनधिकृत कारोबार गर्न सक्छ।',
            'kyc_impact' => 'KYC अनुरोध खराब नियतले गरिएको भए, पहिचान कागजात वा व्यक्तिगत विवरण प्रतिरूपण वा ठगीका लागि दुरुपयोग हुन सक्छ।',
            'urgency_impact' => 'धम्की वा पुरस्कारको दबाबले सन्देश कसले पठायो भनेर जाँच्नुअघि पैसा पठाउन वा विवरण दिन लगाउन सक्छ।',
            'contact_impact' => 'फोन वा च्याट गर्ने व्यक्तिले एकपटक प्रयोग हुने कोड, भुक्तानी वा व्यक्तिगत विवरण माग्न दबाब दिन सक्छ।',
            'remote_impact' => 'रिमोट पहुँच एप स्थापना वा स्क्रिन सेयर गर्दा अर्को व्यक्तिले उपकरण हेर्न वा नियन्त्रण गर्न र सन्देश वा भुक्तानी एपमा पुग्न सक्छ।',
            'connection_impact' => 'इन्क्रिप्ट नगरिएको लिङ्क वा प्रमाणीकरण नभएको TLS जडानले तपाईंले लेखेको विवरण खुलाउन वा नक्कली साइटमा पुर्‍याउन सक्छ।',
            'address_impact' => 'असामान्य, IP-आधारित वा उस्तै देखिने ठेगानाले गन्तव्य लुकाई नक्कली लगइन पृष्ठ वा असुरक्षित डाउनलोडमा पुर्‍याउन सक्छ।',
            'platform_impact' => 'सामाजिक प्लेटफर्मको नाम त्यसका ज्ञात आधिकारिक डोमेनबाहिरको होस्टनाममा देखिन्छ। यो प्रतिरूपण हुन सक्छ।',
            'url_userinfo_impact' => '@ अघिको पाठ वेबसाइटको होस्ट होइन। ब्राउजरले @ पछाडिको होस्टनाममा जडान गर्छ, जसले वास्तविक गन्तव्य लुकाउन सक्छ।',
            'tunnel_impact' => 'अस्थायी टनेल होस्टनामले पृष्ठ कसले नियन्त्रण गर्छ भन्ने बताउँदैन र यसको सामग्री बदलिन सक्छ। यसलाई अप्रमाणित मान्नुहोस्।',
            'verification_impact' => 'अनलाइन जाँचले यो होस्ट पुष्टि गर्न सकेन। यो पहुँचबाहिर, अवरुद्ध वा असमर्थित हुन सक्छ; यसको पहिचान र सुरक्षा अज्ञात छन्।',
            'no_signal_impact' => 'यी जाँचले खास खतरा सङ्केत भेटेनन्। नयाँ ठगी वा यी ढाँचा नदेखाउने सन्देश पनि हानिकारक हुन सक्छन्।',
            'pause_action' => 'रोक्नुहोस्। यो सन्देशका कारण थप क्लिक, जवाफ, भुक्तानी, सफ्टवेयर स्थापना वा पासवर्ड, OTP, MPIN नदिनुहोस्।',
            'verify_action' => 'अलग माध्यमबाट पुष्टि गर्नुहोस्: संस्थाको आधिकारिक एप खोल्नुहोस् वा आफूले पहिल्यै चिनेको वेबसाइट ठेगाना टाइप गर्नुहोस्। सन्देशमा दिइएको सम्पर्क विवरण प्रयोग नगर्नुहोस्।',
            'credential_action' => 'पासवर्ड, PIN वा OTP दिइसक्नुभएको भए बैंक वा वालेट प्रदायकलाई आधिकारिक माध्यमबाट तुरुन्त सम्पर्क गर्नुहोस्; खाता सुरक्षित गर्नुहोस्, विश्वासिलो उपकरणबाट विवरण बदल्नुहोस् र अन्य सेसन बन्द गर्नुहोस्।',
            'kyc_action' => 'सन्देशको लिङ्कबाट पहिचान कागजात नअपलोड गर्नुहोस्। पहिले नै पठाउनुभएको भए सम्बन्धित बैंक वा सेवालाई आधिकारिक माध्यमबाट सम्पर्क गर्नुहोस्, सन्देश सुरक्षित राख्नुहोस् र दुरुपयोगको आशङ्का रिपोर्ट गर्नुहोस्।',
            'remote_action' => 'रिमोट पहुँच एप स्थापना वा स्क्रिन सेयर गरिसक्नुभएको भए उपकरणलाई इन्टरनेटबाट विच्छेद गर्नुहोस्। अर्को विश्वासिलो उपकरणबाट प्रदायकलाई सम्पर्क गरी खाता सुरक्षित गरेपछि मात्र एप हटाउनुहोस्।',
            'connection_action' => 'लिङ्क बन्द गर्नुहोस्। HTTP वा प्रमाणपत्र प्रमाणीकरण नभएको HTTPS जडानमा लगइन वा भुक्तानी विवरण नलेख्नुहोस्।',
            'address_action' => 'यो सन्देशबाट फाइल डाउनलोड वा एप स्थापना नगर्नुहोस्। आधिकारिक एप वा विश्वासिलो बुकमार्कमा ठेगाना जाँच्नुहोस्।',
            'platform_action' => 'यो लिङ्कबाट लगइन नगर्नुहोस्। सामाजिक प्लेटफर्मको आधिकारिक एप खोल्नुहोस् वा चिनेको ठेगाना आफैँ टाइप गर्नुहोस्; होस्टनाम जाँच्नुहोस्।',
            'url_userinfo_action' => 'यो URL नखोल्नुहोस् वा यसबाट लगइन नगर्नुहोस्। @ पछाडिको वास्तविक होस्टनाम पढी आधिकारिक एप वा विश्वासिलो बुकमार्कबाट पुष्टि गर्नुहोस्।',
            'tunnel_action' => 'अस्थायी टनेल लिङ्कमा पासवर्ड, भुक्तानी विवरण वा कोड नराख्नुहोस्। संस्थाको आधिकारिक माध्यमबाट गन्तव्य पुष्टि गर्नुहोस्।',
            'unknown_action' => 'अनलाइन जाँचले साइट पुष्टि गर्न सकेन, त्यसैले स्वतन्त्र रूपमा पुष्टि नगरेसम्म विवरण नदिनुहोस् वा भुक्तानी नगर्नुहोस्। जाँच असफल हुनु मात्र ठगीको प्रमाण होइन।',
            'loss_action' => 'पैसा गइसकेको भए रकम रोक्न वा फिर्ता माग्न बैंक वा वालेट प्रदायकलाई तुरुन्त सम्पर्क गर्नुहोस्। सन्देश, पठाउने व्यक्तिको विवरण, समय, URL र कारोबार ID सुरक्षित राखी नेपाल प्रहरी साइबर ब्युरोलाई रिपोर्ट गर्नुहोस्।',
            'general_action' => 'फोन वा सन्देश पठाउने व्यक्तिलाई एकपटक प्रयोग हुने कोड, पासवर्ड वा MPIN नदिनुहोस्।',
        ],
    ][$language];

    $flags = [];
    $hasHttpLink = false;
    $hasOtherScheme = false;
    $hasIpAddress = false;
    $hasInternationalizedDomain = false;
    $hasUnverifiedCertificate = false;
    $hasUnverifiedOnlineStatus = false;
    $hasPlatformLookalike = false;
    $hasUrlUserInfo = false;
    $hasTemporaryTunnelHost = false;
    $remoteAccessGuard = false;
    $lowerText = function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);

    $credentialRequestGuard = preg_match('/\b(?:otp|mpin|pin|cvv|password|passcode|verification code|one.time password)\b|ओटिपी|पासवर्ड|पिन/u', $lowerText) === 1;
    $kycGuard = preg_match('/\bkyc\b/u', $lowerText) === 1;
    $otpGuard = $credentialRequestGuard || $kycGuard;
    if ($otpGuard) {
        $flags[] = $messages['credential'];
    }

    $urgencyGuard = preg_match('/\b(?:urgent|immediately|blocked|freeze|suspended|verify now|account will close|winner|prize|reward)\b|तुरुन्त|बन्द|पुरस्कार/u', $lowerText) === 1;
    if ($urgencyGuard) {
        $flags[] = $messages['urgency'];
    }

    $callChannelMentioned = preg_match('/\b(?:call|phone|whatsapp|viber|messenger)\b|फोन|कल गर्नुहोस्/u', $lowerText) === 1;
    $sensitiveContactContext = preg_match('/\b(?:otp|mpin|pin|cvv|password|passcode|verification code|one.time password|verify|transfer|payment|install|urgent|immediately|blocked|freeze|suspended|prize|reward)\b|ओटिपी|पासवर्ड|पिन|भुक्तानी|तुरुन्त|पुरस्कार/u', $lowerText) === 1;
    $remoteToolMentioned = preg_match('/\b(?:remote access|anydesk|teamviewer|rustdesk|quick.?assist|screen share)\b|रिमोट पहुँच|स्क्रिन सेयर/u', $lowerText) === 1;
    $remoteActionRequested = preg_match('/\b(?:install|download|open|join|share|allow|grant|connect|access|control|use)\b|स्थापना|डाउनलोड|सेयर|अनुमति/u', $lowerText) === 1;
    $remoteAccessGuard = $remoteToolMentioned && $remoteActionRequested;
    $callGuard = ($callChannelMentioned && $sensitiveContactContext) || $remoteAccessGuard;
    if ($callGuard) {
        $flags[] = $messages['call'];
    }

    preg_match_all('~(?:[a-z][a-z0-9+.-]*://|www\.)[^\s<>"\']+|(?<![\p{L}\p{N}_@])(?:\d{1,3}(?:\.\d{1,3}){3}|(?:[\p{L}\p{N}](?:[\p{L}\p{N}-]{0,61}[\p{L}\p{N}])?\.)+[\p{L}]{2,63})(?:/[^\s<>"\']*)?~iu', $text, $matches);
    $domains = [];
    $seenLinks = [];
    $onlineChecksByUrl = [];
    $checkedUrlCount = 0;
    foreach ($matches[0] as $candidate) {
        $candidate = rtrim($candidate, ".,;:!?)\]}");
        $hasExplicitScheme = preg_match('~^[a-z][a-z0-9+.-]*://~i', $candidate) === 1;
        $url = $hasExplicitScheme ? $candidate : 'https://' . $candidate;
        $parsedUrl = parse_url($url);
        $host = is_array($parsedUrl) ? ($parsedUrl['host'] ?? null) : null;
        if (!is_string($host)) {
            continue;
        }
        $host = trim($host, '[]');
        $host = function_exists('mb_strtolower') ? mb_strtolower($host, 'UTF-8') : strtolower($host);
        $scheme = $hasExplicitScheme ? strtolower((string) ($parsedUrl['scheme'] ?? '')) : 'unspecified';
        $requestScheme = in_array($scheme, ['http', 'https'], true)
            ? $scheme
            : ($scheme === 'unspecified' ? 'https' : $scheme);
        $requestTarget = build_url_request_target($parsedUrl);
        $requestPort = isset($parsedUrl['port'])
            ? (int) $parsedUrl['port']
            : ($requestScheme === 'http' ? 80 : 443);
        $hasUserInfo = array_key_exists('user', $parsedUrl) || array_key_exists('pass', $parsedUrl);
        $linkKey = $scheme . '://' . $host . ':' . $requestPort . $requestTarget . ($hasUserInfo ? '|userinfo' : '');
        if (isset($seenLinks[$linkKey])) {
            continue;
        }
        $seenLinks[$linkKey] = true;
        $tunnelHost = is_temporary_tunnel_host($host);
        if ($hasUserInfo) {
            $hasUrlUserInfo = true;
            $flags[] = $messages['url_userinfo'] . ' (' . $host . ')';
        }
        if ($tunnelHost) {
            $hasTemporaryTunnelHost = true;
            $flags[] = $messages['tunnel_host'] . ' (' . $host . ')';
        }
        $isSecure = $scheme === 'https';
        $looksLikeIp = filter_var($host, FILTER_VALIDATE_IP) !== false;
        $hasPunycode = strpos($host, 'xn--') !== false;
        $hasUnicode = preg_match('/[^\x00-\x7F]/', $host) === 1;
        $isInternationalized = $hasPunycode || $hasUnicode;
        $platformMatch = classify_social_platform_host($host);
        if ($platformMatch['is_lookalike']) {
            $hasPlatformLookalike = true;
            $flags[] = $messages['platform_lookalike'] . ' (' . $platformMatch['name'] . ': ' . $host . ')';
        }
        $domainParts = get_domain_suffix_details($host, $language);
        $checkKey = $requestScheme . '://' . $host . ':' . $requestPort . $requestTarget;
        if (!array_key_exists($checkKey, $onlineChecksByUrl)) {
            $requestError = get_url_request_error($requestTarget, $requestScheme, $requestPort);
            if ($requestError !== null) {
                $onlineChecksByUrl[$checkKey] = ['status' => $requestError, 'http_status' => null];
            } elseif ($checkedUrlCount < 4) {
                $onlineChecksByUrl[$checkKey] = check_domain_online_status($host, $requestTarget, $requestScheme, $requestPort);
                $checkedUrlCount++;
            } else {
                $onlineChecksByUrl[$checkKey] = ['status' => 'check_limit', 'http_status' => null];
            }
        }
        if ($onlineChecksByUrl[$checkKey]['status'] === 'tls_unverified') {
            $hasUnverifiedCertificate = true;
            $flags[] = $messages['certificate'] . ' (' . $host . ')';
        }
        if ($onlineChecksByUrl[$checkKey]['status'] !== 'reachable') {
            $hasUnverifiedOnlineStatus = true;
        }
        $domains[] = [
            'host' => $host,
            'secure' => $isSecure,
            'ip_address' => $looksLikeIp,
            'punycode' => $hasPunycode,
            'internationalized' => $isInternationalized,
            'online_check' => $onlineChecksByUrl[$checkKey],
            'scheme' => $scheme,
            'domain_label' => $domainParts['domain_label'],
            'suffix' => $domainParts['suffix'],
            'tld' => $domainParts['tld'],
            'tld_type' => $domainParts['tld_type'],
            'tld_country' => $domainParts['tld_country'],
            'platform_name' => $platformMatch['name'],
            'official_platform_domain' => $platformMatch['is_official'],
            'platform_lookalike' => $platformMatch['is_lookalike'],
            'url_userinfo' => $hasUserInfo,
            'temporary_tunnel_host' => $tunnelHost,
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
        ['label' => $messages['http'], 'points' => 30, 'detected' => $hasHttpLink],
        ['label' => $messages['certificate'], 'points' => 25, 'detected' => $hasUnverifiedCertificate],
        ['label' => $messages['other_scheme'], 'points' => 20, 'detected' => $hasOtherScheme],
        ['label' => $messages['ip'], 'points' => 25, 'detected' => $hasIpAddress],
        ['label' => $messages['idn'], 'points' => 25, 'detected' => $hasInternationalizedDomain],
        ['label' => $messages['platform_lookalike'], 'points' => 30, 'detected' => $hasPlatformLookalike],
        ['label' => $messages['url_userinfo'], 'points' => 35, 'detected' => $hasUrlUserInfo],
        ['label' => $messages['tunnel_host'], 'points' => 25, 'detected' => $hasTemporaryTunnelHost],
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

    $potentialImpacts = [];
    if ($credentialRequestGuard) {
        $potentialImpacts[] = $guidanceCopy['credential_impact'];
    }
    if ($kycGuard) {
        $potentialImpacts[] = $guidanceCopy['kyc_impact'];
    }
    if ($urgencyGuard) {
        $potentialImpacts[] = $guidanceCopy['urgency_impact'];
    }
    if ($callGuard) {
        $potentialImpacts[] = $guidanceCopy['contact_impact'];
    }
    if ($remoteAccessGuard) {
        $potentialImpacts[] = $guidanceCopy['remote_impact'];
    }
    if ($hasHttpLink || $hasUnverifiedCertificate) {
        $potentialImpacts[] = $guidanceCopy['connection_impact'];
    }
    if ($hasIpAddress || $hasInternationalizedDomain || $hasOtherScheme) {
        $potentialImpacts[] = $guidanceCopy['address_impact'];
    }
    if ($hasPlatformLookalike) {
        $potentialImpacts[] = $guidanceCopy['platform_impact'];
    }
    if ($hasUrlUserInfo) {
        $potentialImpacts[] = $guidanceCopy['url_userinfo_impact'];
    }
    if ($hasTemporaryTunnelHost) {
        $potentialImpacts[] = $guidanceCopy['tunnel_impact'];
    }
    if ($hasUnverifiedOnlineStatus) {
        $potentialImpacts[] = $guidanceCopy['verification_impact'];
    }
    if ($potentialImpacts === []) {
        $potentialImpacts[] = $guidanceCopy['no_signal_impact'];
    }

    $safetyActions = [];
    if ($flags !== [] || $hasUnverifiedOnlineStatus) {
        $safetyActions[] = $guidanceCopy['pause_action'];
    }
    $safetyActions[] = $guidanceCopy['verify_action'];
    if ($credentialRequestGuard) {
        $safetyActions[] = $guidanceCopy['credential_action'];
    }
    if ($kycGuard) {
        $safetyActions[] = $guidanceCopy['kyc_action'];
    }
    if ($remoteAccessGuard) {
        $safetyActions[] = $guidanceCopy['remote_action'];
    }
    if ($hasHttpLink || $hasUnverifiedCertificate) {
        $safetyActions[] = $guidanceCopy['connection_action'];
    }
    if ($hasIpAddress || $hasInternationalizedDomain || $hasOtherScheme) {
        $safetyActions[] = $guidanceCopy['address_action'];
    }
    if ($hasPlatformLookalike) {
        $safetyActions[] = $guidanceCopy['platform_action'];
    }
    if ($hasUrlUserInfo) {
        $safetyActions[] = $guidanceCopy['url_userinfo_action'];
    }
    if ($hasTemporaryTunnelHost) {
        $safetyActions[] = $guidanceCopy['tunnel_action'];
    }
    if ($hasUnverifiedOnlineStatus) {
        $safetyActions[] = $guidanceCopy['unknown_action'];
    }
    if ($flags === [] && !$hasUnverifiedOnlineStatus) {
        $safetyActions[] = $guidanceCopy['general_action'];
    }
    $safetyActions[] = $guidanceCopy['loss_action'];

    return [
        'score' => $score,
        'level' => $level,
        'flags' => array_values(array_unique($flags)),
        'domains' => $domains,
        'risk_factors' => $riskFactors,
        'otp_guard' => $otpGuard,
        'call_guard' => $callGuard,
        'advice' => $messages['advice'],
        'guidance' => [
            'potential_impacts' => array_values(array_unique($potentialImpacts)),
            'safety_actions' => array_values(array_unique($safetyActions)),
        ],
    ];
}
