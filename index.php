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
        'hero_title' => 'Verify Suspicious Links, Protect Wallets & Prepare Evidence',
        'hero_sub' => 'Built for internet users in Nepal to spot fake eSewa, Khalti, and bank alerts, handle OTP traps, and draft Cyber Bureau summaries without storing sensitive uploads in a public database.',
        'cta_analyze' => 'Open Full Analyzer',
        'cta_report' => 'Build Report Pack',
        'cta_quiz' => 'Take Safety Quiz',
        'helpline_title' => 'Nepal Police Cyber Bureau Reference',
        'disclaimer' => 'Note: Digital Prahari flags possible impersonation and organizes evidence—it does not verify legal account ownership or auto-file complaints.',
    ],
    'np' => [
        'hero_title' => 'शङ्कास्पद लिङ्क जाँच्नुहोस्, वालेट जोगाउनुहोस् र प्रमाण तयार गर्नुहोस्',
        'hero_sub' => 'नेपालका प्रयोगकर्ताका लागि नक्कली eSewa, Khalti र बैंक सन्देश चिन्न, OTP पासोबाट बच्न र साइबर ब्युरो रिपोर्ट मस्यौदा बनाउन तयार गरिएको प्लेटफर्म।',
        'cta_analyze' => 'पूर्ण विश्लेषक खोल्नुहोस्',
        'cta_report' => 'रिपोर्ट प्याक बनाउनुहोस्',
        'cta_quiz' => 'सुरक्षा क्विज खेल्नुहोस्',
        'helpline_title' => 'नेपाल प्रहरी साइबर ब्युरो सम्पर्क',
        'disclaimer' => 'सूचना: Digital Prahari ले सम्भावित प्रतिरूपण जनाउँछ र प्रमाण मिलाउँछ—यसले कानुनी स्वामित्व प्रमाणित गर्दैन।',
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
  <div class="dp-container dp-hero-content">
    <div class="dp-hero-copy">
      <div class="dp-brand dp-hero-brand">
        <img class="dp-brand-mark" src="assets/images/digital-prahari-mark.png" alt="">
        <span class="dp-brand-copy"><strong>Digital Prahari</strong><small>NEPAL CYBER SAFETY</small></span>
      </div>
      <h1 class="dp-title"><?= htmlspecialchars($copy['hero_title'], ENT_QUOTES, 'UTF-8') ?></h1>
      <p class="dp-subtitle"><?= htmlspecialchars($copy['hero_sub'], ENT_QUOTES, 'UTF-8') ?></p>
      <div class="dp-actions">
        <a class="dp-btn dp-btn-primary" href="analyzer.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($copy['cta_analyze'], ENT_QUOTES, 'UTF-8') ?></a>
        <a class="dp-btn dp-btn-ghost" href="report.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($copy['cta_report'], ENT_QUOTES, 'UTF-8') ?></a>
        <a class="dp-btn dp-btn-ghost" href="quiz.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($copy['cta_quiz'], ENT_QUOTES, 'UTF-8') ?></a>
      </div>
    </div>
    <div class="dp-hero-emblem" role="img" aria-label="<?= htmlspecialchars(dp_t('Digital Prahari shield logo', 'डिजिटल प्रहरीको लोगो'), ENT_QUOTES, 'UTF-8') ?>">
      <img src="assets/images/digital-prahari-mark.png" alt="">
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

<?php
if ($hasSharedLayout) {
    require $footerFile;
} else {
    echo "</body></html>\n";
}