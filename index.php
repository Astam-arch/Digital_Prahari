<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$configPath = __DIR__ . '/config/app.php';
$config = is_file($configPath) ? require $configPath : [];
if (!is_array($config)) {
    $config = [];
}

$appName = (string) ($config['app_name'] ?? 'Digital Prahari');
$cyberBureauPhone = (string) ($config['cyber_bureau_phone'] ?? '01-5319044 (Ext. 108 Fraud / 112 Fake ID)');
$cyberBureauEmail = (string) ($config['cyber_bureau_email'] ?? 'cyberbureau@nepalpolice.gov.np');
$dutyMobile = (string) ($config['duty_mobile'] ?? '+977 9851286770');

$langParam = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'en');
$lang = in_array($langParam, ['en', 'np'], true) ? $langParam : 'en';
$_SESSION['lang'] = $lang;

$copyMap = [
    'en' => [
        'badge' => 'Godawari Hacks • Itahari • Client-Side Privacy Mode',
        'hero_title' => 'Verify Suspicious Links, Protect Wallets & Prepare Evidence',
        'hero_sub' => 'Built for internet users in Nepal to spot fake eSewa, Khalti, and bank alerts, handle OTP traps, and draft Cyber Bureau summaries without storing sensitive uploads in a public database.',
        'cta_analyze' => 'Open Full Analyzer',
        'cta_report' => 'Build Report Pack',
        'cta_quiz' => 'Take Safety Quiz',
        'quick_title' => 'Quick Scam & URL Check',
        'quick_placeholder' => 'Paste SMS, WhatsApp/Telegram message, or URL (e.g., eSewa KYC alert)...',
        'sample_btn' => 'Load Nepal Sample',
        'check_btn' => 'Check Risk',
        'result_idle' => 'Enter text or click "Load Nepal Sample" to test risk signals.',
        'helpline_title' => 'Nepal Police Cyber Bureau Reference',
        'disclaimer' => 'Note: Digital Prahari flags possible impersonation and organizes evidence—it does not verify legal account ownership or auto-file complaints.',
        'advice' => 'Action: Never share OTP/MPIN. Freeze wallet/card immediately if funds moved.',
        'flag_otp' => 'Requests OTP/MPIN/credentials or KYC verification',
        'flag_urge' => 'High-pressure urgency or reward/remote-access bait',
        'flag_url' => 'Non-official domain: ',
    ],
    'np' => [
        'badge' => 'गोदावरी ह्याक्स • इटहरी • गोपनीयता सुरक्षित मोड',
        'hero_title' => 'शङ्कास्पद लिङ्क जाँच्नुहोस्, वालेट जोगाउनुहोस् र प्रमाण तयार गर्नुहोस्',
        'hero_sub' => 'नेपालका प्रयोगकर्ताका लागि नक्कली eSewa, Khalti र बैंक सन्देश चिन्न, OTP पासोबाट बच्न र साइबर ब्युरो रिपोर्ट मस्यौदा बनाउन तयार गरिएको प्लेटफर्म।',
        'cta_analyze' => 'पूर्ण विश्लेषक खोल्नुहोस्',
        'cta_report' => 'रिपोर्ट प्याक बनाउनुहोस्',
        'cta_quiz' => 'सुरक्षा क्विज खेल्नुहोस्',
        'quick_title' => 'छिटो स्क्याम र URL जाँच',
        'quick_placeholder' => 'SMS, WhatsApp/Telegram सन्देश वा URL टाँस्नुहोस्...',
        'sample_btn' => 'नेपाल नमुना राख्नुहोस्',
        'check_btn' => 'जोखिम जाँच्नुहोस्',
        'result_idle' => 'सन्देश टाँस्नुहोस् वा "नेपाल नमुना राख्नुहोस्" थिच्नुहोस्।',
        'helpline_title' => 'नेपाल प्रहरी साइबर ब्युरो सम्पर्क',
        'disclaimer' => 'सूचना: Digital Prahari ले सम्भावित प्रतिरूपण जनाउँछ र प्रमाण मिलाउँछ—यसले कानुनी स्वामित्व प्रमाणित गर्दैन।',
        'advice' => 'सल्लाह: OTP वा MPIN कहिल्यै नदिनुहोस्। रकम गएको भए वालेट/बैंक तुरुन्त लक गर्नुहोस्।',
        'flag_otp' => 'OTP/MPIN वा KYC माग',
        'flag_urge' => 'अत्याधिक हतार वा प्रलोभन',
        'flag_url' => 'अधिकारिक नभएको लिङ्क: ',
    ],
];
$copy = $copyMap[$lang];

$headerFile = __DIR__ . '/includes/header.php';
$footerFile = __DIR__ . '/includes/footer.php';
$hasSharedLayout = is_file($headerFile) && is_file($footerFile);

if ($hasSharedLayout) {
    $pageTitle = $appName . ' — Digital Safety';
    require $headerFile;
} else {
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php } ?>

<?php
$serviceModules = [
    [
        'number' => '01',
        'icon' => '⌕',
        'title' => 'CyberShield',
        'description' => dp_t('Scam messages and lookalike URL checks', 'स्क्याम सन्देश र नक्कली URL जाँच'),
        'href' => 'analyzer.php',
    ],
    [
        'number' => '02',
        'icon' => '◎',
        'title' => 'Digital Rakshak',
        'description' => dp_t('Warning signs for fake profiles and brands', 'नक्कली प्रोफाइल र ब्रान्डका चेतावनी सङ्केत'),
        'href' => 'impersonation.php',
    ],
    [
        'number' => '03',
        'icon' => '▤',
        'title' => 'ScamSathi',
        'description' => dp_t('Private evidence fingerprints and report drafts', 'निजी प्रमाण फिङ्गरप्रिन्ट र रिपोर्ट मस्यौदा'),
        'href' => 'report.php',
    ],
    [
        'number' => '04',
        'icon' => '◈',
        'title' => 'DeepFake Shield',
        'description' => dp_t('Local media metadata review, not an AI verdict', 'स्थानीय मिडिया मेटाडेटा समीक्षा, AI निर्णय होइन'),
        'href' => 'media.php',
    ],
    [
        'number' => '05',
        'icon' => '✧',
        'title' => 'CyberClass',
        'description' => dp_t('Practice safer choices in Nepal-focused scenarios', 'नेपाल केन्द्रित परिदृश्यबाट सुरक्षित निर्णय अभ्यास'),
        'href' => 'quiz.php',
    ],
    [
        'number' => '06',
        'icon' => '⌁',
        'title' => 'WiFi Guardian',
        'description' => dp_t('Spot risky public Wi-Fi sign-in pages and remote-access settings', 'सार्वजनिक Wi-Fi का शङ्कास्पद लगइन र रिमोट पहुँच जोखिम चिन्नुहोस्'),
        'href' => 'wifi-guardian.php',
    ],
    [
        'number' => '07',
        'icon' => '▣',
        'title' => 'OTP Guardian',
        'description' => dp_t('OTP, MPIN, and suspicious-call safety', 'OTP, MPIN र शङ्कास्पद कलबाट सुरक्षा'),
        'href' => 'analyzer.php',
    ],
];
?>
<section class="dp-hero">
  <div class="dp-container dp-hero-grid">
    <div>
      <span class="dp-badge"><?= htmlspecialchars($copy['badge'], ENT_QUOTES, 'UTF-8') ?></span>
      <h1 class="dp-title"><?= htmlspecialchars($copy['hero_title'], ENT_QUOTES, 'UTF-8') ?></h1>
      <p class="dp-subtitle"><?= htmlspecialchars($copy['hero_sub'], ENT_QUOTES, 'UTF-8') ?></p>
      <div class="dp-actions">
        <a class="dp-btn dp-btn-primary" href="analyzer.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($copy['cta_analyze'], ENT_QUOTES, 'UTF-8') ?></a>
        <a class="dp-btn dp-btn-ghost" href="report.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($copy['cta_report'], ENT_QUOTES, 'UTF-8') ?></a>
        <a class="dp-btn dp-btn-ghost" href="quiz.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($copy['cta_quiz'], ENT_QUOTES, 'UTF-8') ?></a>
      </div>
    </div>

    <div class="dp-card dp-quick-box">
      <div class="dp-card-head">
        <h2><?= htmlspecialchars($copy['quick_title'], ENT_QUOTES, 'UTF-8') ?></h2>
        <button type="button" class="dp-chip-btn" id="dpLoadSample"><?= htmlspecialchars($copy['sample_btn'], ENT_QUOTES, 'UTF-8') ?></button>
      </div>
      <label class="dp-sr-only" for="dpQuickInput"><?= htmlspecialchars($copy['quick_placeholder'], ENT_QUOTES, 'UTF-8') ?></label>
      <textarea id="dpQuickInput" rows="4" placeholder="<?= htmlspecialchars($copy['quick_placeholder'], ENT_QUOTES, 'UTF-8') ?>"></textarea>
      <div class="dp-row-between">
        <button type="button" class="dp-btn dp-btn-primary" id="dpCheckBtn"><?= htmlspecialchars($copy['check_btn'], ENT_QUOTES, 'UTF-8') ?></button>
        <a class="dp-link" href="analyzer.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">QR / Slip Guard &rarr;</a>
      </div>
      <div id="dpQuickResult" class="dp-result" aria-live="polite">
        <span class="dp-risk dp-risk-low">READY</span>
        <p><?= htmlspecialchars($copy['result_idle'], ENT_QUOTES, 'UTF-8') ?></p>
      </div>
    </div>
  </div>
</section>

<section class="dp-section dp-container">
  <div class="dp-ecosystem-heading">
    <div>
      <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('ONE PLATFORM · SEVEN CONNECTED SERVICES', 'एउटै प्लेटफर्म · सात जोडिएका सेवाहरू'), ENT_QUOTES, 'UTF-8') ?></span>
      <h2><?= htmlspecialchars(dp_t('Digital safety, all in one place.', 'डिजिटल सुरक्षा, एउटै ठाउँमा।'), ENT_QUOTES, 'UTF-8') ?></h2>
    </div>
    <p><?= htmlspecialchars(dp_t('Detect. Prevent. Report. Educate.', 'पहिचान। रोकथाम। रिपोर्ट। शिक्षा।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <div class="dp-service-grid">
    <?php foreach ($serviceModules as $module): ?>
      <?php $isComingSoon = !empty($module['coming_soon']); ?>
      <?php if (!$isComingSoon): ?>
        <a class="dp-service-card" href="<?= htmlspecialchars($module['href'] . '?lang=' . $lang, ENT_QUOTES, 'UTF-8') ?>">
      <?php else: ?>
        <article class="dp-service-card is-coming-soon" aria-label="<?= htmlspecialchars($module['title'] . ', ' . dp_t('coming soon', 'चाँडै आउँदैछ'), ENT_QUOTES, 'UTF-8') ?>">
      <?php endif; ?>
        <div class="dp-service-card-top">
          <span class="dp-service-icon" aria-hidden="true"><?= htmlspecialchars($module['icon'], ENT_QUOTES, 'UTF-8') ?></span>
          <span class="dp-service-number"><?= htmlspecialchars($module['number'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <h3><?= htmlspecialchars($module['title'], ENT_QUOTES, 'UTF-8') ?></h3>
        <p><?= htmlspecialchars($module['description'], ENT_QUOTES, 'UTF-8') ?></p>
        <div class="dp-service-action">
          <span><?= htmlspecialchars($isComingSoon ? dp_t('COMING SOON', 'चाँडै आउँदैछ') : dp_t('OPEN SERVICE', 'सेवा खोल्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></span>
          <?php if (!$isComingSoon): ?><span aria-hidden="true">↗</span><?php endif; ?>
        </div>
      <?php if (!$isComingSoon): ?>
        </a>
      <?php else: ?>
        </article>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>

  <aside class="dp-card dp-helpline">
    <div>
      <strong><?= htmlspecialchars($copy['helpline_title'], ENT_QUOTES, 'UTF-8') ?></strong>
      <p class="dp-muted">
        Tel: <?= htmlspecialchars($cyberBureauPhone, ENT_QUOTES, 'UTF-8') ?> •
        Duty: <?= htmlspecialchars($dutyMobile, ENT_QUOTES, 'UTF-8') ?> •
        Email: <?= htmlspecialchars($cyberBureauEmail, ENT_QUOTES, 'UTF-8') ?>
      </p>
    </div>
    <small class="dp-muted"><?= htmlspecialchars($copy['disclaimer'], ENT_QUOTES, 'UTF-8') ?></small>
  </aside>
</section>

<script>
(() => {
  const lang = <?= json_encode($lang, JSON_UNESCAPED_UNICODE) ?>;
  const copy = <?= json_encode([
      'advice' => $copy['advice'],
      'flag_otp' => $copy['flag_otp'],
      'flag_urge' => $copy['flag_urge'],
      'flag_url' => $copy['flag_url'],
  ], JSON_UNESCAPED_UNICODE) ?>;

  const input = document.getElementById('dpQuickInput');
  const out = document.getElementById('dpQuickResult');
  const sampleBtn = document.getElementById('dpLoadSample');
  const checkBtn = document.getElementById('dpCheckBtn');

  const officialHosts = ['esewa.com.np', 'khalti.com', 'connectips.com', 'nepalpolice.gov.np'];

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function heuristicAnalyze(text) {
    const low = text.toLowerCase();
    let score = 0;
    const reasons = [];

    if (/\b(otp|mpin|pin|cvv|password|kyc)\b/i.test(low)) {
      score += 45;
      reasons.push(copy.flag_otp);
    }
    if (/\b(urgent|blocked|freeze|suspended|lottery|winner|task|anydesk|apk)\b/i.test(low)) {
      score += 25;
      reasons.push(copy.flag_urge);
    }
    const urls = low.match(/https?:\/\/[^\s]+/g) || [];
    for (const rawUrl of urls) {
      try {
        const host = new URL(rawUrl).hostname.replace(/^www\./, '');
        const isOfficial = officialHosts.some((h) => host === h || host.endsWith('.' + h));
        if (!isOfficial) {
          score += 40;
          reasons.push(copy.flag_url + host);
        }
      } catch (_) {
        score += 20;
      }
    }

    const level = score >= 60 ? 'HIGH' : score >= 25 ? 'MEDIUM' : 'LOW';
    return { score: Math.min(score, 100), level, reasons, advice: copy.advice };
  }

  function render(res) {
    const cls = res.level === 'HIGH' ? 'dp-risk-high' : res.level === 'MEDIUM' ? 'dp-risk-mid' : 'dp-risk-low';
    const flags = Array.isArray(res.reasons) ? res.reasons : [];
    const list = flags.length
      ? '<ul class="dp-flag-list">' + flags.map((r) => '<li>' + escapeHtml(r) + '</li>').join('') + '</ul>'
      : '';
    out.innerHTML =
      '<span class="dp-risk ' + cls + '">' + escapeHtml(res.level) + ' (' + Number(res.score || 0) + '/100)</span>' +
      list +
      '<p class="dp-advice">' + escapeHtml(res.advice || copy.advice) + '</p>';
  }

  if (sampleBtn && input) {
    sampleBtn.addEventListener('click', () => {
      input.value = 'ALERT: Your eSewa KYC will be frozen in 2 hours. Verify MPIN & OTP at https://esewa-verify-np.xyz/kyc';
      render(heuristicAnalyze(input.value));
    });
  }

  if (checkBtn && input) {
    checkBtn.addEventListener('click', async () => {
      const text = input.value.trim();
      if (!text) return;
      try {
        const resp = await fetch('api/analyze.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ text, lang }),
        });
        if (resp.ok) {
          const data = await resp.json();
          if (data && typeof data.level === 'string') {
            render({
              score: Number(data.score ?? 0),
              level: data.level,
              reasons: Array.isArray(data.flags) ? data.flags : [],
              advice: typeof data.advice === 'string' && data.advice ? data.advice : copy.advice,
            });
            return;
          }
        }
      } catch (_) {
        // Fallback to local heuristics if API is unavailable during offline demo
      }
      render(heuristicAnalyze(text));
    });
  }
})();
</script>

<?php
if ($hasSharedLayout) {
    require $footerFile;
} else {
    echo "</body></html>\n";
}