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
    ],
    'np' => [
        'hero_title' => 'शङ्कास्पद लिङ्क जाँच्नुहोस्, वालेट जोगाउनुहोस् र प्रमाण तयार गर्नुहोस्',
        'hero_sub' => 'नेपालका प्रयोगकर्ताका लागि नक्कली eSewa, Khalti र बैंक सन्देश चिन्न, OTP पासोबाट बच्न र साइबर ब्युरो रिपोर्ट मस्यौदा बनाउन तयार गरिएको प्लेटफर्म।',
        'cta_analyze' => 'पूर्ण विश्लेषक खोल्नुहोस्',
        'cta_report' => 'रिपोर्ट प्याक बनाउनुहोस्',
        'cta_quiz' => 'सुरक्षा क्विज खेल्नुहोस्',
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
        'title' => 'CyberShield',
        'description' => dp_t('Check suspicious messages and spot lookalike links', 'शङ्कास्पद सन्देश जाँच्नुहोस् र नक्कली लिङ्क चिन्नुहोस्'),
        'href' => 'analyzer.php',
    ],
    [
        'number' => '02',
        'title' => 'Digital Rakshak',
        'description' => dp_t('Warning signs for fake profiles and brands', 'नक्कली प्रोफाइल र ब्रान्डका चेतावनी सङ्केत'),
        'href' => 'impersonation.php',
    ],
    [
        'number' => '03',
        'title' => 'Smart Report',
        'description' => dp_t('Private evidence fingerprints and report drafts', 'निजी प्रमाण फिङ्गरप्रिन्ट र रिपोर्ट मस्यौदा'),
        'href' => 'report.php',
    ],
    [
        'number' => '04',
        'title' => 'CyberClass',
        'description' => dp_t('Practice safer choices in Nepal-focused scenarios', 'नेपाल केन्द्रित परिदृश्यबाट सुरक्षित निर्णय अभ्यास'),
        'href' => 'quiz.php',
    ],
    [
        'number' => '05',
        'title' => 'WiFi Guardian',
        'description' => dp_t('Review Wi-Fi portal warning signs and device remote-access settings', 'Wi-Fi लगइन पृष्ठका जोखिम र उपकरणको रिमोट पहुँच सेटिङ जाँच्नुहोस्'),
        'href' => 'wifi-guardian.php',
    ],
    [
        'number' => '06',
        'title' => 'Password Check',
        'description' => dp_t('Check password length and variety privately on this device', 'यस उपकरणमै पासवर्डको लम्बाइ र विविधता निजी रूपमा जाँच्नुहोस्'),
        'href' => 'response-guide.php',
        'anchor' => '#password-checker',
    ],
    [
        'number' => '07',
        'title' => dp_t('Analysis', 'स्क्याम प्राथमिक सहायता'),
        'description' => dp_t('Get a private, prioritized response checklist for what happened to you', 'तपाईंलाई के भयो भन्ने आधारमा निजी र प्राथमिकताक्रमको कार्यसूची पाउनुहोस्'),
        'href' => 'response-guide.php',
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
  <div class="dp-ecosystem-heading dp-scroll-reveal">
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
        <a class="dp-service-card dp-scroll-reveal" href="<?= htmlspecialchars($module['href'] . '?lang=' . $lang . ($module['anchor'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      <?php else: ?>
        <article class="dp-service-card is-coming-soon dp-scroll-reveal" aria-label="<?= htmlspecialchars($module['title'] . ', ' . dp_t('coming soon', 'चाँडै आउँदैछ'), ENT_QUOTES, 'UTF-8') ?>">
      <?php endif; ?>
        <div class="dp-service-card-top">
          <span class="dp-service-number"><?= htmlspecialchars($module['number'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <h3><?= htmlspecialchars($module['title'], ENT_QUOTES, 'UTF-8') ?></h3>
        <p><?= htmlspecialchars($module['description'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php if ($isComingSoon): ?>
          <div class="dp-service-action"><span><?= htmlspecialchars(dp_t('COMING SOON', 'चाँडै आउँदैछ'), ENT_QUOTES, 'UTF-8') ?></span></div>
        <?php else: ?>
          <div class="dp-service-action dp-service-action-arrow" aria-hidden="true"><span>↗</span></div>
        <?php endif; ?>
      <?php if (!$isComingSoon): ?>
        </a>
      <?php else: ?>
        </article>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>

</section>

<?php
if ($hasSharedLayout) {
    require $footerFile;
} else {
    echo "</body></html>\n";
}