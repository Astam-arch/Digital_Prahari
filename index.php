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
        'f1_title' => 'Bilingual Scam Guard',
        'f1_desc' => 'Flags lookalike domains, urgency bait, and OTP/MPIN requests across Nepali and English alerts.',
        'f2_title' => '60-Second Freeze & Report',
        'f2_desc' => 'Guided evidence checklist, SHA-256 file hashing, and Cyber Bureau draft summary (flagging only, not legal proof).',
        'f3_title' => 'Student Safety Quiz',
        'f3_desc' => 'Practice real Nepal scenarios—fake KYC calls, edited payment slips, and cloned profiles.',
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
        'f1_title' => 'द्विभाषी स्क्याम गार्ड',
        'f1_desc' => 'नक्कली डोमेन, तुरुन्त डर देखाउने शब्द र OTP/MPIN माग पहिचान गर्छ।',
        'f2_title' => 'तत्काल फ्रिज र रिपोर्ट',
        'f2_desc' => 'प्रमाण सूची, SHA-256 ह्यास र साइबर ब्युरो मस्यौदा (शङ्का मात्र जनाउने, कानुनी प्रमाण होइन)।',
        'f3_title' => 'विद्यार्थी सुरक्षा क्विज',
        'f3_desc' => 'नक्कली KYC कल, सम्पादित बिल र क्लोन प्रोफाइलका वास्तविक अभ्यास।',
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
        <a class="dp-link" href="analyzer.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">OCR / Slip &rarr;</a>
      </div>
      <div id="dpQuickResult" class="dp-result" aria-live="polite">
        <span class="dp-risk dp-risk-low">READY</span>
        <p><?= htmlspecialchars($copy['result_idle'], ENT_QUOTES, 'UTF-8') ?></p>
      </div>
    </div>
  </div>
</section>

<section class="dp-section dp-container">
  <div class="dp-grid-3">
    <article class="dp-card">
      <h3><?= htmlspecialchars($copy['f1_title'], ENT_QUOTES, 'UTF-8') ?></h3>
      <p><?= htmlspecialchars($copy['f1_desc'], ENT_QUOTES, 'UTF-8') ?></p>
    </article>
    <article class="dp-card">
      <h3><?= htmlspecialchars($copy['f2_title'], ENT_QUOTES, 'UTF-8') ?></h3>
      <p><?= htmlspecialchars($copy['f2_desc'], ENT_QUOTES, 'UTF-8') ?></p>
    </article>
    <article class="dp-card">
      <h3><?= htmlspecialchars($copy['f3_title'], ENT_QUOTES, 'UTF-8') ?></h3>
      <p><?= htmlspecialchars($copy['f3_desc'], ENT_QUOTES, 'UTF-8') ?></p>
    </article>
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