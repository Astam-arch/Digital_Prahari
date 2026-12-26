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
    'noneLabel' => dp_t('NO SIGNS SELECTED', 'कुनै सङ्केत छानिएको छैन'),
    'midLabel' => dp_t('USE CAUTION', 'सावधानी अपनाउनुहोस्'),
    'highLabel' => dp_t('HIGH RISK SIGNS', 'उच्च जोखिमका सङ्केत'),
    'noneMessage' => dp_t('No listed warning signs were selected. This does not verify that the Wi-Fi is safe.', 'सूचीका कुनै चेतावनी सङ्केत छानिएनन्। यसले Wi-Fi सुरक्षित छ भन्ने पुष्टि गर्दैन।'),
    'midMessage' => dp_t('The selected signs call for caution. Follow the steps below before continuing.', 'छानिएका सङ्केतले सावधानी अपनाउनुपर्ने देखाउँछन्। अघि बढ्नुअघि तलका कदम चाल्नुहोस्।'),
    'highMessage' => dp_t('A serious warning sign was selected. Disconnect and use a trusted network before signing in or sharing information.', 'गम्भीर चेतावनी सङ्केत छानिएको छ। लगइन वा जानकारी साझा गर्नुअघि विच्छेद गरी विश्वसनीय नेटवर्क प्रयोग गर्नुहोस्।'),
    'baseline' => dp_t('Keep your device updated and firewall on. Avoid sensitive account activity on public Wi-Fi; use mobile data or a trusted hotspot when possible.', 'उपकरण अद्यावधिक र फायरवाल चालु राख्नुहोस्। सार्वजनिक Wi-Fi मा संवेदनशील खाता गतिविधि नगर्नुहोस्; सम्भव भए मोबाइल डाटा वा विश्वसनीय हटस्पट प्रयोग गर्नुहोस्।'),
];
?>
<section class="dp-page dp-container">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('TRAVEL & PUBLIC WI-FI SAFETY', 'यात्रा र सार्वजनिक Wi-Fi सुरक्षा'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('WiFi Guardian', 'WiFi Guardian'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Check common public hotspot, phishing-portal, and remote-access warning signs before you connect or sign in.', 'जडान वा लगइन गर्नुअघि सार्वजनिक हटस्पट, फिसिङ पोर्टल र रिमोट पहुँचका सामान्य चेतावनी सङ्केत जाँच्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>

  <div class="dp-alert dp-alert-info">
    <strong><?= htmlspecialchars(dp_t('What this check can and cannot do', 'यो जाँचले के गर्न र के गर्न सक्दैन'), ENT_QUOTES, 'UTF-8') ?></strong>
    <p><?= htmlspecialchars(dp_t('This browser checklist does not inspect your Wi-Fi, scan an IP address or ports, or prove a network is safe. Joining Wi-Fi alone does not let someone remotely control your device: a remote service must also be enabled and reachable. SSH encrypts connections when configured securely; plain FTP and Telnet do not.', 'यो ब्राउजर चेकलिस्टले तपाईंको Wi-Fi निरीक्षण गर्दैन, IP ठेगाना वा पोर्ट स्क्यान गर्दैन, र नेटवर्क सुरक्षित छ भनेर प्रमाणित गर्दैन। Wi-Fi मा जोडिँदैमा अरूले तपाईंको उपकरण नियन्त्रण गर्न सक्दैनन्; रिमोट सेवा चालु र पहुँचयोग्य पनि हुनुपर्छ। SSH सही रूपमा सुरक्षित गरेमा जडान इन्क्रिप्ट हुन्छ; साधारण FTP र Telnet हुँदैनन्।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>

  <div class="dp-workspace-grid dp-result-spaced">
    <section class="dp-card dp-panel">
      <div class="dp-panel-title">
        <span class="dp-icon" aria-hidden="true">⌁</span>
        <div>
          <h2><?= htmlspecialchars(dp_t('Select warning signs you noticed', 'तपाईंले देखेका चेतावनी सङ्केत छान्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars(dp_t('Your selections are assessed in this browser only.', 'तपाईंका छनोट यस ब्राउजरमै जाँचिन्छन्।'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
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
      <button class="dp-btn dp-btn-primary dp-btn-wide dp-result-spaced" type="button" id="wifiAssess"><?= htmlspecialchars(dp_t('Review selected signs', 'छानिएका सङ्केत समीक्षा गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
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
  const result = document.getElementById('wifiResult');
  const level = document.getElementById('wifiResultLevel');
  const message = document.getElementById('wifiResultMessage');
  const actions = document.getElementById('wifiResultActions');

  assessButton.addEventListener('click', () => {
    const selected = Array.from(document.querySelectorAll('.dp-wifi-option input:checked'))
      .map((checkbox) => warnings[checkbox.value]);
    const hasHighRisk = selected.some((warning) => warning.severity === 'high');

    level.className = `dp-risk dp-risk-${hasHighRisk ? 'high' : selected.length ? 'mid' : 'low'}`;
    level.textContent = hasHighRisk ? copy.highLabel : selected.length ? copy.midLabel : copy.noneLabel;
    message.textContent = hasHighRisk ? copy.highMessage : selected.length ? copy.midMessage : copy.noneMessage;
    actions.replaceChildren();

    const advice = selected.length ? selected.map((warning) => warning.advice) : [copy.baseline];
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
