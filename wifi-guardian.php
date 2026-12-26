<?php
$pageTitle = 'WiFi Guardian — Digital Prahari';
require __DIR__ . '/includes/header.php';

$wifiWarnings = [
    [
        'id' => 'unverified-network',
        'severity' => 'mid',
        'label' => dp_t('The network name or provider has not been verified with the venue', 'नेटवर्कको नाम वा प्रदायकलाई स्थानका कर्मचारीसँग पुष्टि गरिएको छैन'),
        'detail' => dp_t('A nearby hotspot can use a name similar to the hotel, cafe, airport, or bus service.', 'नजिकैको हटस्पटले होटल, क्याफे, विमानस्थल वा बस सेवासँग मिल्दोजुल्दो नाम राख्न सक्छ।'),
        'advice' => dp_t('Ask staff for the exact Wi-Fi name and avoid auto-joining unknown networks.', 'कर्मचारीसँग सही Wi-Fi नाम सोध्नुहोस् र नचिनेको नेटवर्कमा स्वतः नजोडिनुहोस्।'),
    ],
    [
        'id' => 'portal-credentials',
        'severity' => 'high',
        'label' => dp_t('The sign-in page asks for a wallet/bank password, MPIN, OTP, or card PIN', 'लगइन पृष्ठले वालेट/बैंक पासवर्ड, MPIN, OTP वा कार्ड PIN माग्छ'),
        'detail' => dp_t('A Wi-Fi portal should not need your financial account credentials or OTP.', 'Wi-Fi पोर्टललाई तपाईंको वित्तीय खाताको पासवर्ड वा OTP चाहिनु हुँदैन।'),
        'advice' => dp_t('Do not enter it. Close the page; use the official banking or wallet app only on a trusted connection.', 'त्यो जानकारी नहाल्नुहोस्। पृष्ठ बन्द गर्नुहोस् र आधिकारिक बैंक वा वालेट एप विश्वसनीय नेटवर्कमा मात्र चलाउनुहोस्।'),
    ],
    [
        'id' => 'unexpected-install',
        'severity' => 'high',
        'label' => dp_t('The portal asks you to install an app, certificate, VPN profile, or remote-access tool', 'पोर्टलले एप, प्रमाणपत्र, VPN प्रोफाइल वा रिमोट पहुँच उपकरण स्थापना गर्न भन्छ'),
        'detail' => dp_t('Unexpected installs can give an app or profile access to your device or network traffic.', 'अनपेक्षित स्थापना गर्दा एप वा प्रोफाइलले तपाईंको उपकरण वा नेटवर्क ट्राफिकमा पहुँच पाउन सक्छ।'),
        'advice' => dp_t('Do not install it just to get Wi-Fi. Disconnect and confirm the request with the venue through a trusted channel.', 'Wi-Fi चलाउनकै लागि त्यो स्थापना नगर्नुहोस्। विच्छेद गर्नुहोस् र विश्वसनीय माध्यमबाट स्थानका कर्मचारीसँग पुष्टि गर्नुहोस्।'),
    ],
    [
        'id' => 'remote-service',
        'severity' => 'mid',
        'label' => dp_t('File sharing, remote desktop, or an SSH service is enabled when you do not need it', 'आवश्यक नभए पनि फाइल साझेदारी, रिमोट डेस्कटप वा SSH सेवा चालु छ'),
        'detail' => dp_t('A running service can increase exposure on an untrusted network, especially if it is reachable and poorly protected.', 'अविश्वसनीय नेटवर्कमा चालु सेवा पहुँचयोग्य र कमजोर सुरक्षामा भए जोखिम बढ्न सक्छ।'),
        'advice' => dp_t('Turn off unused sharing and remote-access services. Keep the device firewall on; restrict necessary SSH access with a firewall or VPN and strong key-based authentication.', 'नचाहिने साझेदारी र रिमोट पहुँच सेवा बन्द गर्नुहोस्। उपकरणको फायरवाल चालु राख्नुहोस्; आवश्यक SSH पहुँचलाई फायरवाल वा VPN र बलियो कि-आधारित प्रमाणीकरणले सीमित गर्नुहोस्।'),
    ],
    [
        'id' => 'insecure-protocol',
        'severity' => 'high',
        'label' => dp_t('You are asked to use plain FTP or Telnet on this network', 'यो नेटवर्कमा साधारण FTP वा Telnet प्रयोग गर्न भनिएको छ'),
        'detail' => dp_t('FTP and Telnet do not encrypt the session by default, so credentials or data may be exposed.', 'FTP र Telnet ले सामान्यतया सत्र इन्क्रिप्ट गर्दैनन्, त्यसैले पासवर्ड वा डाटा देखिन सक्छ।'),
        'advice' => dp_t('Do not send passwords or files over plain FTP/Telnet. Use SFTP or SSH instead, and only connect to systems you are authorized to manage.', 'साधारण FTP/Telnet बाट पासवर्ड वा फाइल नपठाउनुहोस्। यसको सट्टा SFTP वा SSH प्रयोग गर्नुहोस् र अनुमति भएको प्रणालीमा मात्र जडान गर्नुहोस्।'),
    ],
    [
        'id' => 'lookalike-portal',
        'severity' => 'high',
        'label' => dp_t('The sign-in page has an unexpected URL, lookalike name, or suspicious redirect', 'लगइन पृष्ठको URL अनपेक्षित, नक्कली नामजस्तो वा शङ्कास्पद रिडाइरेक्ट भएको छ'),
        'detail' => dp_t('A familiar logo does not prove a page belongs to the venue or a payment provider.', 'चिनिएको लोगोले मात्र पृष्ठ स्थान वा भुक्तानी प्रदायककै हो भनेर प्रमाणित गर्दैन।'),
        'advice' => dp_t('Do not sign in or pay through that page. Close it and confirm the official portal address with the venue.', 'त्यो पृष्ठबाट लगइन वा भुक्तानी नगर्नुहोस्। बन्द गरेर आधिकारिक पोर्टल ठेगाना स्थानका कर्मचारीसँग पुष्टि गर्नुहोस्।'),
    ],
];

$wifiResultCopy = [
    'noneLabel' => dp_t('NO HIGH-RISK SIGNS SELECTED', 'उच्च जोखिमका सङ्केत छानिएनन्'),
    'midLabel' => dp_t('USE CAUTION', 'सावधानी अपनाउनुहोस्'),
    'highLabel' => dp_t('HIGH RISK', 'उच्च जोखिम'),
    'noneMessage' => dp_t('No selected detail showed a high-risk sign. This browser cannot verify that the network is safe.', 'छानिएका विवरणमा उच्च जोखिमको सङ्केत देखिएन। यो ब्राउजरले नेटवर्क सुरक्षित छ भनेर पुष्टि गर्न सक्दैन।'),
    'midMessage' => dp_t('The connection details or warning signs call for caution. Follow the steps below before continuing.', 'जडानका विवरण वा चेतावनी सङ्केतले सावधानी अपनाउनुपर्ने देखाउँछन्। अघि बढ्नुअघि तलका कदम चाल्नुहोस्।'),
    'highMessage' => dp_t('An open hotspot or serious warning sign was selected. Disconnect and use mobile data or a trusted network before sensitive activity.', 'खुला हटस्पट वा गम्भीर चेतावनी सङ्केत चयन भयो। संवेदनशील कामअघि विच्छेद गरी मोबाइल डाटा वा विश्वसनीय नेटवर्क प्रयोग गर्नुहोस्।'),
    'baseline' => dp_t('Keep your device updated and firewall on. Avoid sensitive account activity on public Wi-Fi; use mobile data or a trusted hotspot when possible.', 'उपकरण अद्यावधिक र फायरवाल चालु राख्नुहोस्। सार्वजनिक Wi-Fi मा संवेदनशील खाता गतिविधि नगर्नुहोस्; सम्भव भए मोबाइल डाटा वा विश्वसनीय हटस्पट प्रयोग गर्नुहोस्।'),
    'wifiNameEntered' => dp_t('Wi-Fi name entered (not verified): ', 'दर्ज गरिएको Wi-Fi नाम (पुष्टि गरिएको छैन): '),
    'wifiNameMissing' => dp_t('Check the exact Wi-Fi name in your device settings and confirm it with venue staff.', 'आफ्नो उपकरणको सेटिङमा सही Wi-Fi नाम हेर्नुहोस् र स्थानका कर्मचारीसँग पुष्टि गर्नुहोस्।'),
    'openWifiAdvice' => dp_t('Open Wi-Fi has no wireless link encryption. Avoid banking and other sensitive activity; prefer mobile data or a trusted hotspot. HTTPS helps protect website traffic but does not make the hotspot trustworthy.', 'खुला Wi-Fi मा वायरलेस जडान इन्क्रिप्ट हुँदैन। बैंकिङ र संवेदनशील काम नगर्नुहोस्; मोबाइल डाटा वा विश्वसनीय हटस्पट रोज्नुहोस्। HTTPS ले वेबसाइटको ट्राफिक जोगाउन मद्दत गर्छ तर हटस्पट विश्वसनीय छ भन्ने बनाउँदैन।'),
    'enhancedOpenAdvice' => dp_t('Enhanced Open (OWE) encrypts the wireless link without a shared password, but the hotspot is still public and its operator is not verified.', 'Enhanced Open (OWE) ले साझा पासवर्ड बिना वायरलेस जडान इन्क्रिप्ट गर्छ, तर हटस्पट अझै सार्वजनिक हुन्छ र यसको सञ्चालक पुष्टि गरिएको हुँदैन।'),
    'sharedNetworkAdvice' => dp_t('A shared guest password or portal does not make a public network private. Treat other connected users as untrusted and avoid sensitive account activity.', 'साझा अतिथि पासवर्ड वा पोर्टलले सार्वजनिक नेटवर्कलाई निजी बनाउँदैन। अन्य जडित प्रयोगकर्तालाई अविश्वसनीय मान्नुहोस् र संवेदनशील खाता गतिविधि नगर्नुहोस्।'),
    'privateNetworkAdvice' => dp_t('You marked this as a private network you trust. This browser cannot verify who operates it or whether it is configured securely.', 'तपाईंले यसलाई विश्वसनीय निजी नेटवर्क छान्नुभयो। यो ब्राउजरले कसले चलाउँछ वा सुरक्षित रूपमा कन्फिगर गरिएको छ कि छैन पुष्टि गर्न सक्दैन।'),
    'unknownSecurityAdvice' => dp_t('Check the network security shown in your device settings. If it says Open/None, treat it as an open hotspot; if unsure, use mobile data for sensitive activity.', 'आफ्नो उपकरणको सेटिङमा देखिएको नेटवर्क सुरक्षा जाँच्नुहोस्। Open/None देखिए खुला हटस्पट मान्नुहोस्; थाहा नभए संवेदनशील कामका लागि मोबाइल डाटा प्रयोग गर्नुहोस्।'),
    'ethernetAdvice' => dp_t('You selected wired Ethernet. A cable does not prove the network is private or safe; confirm whether it is a trusted private network or shared guest access.', 'तपाईंले तारयुक्त Ethernet छान्नुभयो। तार जडान हुँदैमा नेटवर्क निजी वा सुरक्षित प्रमाणित हुँदैन; निजी विश्वसनीय नेटवर्क हो वा साझा अतिथि पहुँच हो पुष्टि गर्नुहोस्।'),
    'mobileAdvice' => dp_t('You selected mobile data. This page cannot verify the active connection; continue to watch for phishing and use HTTPS.', 'तपाईंले मोबाइल डाटा छान्नुभयो। यो पृष्ठले सक्रिय जडान पुष्टि गर्न सक्दैन; फिसिङबाट सावधान रहनुहोस् र HTTPS प्रयोग गर्नुहोस्।'),
    'unknownConnectionAdvice' => dp_t('Select the active connection type in your device settings. Until you know whether it is public/shared, avoid sensitive activity.', 'आफ्नो उपकरणको सेटिङमा सक्रिय जडानको प्रकार छान्नुहोस्। सार्वजनिक/साझा हो कि होइन थाहा नहुँदासम्म संवेदनशील काम नगर्नुहोस्।'),
    'detectLoading' => dp_t('Checking this Windows computer locally…', 'यो Windows कम्प्युटर स्थानीय रूपमा जाँच्दैछ…'),
    'detectLocalOnly' => dp_t('Automatic detection is available only when this page is opened on the Windows/XAMPP computer using localhost. Use the manual check below on phones or remote sites.', 'यो पृष्ठ Windows/XAMPP कम्प्युटरमै localhost बाट खोल्दा मात्र स्वतः जाँच उपलब्ध हुन्छ। फोन वा टाढाको वेबसाइटमा तलको म्यानुअल जाँच प्रयोग गर्नुहोस्।'),
    'detectNoWifi' => dp_t('No connected Wi-Fi interface was identified. Check that Wi-Fi is on and Windows WLAN AutoConfig is running.', 'जडित Wi-Fi एडाप्टर भेटिएन। Wi-Fi चालु छ र Windows WLAN AutoConfig चलिरहेको छ कि जाँच्नुहोस्।'),
    'detectWifiOpen' => dp_t('Windows reports open Wi-Fi without link encryption. Avoid sensitive activity and disconnect if the network is not expected.', 'Windows ले वायरलेस इन्क्रिप्सन नभएको खुला Wi-Fi देखाएको छ। संवेदनशील काम नगर्नुहोस् र नचिनेको नेटवर्कबाट विच्छेद गर्नुहोस्।'),
    'detectWifiWeak' => dp_t('Windows reports weak Wi-Fi security (WEP/TKIP/legacy WPA). Disconnect and use a WPA2/WPA3 network you trust.', 'Windows ले कमजोर Wi-Fi सुरक्षा (WEP/TKIP/पुरानो WPA) देखाएको छ। विच्छेद गरी विश्वासिलो WPA2/WPA3 नेटवर्क प्रयोग गर्नुहोस्।'),
    'detectWifiEncrypted' => dp_t('Wi-Fi link encryption is reported. This does not tell whether the hotspot is public, genuine, or safe; treat shared Wi-Fi as untrusted.', 'Wi-Fi जडान इन्क्रिप्ट गरिएको देखिन्छ। यसले हटस्पट सार्वजनिक, वास्तविक वा सुरक्षित छ भन्ने बताउँदैन; साझा Wi-Fi लाई अविश्वसनीय मान्नुहोस्।'),
    'detectWifiUnknown' => dp_t('Windows could not identify the Wi-Fi security details. Check the network properties in Windows Settings.', 'Windows ले Wi-Fi सुरक्षाका विवरण पहिचान गर्न सकेन। Windows Settings मा नेटवर्कका गुण जाँच्नुहोस्।'),
    'detectEthernet' => dp_t('Windows reports an active Ethernet adapter. Wired connectivity does not reveal whether the network is private or trusted.', 'Windows ले सक्रिय Ethernet एडाप्टर देखाएको छ। तारयुक्त जडानले नेटवर्क निजी वा विश्वसनीय छ कि छैन बताउँदैन।'),
    'detectNoActiveNetwork' => dp_t('No active Wi-Fi or Ethernet connection was identified.', 'सक्रिय Wi-Fi वा Ethernet जडान भेटिएन।'),
    'detectHighLabel' => dp_t('HIGH RISK — WI-FI SECURITY', 'उच्च जोखिम — Wi-Fi सुरक्षा'),
    'detectEncryptedLabel' => dp_t('WI-FI ENCRYPTION REPORTED', 'Wi-Fi इन्क्रिप्सन देखियो'),
    'detectCheckLabel' => dp_t('CHECK NETWORK DETAILS', 'नेटवर्कका विवरण जाँच्नुहोस्'),
    'detectConnectionLabel' => dp_t('NETWORK CONNECTION IDENTIFIED', 'नेटवर्क जडान पहिचान भयो'),
    'detectAdapter' => dp_t('Adapter', 'एडाप्टर'),
    'detectWifi' => dp_t('Wi-Fi', 'Wi-Fi'),
    'detectEthernetLabel' => dp_t('Ethernet', 'Ethernet'),
    'detectOther' => dp_t('Other', 'अन्य'),
    'detectOtherNetwork' => dp_t('Windows reports an active adapter, but its connection type and network trust could not be verified.', 'Windows ले सक्रिय एडाप्टर देखाएको छ, तर यसको जडान प्रकार र नेटवर्कको विश्वसनीयता पुष्टि गर्न सकिएन।'),
    'detectAuthentication' => dp_t('Authentication', 'प्रमाणीकरण'),
    'detectCipher' => dp_t('Cipher', 'साइफर'),
    'detectSpeed' => dp_t('speed', 'गति'),
    'detectFailed' => dp_t('The local network check failed. Please try again or check Windows network settings.', 'स्थानीय नेटवर्क जाँच असफल भयो। फेरि प्रयास गर्नुहोस् वा Windows नेटवर्क सेटिङ जाँच्नुहोस्।'),
];
?>
<section class="dp-page dp-container">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('TRAVEL & PUBLIC WI-FI SAFETY', 'यात्रा र सार्वजनिक Wi-Fi सुरक्षा'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('WiFi Guardian', 'WiFi Guardian'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Review the connection type and security shown in your device settings, then check public hotspot, phishing-portal, and remote-access warning signs.', 'आफ्नो उपकरणको सेटिङमा देखिएको जडानको प्रकार र सुरक्षा हेरेर सार्वजनिक हटस्पट, फिसिङ पोर्टल र रिमोट पहुँचका चेतावनी सङ्केत जाँच्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>

  <div class="dp-alert dp-alert-info">
    <strong><?= htmlspecialchars(dp_t('What this check can and cannot do', 'यो जाँचले के गर्न र के गर्न सक्दैन'), ENT_QUOTES, 'UTF-8') ?></strong>
    <p><?= htmlspecialchars(dp_t('A browser cannot inspect a visitor’s network. On Windows, an optional local check can read the Wi-Fi SSID/security and active physical adapters from the same computer running XAMPP, but only when opened through localhost. It does not inspect a phone visiting the page or a remote website visitor. A network name alone cannot prove a hotspot is genuine. Joining Wi-Fi alone does not let someone remotely control your device: a remote service must also be enabled and reachable.', 'ब्राउजरले आगन्तुकको नेटवर्क निरीक्षण गर्न सक्दैन। Windows मा XAMPP चलिरहेको यही कम्प्युटरबाट localhost प्रयोग गरी खोल्दा मात्र स्थानीय जाँचले Wi-Fi SSID/सुरक्षा र सक्रिय एडाप्टर पढ्न सक्छ। यसले पृष्ठ खोल्ने फोन वा टाढाको वेबसाइटका आगन्तुक जाँच्दैन। नेटवर्कको नामले मात्र हटस्पट वास्तविक हो भन्ने प्रमाणित गर्दैन। Wi-Fi मा जोडिँदैमा अरूले तपाईंको उपकरण नियन्त्रण गर्न सक्दैनन्; रिमोट सेवा चालु र पहुँचयोग्य पनि हुनुपर्छ।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>

  <div class="dp-workspace-grid dp-result-spaced">
    <section class="dp-card dp-panel">
      <div class="dp-panel-title">
        <span class="dp-icon" aria-hidden="true">⌁</span>
        <div>
          <h2><?= htmlspecialchars(dp_t('Check your current connection', 'आफ्नो हालको जडान जाँच्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars(dp_t('Try automatic detection on this local Windows computer, or enter details from your device settings.', 'यो Windows कम्प्युटरमा स्वतः जाँच्नुहोस् वा उपकरणको सेटिङबाट विवरण छान्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
      <div class="dp-wifi-auto-check">
        <h3><?= htmlspecialchars(dp_t('Automatic check — this Windows PC', 'स्वतः जाँच — यो Windows PC'), ENT_QUOTES, 'UTF-8') ?></h3>
        <p><?= htmlspecialchars(dp_t('Reads the SSID, Wi-Fi authentication/cipher, and active physical Wi-Fi/Ethernet adapters locally. Details stay on this computer and are not stored by the app.', 'SSID, Wi-Fi प्रमाणीकरण/साइफर र सक्रिय भौतिक Wi-Fi/Ethernet एडाप्टर स्थानीय रूपमा पढ्छ। विवरण यही कम्प्युटरमै रहन्छ र एपले भण्डारण गर्दैन।'), ENT_QUOTES, 'UTF-8') ?></p>
        <button
          class="dp-btn dp-btn-ghost"
          type="button"
          id="wifiDetect"
          data-csrf-token="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>"
        ><?= htmlspecialchars(dp_t('Detect this computer’s network', 'यो कम्प्युटरको नेटवर्क पत्ता लगाउनुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
        <p id="wifiDetectStatus" class="dp-small dp-muted" aria-live="polite"></p>
        <div id="wifiDetectedResult" class="dp-risk-card" aria-live="polite" hidden>
          <span id="wifiDetectedLevel" class="dp-risk dp-risk-mid"></span>
          <p id="wifiDetectedMessage"></p>
          <ul id="wifiDetectedDetails" class="dp-wifi-result-list"></ul>
        </div>
      </div>
      <div class="dp-wifi-connection-fields">
        <details class="dp-wifi-device-help">
          <summary><?= htmlspecialchars(dp_t('Where to find this on your device', 'आफ्नो उपकरणमा कहाँ हेर्ने'), ENT_QUOTES, 'UTF-8') ?></summary>
          <ul>
            <li><?= htmlspecialchars(dp_t('Windows: Settings → Network & internet → Wi-Fi or Ethernet.', 'Windows: Settings → Network & internet → Wi-Fi वा Ethernet।'), ENT_QUOTES, 'UTF-8') ?></li>
            <li><?= htmlspecialchars(dp_t('Android: Settings → Network & internet → Internet → tap the connected network (menus vary by device).', 'Android: Settings → Network & internet → Internet → जडित नेटवर्क छान्नुहोस् (मेनु उपकरणअनुसार फरक हुन सक्छ)।'), ENT_QUOTES, 'UTF-8') ?></li>
            <li><?= htmlspecialchars(dp_t('iPhone/iPad: Settings → Wi-Fi → tap ⓘ beside the connected network. iOS may not show every security detail.', 'iPhone/iPad: Settings → Wi-Fi → जडित नेटवर्कको छेउको ⓘ छान्नुहोस्। iOS ले सबै सुरक्षा विवरण नदेखाउन सक्छ।'), ENT_QUOTES, 'UTF-8') ?></li>
          </ul>
        </details>
        <div>
          <label for="wifiConnectionType"><?= htmlspecialchars(dp_t('Connection type', 'जडानको प्रकार'), ENT_QUOTES, 'UTF-8') ?></label>
          <select id="wifiConnectionType">
            <option value="unknown"><?= htmlspecialchars(dp_t('Not sure / not connected', 'थाहा छैन / जडित छैन'), ENT_QUOTES, 'UTF-8') ?></option>
            <option value="wifi">Wi-Fi</option>
            <option value="ethernet">Ethernet (wired)</option>
            <option value="mobile"><?= htmlspecialchars(dp_t('Mobile data', 'मोबाइल डाटा'), ENT_QUOTES, 'UTF-8') ?></option>
          </select>
        </div>
        <div id="wifiNameField" hidden>
          <label for="wifiNetworkName"><?= htmlspecialchars(dp_t('Wi-Fi name (SSID), optional', 'Wi-Fi नाम (SSID), वैकल्पिक'), ENT_QUOTES, 'UTF-8') ?></label>
          <input id="wifiNetworkName" type="text" maxlength="100" autocomplete="off" placeholder="<?= htmlspecialchars(dp_t('Copy it from your device Wi-Fi settings', 'उपकरणको Wi-Fi सेटिङबाट सार्नुहोस्'), ENT_QUOTES, 'UTF-8') ?>">
          <small><?= htmlspecialchars(dp_t('The name is not checked against a trusted source.', 'यो नाम विश्वसनीय स्रोतसँग जाँचिँदैन।'), ENT_QUOTES, 'UTF-8') ?></small>
        </div>
        <div id="wifiAccessField" hidden>
          <label for="wifiAccessType"><?= htmlspecialchars(dp_t('Security / who can use this network?', 'सुरक्षा / यो नेटवर्क कसले प्रयोग गर्न सक्छ?'), ENT_QUOTES, 'UTF-8') ?></label>
          <select id="wifiAccessType">
            <option value="unknown"><?= htmlspecialchars(dp_t('Not sure', 'थाहा छैन'), ENT_QUOTES, 'UTF-8') ?></option>
            <option value="open"><?= htmlspecialchars(dp_t('Open / None — no Wi-Fi security shown', 'Open / None — Wi-Fi सुरक्षा देखिँदैन'), ENT_QUOTES, 'UTF-8') ?></option>
            <option value="enhanced"><?= htmlspecialchars(dp_t('Enhanced Open (OWE) — encrypted without a password', 'Enhanced Open (OWE) — पासवर्ड बिना इन्क्रिप्ट गरिएको'), ENT_QUOTES, 'UTF-8') ?></option>
            <option value="shared"><?= htmlspecialchars(dp_t('Public/shared network or guest password', 'सार्वजनिक/साझा नेटवर्क वा अतिथि पासवर्ड'), ENT_QUOTES, 'UTF-8') ?></option>
            <option value="private"><?= htmlspecialchars(dp_t('Private network I trust or control', 'मैले विश्वास वा नियन्त्रण गर्ने निजी नेटवर्क'), ENT_QUOTES, 'UTF-8') ?></option>
          </select>
        </div>
      </div>
      <h3 class="dp-wifi-checklist-heading"><?= htmlspecialchars(dp_t('Select warning signs you noticed', 'तपाईंले देखेका चेतावनी सङ्केत छान्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></h3>
      <p class="dp-small dp-muted"><?= htmlspecialchars(dp_t('Your selections are assessed in this browser only.', 'तपाईंका छनोट यस ब्राउजरमै जाँचिन्छन्।'), ENT_QUOTES, 'UTF-8') ?></p>
      <div class="dp-wifi-checklist">
        <?php foreach ($wifiWarnings as $warning): ?>
          <label class="dp-wifi-option">
            <input type="checkbox" value="<?= htmlspecialchars($warning['id'], ENT_QUOTES, 'UTF-8') ?>">
            <span>
              <strong><?= htmlspecialchars($warning['label'], ENT_QUOTES, 'UTF-8') ?></strong>
              <small><?= htmlspecialchars($warning['detail'], ENT_QUOTES, 'UTF-8') ?></small>
            </span>
          </label>
        <?php endforeach; ?>
      </div>
      <button class="dp-btn dp-btn-primary dp-btn-wide dp-result-spaced" type="button" id="wifiAssess"><?= htmlspecialchars(dp_t('Assess this connection', 'यो जडान जाँच्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
      <div class="dp-risk-card dp-result-spaced" id="wifiResult" aria-live="polite" hidden>
        <span class="dp-risk dp-risk-low" id="wifiResultLevel"></span>
        <p id="wifiResultMessage"></p>
        <ul class="dp-wifi-result-list" id="wifiResultActions"></ul>
      </div>
    </section>

    <section class="dp-card dp-panel">
      <div class="dp-panel-title">
        <span class="dp-icon dp-icon-purple" aria-hidden="true">✓</span>
        <div>
          <h2><?= htmlspecialchars(dp_t('Safer travel Wi-Fi habits', 'यात्रामा सुरक्षित Wi-Fi बानी'), ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars(dp_t('Practical steps for public hotspots in Nepal and elsewhere', 'नेपाल र अन्यत्रका सार्वजनिक हटस्पटका लागि व्यावहारिक कदम'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
      <div class="dp-checklist">
        <strong><?= htmlspecialchars(dp_t('Before joining', 'जडान हुनुअघि'), ENT_QUOTES, 'UTF-8') ?></strong>
        <ul>
          <li><?= htmlspecialchars(dp_t('Confirm the exact network name with venue staff; turn off auto-join for unknown hotspots.', 'स्थानका कर्मचारीसँग सही नेटवर्क नाम पुष्टि गर्नुहोस्; नचिनेका हटस्पटका लागि स्वतः जडान बन्द गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li>
          <li><?= htmlspecialchars(dp_t('Keep your operating system, browser, and security software updated, and leave the firewall enabled.', 'अपरेटिङ सिस्टम, ब्राउजर र सुरक्षा सफ्टवेयर अद्यावधिक राख्नुहोस् र फायरवाल चालु छोड्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li>
        </ul>
      </div>
      <div class="dp-checklist">
        <strong><?= htmlspecialchars(dp_t('Protect accounts and devices', 'खाता र उपकरण सुरक्षित राख्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></strong>
        <ul>
          <li><?= htmlspecialchars(dp_t('Never give a Wi-Fi portal your OTP, MPIN, bank/wallet password, or card PIN. Open financial services using their official app or a trusted address.', 'Wi-Fi पोर्टललाई OTP, MPIN, बैंक/वालेट पासवर्ड वा कार्ड PIN नदिनुहोस्। वित्तीय सेवा आधिकारिक एप वा विश्वसनीय ठेगानाबाट खोल्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li>
          <li><?= htmlspecialchars(dp_t('Turn off file sharing and remote access you do not need. Avoid plain FTP/Telnet; use SFTP/SSH only for systems you are authorized to manage.', 'नचाहिने फाइल साझेदारी र रिमोट पहुँच बन्द गर्नुहोस्। साधारण FTP/Telnet नचलाउनुहोस्; अनुमति भएका प्रणालीमा मात्र SFTP/SSH प्रयोग गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li>
          <li><?= htmlspecialchars(dp_t('Use mobile data or a trusted hotspot for banking or other sensitive activity. Forget public networks when you are done.', 'बैंकिङ वा संवेदनशील कामका लागि मोबाइल डाटा वा विश्वसनीय हटस्पट प्रयोग गर्नुहोस्। काम सकिएपछि सार्वजनिक नेटवर्क हटाउनुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li>
        </ul>
      </div>
      <div class="dp-alert dp-alert-warn">
        <strong><?= htmlspecialchars(dp_t('Already entered a password or OTP?', 'पहिले नै पासवर्ड वा OTP राख्नुभयो?'), ENT_QUOTES, 'UTF-8') ?></strong>
        <p><?= htmlspecialchars(dp_t('Disconnect, then change affected passwords from a trusted connection and contact your bank or wallet provider through its official app or number. Never share an OTP with a caller.', 'विच्छेद गर्नुहोस्, त्यसपछि विश्वसनीय जडानबाट सम्बन्धित पासवर्ड बदल्नुहोस् र आधिकारिक एप वा नम्बरबाट बैंक वा वालेट प्रदायकलाई सम्पर्क गर्नुहोस्। फोन गर्ने व्यक्तिलाई OTP नदिनुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
      </div>
      <a class="dp-btn dp-btn-ghost dp-btn-wide dp-result-spaced" href="analyzer.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(dp_t('Check a suspicious Wi-Fi link', 'शङ्कास्पद Wi-Fi लिङ्क जाँच्नुहोस्'), ENT_QUOTES, 'UTF-8') ?> <span aria-hidden="true">→</span></a>
    </section>
  </div>
</section>
<script>
(() => {
  const warnings = <?= json_encode(array_column($wifiWarnings, null, 'id'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  const copy = <?= json_encode($wifiResultCopy, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  const assessButton = document.getElementById('wifiAssess');
  const detectButton = document.getElementById('wifiDetect');
  const detectStatus = document.getElementById('wifiDetectStatus');
  const detectedResult = document.getElementById('wifiDetectedResult');
  const detectedLevel = document.getElementById('wifiDetectedLevel');
  const detectedMessage = document.getElementById('wifiDetectedMessage');
  const detectedDetails = document.getElementById('wifiDetectedDetails');
  const result = document.getElementById('wifiResult');
  const level = document.getElementById('wifiResultLevel');
  const message = document.getElementById('wifiResultMessage');
  const actions = document.getElementById('wifiResultActions');
  const connectionType = document.getElementById('wifiConnectionType');
  const networkName = document.getElementById('wifiNetworkName');
  const accessType = document.getElementById('wifiAccessType');
  const wifiNameField = document.getElementById('wifiNameField');
  const wifiAccessField = document.getElementById('wifiAccessField');
  const openWifiOptions = Array.from(accessType.querySelectorAll('option[value="open"], option[value="enhanced"]'));

  const localHosts = ['localhost', '127.0.0.1', '::1', '[::1]'];
  if (!localHosts.includes(window.location.hostname.toLowerCase())) {
    detectButton.disabled = true;
    detectStatus.textContent = copy.detectLocalOnly;
  }

  detectButton.addEventListener('click', async () => {
    detectButton.disabled = true;
    detectStatus.textContent = copy.detectLoading;
    detectedResult.hidden = true;
    detectedDetails.replaceChildren();

    try {
      const response = await fetch('api/local-network-status.php', {
        method: 'POST',
        credentials: 'same-origin',
        cache: 'no-store',
        headers: { 'X-CSRF-Token': detectButton.dataset.csrfToken }
      });
      const data = await response.json();
      if (!data || typeof data !== 'object') throw new Error(copy.detectFailed);
      if (!response.ok) throw new Error(typeof data.error === 'string' ? data.error : copy.detectFailed);

      const interfaces = Array.isArray(data.wifi_interfaces) ? data.wifi_interfaces : [];
      const adapters = Array.isArray(data.connected_adapters) ? data.connected_adapters : [];
      const connectedWifi = interfaces.filter((item) =>
        item && item.state === 'connected' && typeof item.ssid === 'string' && item.ssid.length > 0
      );
      const activeAdapters = adapters.filter((item) =>
        item && typeof item.name === 'string' && typeof item.type === 'string'
      );
      const wifiAdapters = activeAdapters.filter((item) => item.type === 'wifi');
      const ethernetAdapters = activeAdapters.filter((item) => item.type === 'ethernet');
      let highRisk = false;
      let openWifi = false;
      let encryptedWifi = false;
      let unknownWifi = false;

      const addDetail = (text) => {
        const item = document.createElement('li');
        item.textContent = text;
        detectedDetails.append(item);
      };
      activeAdapters.forEach((adapter) => {
        const type = adapter.type === 'wifi' ? copy.detectWifi :
          adapter.type === 'ethernet' ? copy.detectEthernetLabel : copy.detectOther;
        const speed = Number.isFinite(adapter.speed_mbps) && adapter.speed_mbps > 0
          ? `, ${adapter.speed_mbps} Mbps ${copy.detectSpeed}` : '';
        addDetail(`${copy.detectAdapter}: ${adapter.name} (${type}${speed})`);
      });

      connectedWifi.forEach((item) => {
        addDetail(`${copy.detectWifi}: ${item.ssid}`);
        const authentication = typeof item.authentication === 'string' ? item.authentication.trim() : '';
        const cipher = typeof item.cipher === 'string' ? item.cipher.trim() : '';
        if (authentication) addDetail(`${copy.detectAuthentication}: ${authentication}`);
        if (cipher) addDetail(`${copy.detectCipher}: ${cipher}`);

        if (/^(none)$/i.test(cipher) || (/^open$/i.test(authentication) && !cipher)) {
          highRisk = true;
          openWifi = true;
        } else if (/(WEP|TKIP)/i.test(`${authentication} ${cipher}`) || /^WPA(?:[-\s]|$)/i.test(authentication)) {
          highRisk = true;
        } else if (cipher && !/^none$/i.test(cipher)) {
          encryptedWifi = true;
        } else {
          unknownWifi = true;
        }
      });

      if (!connectedWifi.length && wifiAdapters.length) {
        unknownWifi = true;
        addDetail(copy.detectNoWifi);
      }

      let label;
      let text;
      let riskClass;
      if (highRisk) {
        label = copy.detectHighLabel;
        text = openWifi ? copy.detectWifiOpen : copy.detectWifiWeak;
        riskClass = 'high';
      } else if (unknownWifi || (connectedWifi.length > 0 && !encryptedWifi)) {
        label = copy.detectCheckLabel;
        text = copy.detectWifiUnknown;
        riskClass = 'mid';
      } else if (encryptedWifi) {
        label = copy.detectEncryptedLabel;
        text = copy.detectWifiEncrypted;
        riskClass = 'mid';
      } else if (ethernetAdapters.length) {
        label = copy.detectConnectionLabel;
        text = copy.detectEthernet;
        riskClass = 'mid';
      } else {
        label = copy.detectCheckLabel;
        text = activeAdapters.length ? copy.detectOtherNetwork : copy.detectNoActiveNetwork;
        riskClass = 'mid';
      }

      if (!activeAdapters.length && !connectedWifi.length) addDetail(copy.detectNoActiveNetwork);
      detectedLevel.className = `dp-risk dp-risk-${riskClass}`;
      detectedLevel.textContent = label;
      detectedMessage.textContent = text;
      detectedResult.hidden = false;
      detectStatus.textContent = '';
    } catch (error) {
      detectStatus.textContent = error instanceof Error ? error.message : copy.detectFailed;
    } finally {
      detectButton.disabled = !localHosts.includes(window.location.hostname.toLowerCase());
    }
  });

  const updateConnectionFields = () => {
    const type = connectionType.value;
    wifiNameField.hidden = type !== 'wifi';
    wifiAccessField.hidden = !['wifi', 'ethernet'].includes(type);
    openWifiOptions.forEach((option) => { option.disabled = type !== 'wifi'; });
    if (type !== 'wifi' && ['open', 'enhanced'].includes(accessType.value)) accessType.value = 'unknown';
  };
  connectionType.addEventListener('change', updateConnectionFields);
  updateConnectionFields();

  assessButton.addEventListener('click', () => {
    const selected = Array.from(document.querySelectorAll('.dp-wifi-option input:checked'))
      .map((checkbox) => warnings[checkbox.value]);
    const type = connectionType.value;
    const access = accessType.value;
    const ssid = networkName.value.trim();
    const connectionAdvice = [];
    let connectionHasRisk = false;
    let connectionHasHighRisk = false;

    if (type === 'wifi') {
      connectionAdvice.push(ssid ? `${copy.wifiNameEntered}${ssid}` : copy.wifiNameMissing);
      if (access === 'open') {
        connectionHasRisk = true;
        connectionHasHighRisk = true;
        connectionAdvice.push(copy.openWifiAdvice);
      } else if (access === 'enhanced') {
        connectionHasRisk = true;
        connectionAdvice.push(copy.enhancedOpenAdvice);
      } else if (access === 'shared') {
        connectionHasRisk = true;
        connectionAdvice.push(copy.sharedNetworkAdvice);
      } else if (access === 'private') {
        connectionAdvice.push(copy.privateNetworkAdvice);
      } else {
        connectionHasRisk = true;
        connectionAdvice.push(copy.unknownSecurityAdvice);
      }
    } else if (type === 'ethernet') {
      connectionAdvice.push(copy.ethernetAdvice);
      if (access === 'shared') {
        connectionHasRisk = true;
        connectionAdvice.push(copy.sharedNetworkAdvice);
      } else if (access === 'private') {
        connectionAdvice.push(copy.privateNetworkAdvice);
      } else {
        connectionHasRisk = true;
        connectionAdvice.push(copy.unknownSecurityAdvice);
      }
    } else if (type === 'mobile') {
      connectionAdvice.push(copy.mobileAdvice);
    } else {
      connectionHasRisk = true;
      connectionAdvice.push(copy.unknownConnectionAdvice);
    }

    const hasHighRisk = connectionHasHighRisk || selected.some((warning) => warning.severity === 'high');
    const hasCaution = connectionHasRisk || selected.length > 0;

    level.className = `dp-risk dp-risk-${hasHighRisk ? 'high' : hasCaution ? 'mid' : 'low'}`;
    level.textContent = hasHighRisk ? copy.highLabel : hasCaution ? copy.midLabel : copy.noneLabel;
    message.textContent = hasHighRisk ? copy.highMessage : hasCaution ? copy.midMessage : copy.noneMessage;
    actions.replaceChildren();

    const advice = [...selected.map((warning) => warning.advice), ...connectionAdvice];
    if (!advice.length || type === 'mobile') advice.push(copy.baseline);
    advice.forEach((text) => {
      const item = document.createElement('li');
      item.textContent = text;
      actions.append(item);
    });
    result.hidden = false;
  });
})();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
