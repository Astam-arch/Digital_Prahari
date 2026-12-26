<?php
require_once __DIR__ . '/i18n.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config = require __DIR__ . '/../config/app.php';
$appName = (string) ($config['app_name'] ?? 'Digital Prahari');
$styleVersion = (string) filemtime(__DIR__ . '/../assets/css/style.css');
$scriptVersion = (string) filemtime(__DIR__ . '/../assets/js/app.js');
$pageTitle = isset($pageTitle) && is_string($pageTitle) && $pageTitle !== ''
    ? $pageTitle
    : $appName . ' — Digital Safety';

$langParam = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'en');
$lang = in_array($langParam, ['en', 'np'], true) ? $langParam : 'en';
$_SESSION['lang'] = $lang;
$currentScript = basename((string) ($_SERVER['PHP_SELF'] ?? 'index.php'));
$navCopy = [
    'en' => [
        'overview' => 'Home',
        'analyzer' => 'CyberShield',
        'report' => 'Smart Report',
        'cyber_class' => 'Cyber Class',
        'response_guide' => 'Analysis',
        'premium' => 'Premium',
    ],
    'np' => [
        'overview' => 'अवलोकन',
        'analyzer' => 'साइबर शिल्ड',
        'report' => 'स्क्याम साथी',
        'cyber_class' => 'साइबर कक्षा',
        'response_guide' => 'स्क्याम प्राथमिक सहायता',
        'premium' => 'प्रिमियम',
    ],
][$lang];

$navItems = [
    ['href' => 'index.php', 'file' => 'index.php', 'label' => $navCopy['overview']],
    ['href' => 'analyzer.php', 'file' => 'analyzer.php', 'label' => $navCopy['analyzer']],
    ['href' => 'response-guide.php', 'file' => 'response-guide.php', 'label' => $navCopy['response_guide']],
    ['href' => 'report.php', 'file' => 'report.php', 'label' => $navCopy['report']],
    ['href' => 'quiz.php', 'file' => 'quiz.php', 'label' => $navCopy['cyber_class']],
];
?>
<!doctype html>
<html lang="<?= htmlspecialchars($lang === 'np' ? 'ne' : 'en', ENT_QUOTES, 'UTF-8') ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Digital Prahari helps people in Nepal check suspicious messages, protect digital wallets, and prepare cyber incident evidence privately.">
  <meta name="theme-color" content="#050912">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="assets/css/style.css?v=<?= htmlspecialchars($styleVersion, ENT_QUOTES, 'UTF-8') ?>">
  <link rel="icon" href="assets/images/digital-prahari-mark.png" type="image/png">
  <script src="assets/js/hash.js" defer></script>
  <script src="assets/js/app.js?v=<?= htmlspecialchars($scriptVersion, ENT_QUOTES, 'UTF-8') ?>" defer></script>
</head><body><header class="dp-header">
  <div class="dp-container dp-header-inner">
    <a class="dp-brand" href="index.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>" aria-label="Digital Prahari home">
      <img class="dp-brand-mark" src="assets/images/digital-prahari-mark.png" alt="Digital Prahari shield logo">
      <span class="dp-brand-copy"><strong>Digital Prahari</strong><small>NEPAL CYBER SAFETY</small></span>
    </a>
    <div class="dp-header-menu" id="dpNavMenu">
      <nav class="dp-nav" aria-label="Primary">
        <?php foreach ($navItems as $item): ?>
          <?php $active = $currentScript === $item['file'] ? ' is-active' : ''; ?>
          <a class="dp-nav-link<?= $active ?>" href="<?= htmlspecialchars($item['href'] . '?lang=' . $lang, ENT_QUOTES, 'UTF-8') ?>"<?= $active !== '' ? ' aria-current="page"' : '' ?>>
            <span class="dp-nav-label"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></span>
          </a>
        <?php endforeach; ?>
      </nav>
      <div class="dp-header-actions">
        <button type="button" class="dp-header-cta" id="premiumButton"><?= htmlspecialchars($navCopy['premium'], ENT_QUOTES, 'UTF-8') ?></button>
      </div>
    </div>
    <button type="button" class="dp-nav-toggle" id="dpNavToggle" aria-expanded="false" aria-controls="dpNavMenu" aria-label="Toggle navigation">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>
<dialog class="dp-premium-dialog" id="premiumDialog" aria-labelledby="premiumDialogTitle">
  <div class="dp-premium-dialog-content">
    <div class="dp-premium-dialog-heading">
      <div>
        <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('PREMIUM ACCESS', 'प्रिमियम पहुँच'), ENT_QUOTES, 'UTF-8') ?></span>
        <h2 id="premiumDialogTitle"><?= htmlspecialchars(dp_t('Explore Premium features', 'प्रिमियम सुविधाहरू हेर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></h2>
      </div>
      <button type="button" class="dp-premium-dialog-close" id="closePremiumDialog" aria-label="<?= htmlspecialchars(dp_t('Close Premium options', 'प्रिमियम विकल्प बन्द गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?>">×</button>
    </div>
    <p class="dp-premium-price"><span><?= htmlspecialchars(dp_t('Premium access', 'प्रिमियम पहुँच'), ENT_QUOTES, 'UTF-8') ?></span><strong>Rs. 300</strong></p>
    <div class="dp-premium-features">
    <article class="dp-premium-feature is-locked" aria-disabled="true">
      <span class="dp-premium-badge"><?= htmlspecialchars(dp_t('PREMIUM', 'प्रिमियम'), ENT_QUOTES, 'UTF-8') ?></span>
      <span class="dp-premium-feature-title">
        <svg class="dp-premium-lock" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3"></path><path d="M12 14v3"></path></svg>
        <strong><?= htmlspecialchars(dp_t('Digital Rakshak', 'डिजिटल रक्षक'), ENT_QUOTES, 'UTF-8') ?></strong>
      </span>
        <span class="dp-premium-description"><?= htmlspecialchars(dp_t('Check public profiles and messages for impersonation warning signs.', 'नक्कली परिचयका चेतावनी सङ्केतका लागि सार्वजनिक प्रोफाइल र सन्देश जाँच्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></span>
      <span class="dp-premium-action"><?= htmlspecialchars(dp_t('Locked', 'लक गरिएको'), ENT_QUOTES, 'UTF-8') ?></span>
    </article>
    <article class="dp-premium-feature is-locked" aria-disabled="true">
      <span class="dp-premium-badge"><?= htmlspecialchars(dp_t('PREMIUM', 'प्रिमियम'), ENT_QUOTES, 'UTF-8') ?></span>
      <span class="dp-premium-feature-title">
        <svg class="dp-premium-lock" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3"></path><path d="M12 14v3"></path></svg>
        <strong><?= htmlspecialchars(dp_t('WiFi Guardian', 'WiFi Guardian'), ENT_QUOTES, 'UTF-8') ?></strong>
      </span>
        <span class="dp-premium-description"><?= htmlspecialchars(dp_t('Review Wi-Fi warning signs and available local connection details.', 'Wi-Fi का चेतावनी सङ्केत र उपलब्ध स्थानीय जडान विवरण समीक्षा गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></span>
      <span class="dp-premium-action"><?= htmlspecialchars(dp_t('Locked', 'लक गरिएको'), ENT_QUOTES, 'UTF-8') ?></span>
    </article>
    <article class="dp-premium-feature is-locked is-unavailable" aria-disabled="true">
        <span class="dp-premium-badge is-coming-soon"><?= htmlspecialchars(dp_t('COMING SOON', 'चाँडै आउँदैछ'), ENT_QUOTES, 'UTF-8') ?></span>
      <span class="dp-premium-feature-title">
        <svg class="dp-premium-lock" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3"></path><path d="M12 14v3"></path></svg>
        <strong><?= htmlspecialchars(dp_t('Deepfake AI', 'डीपफेक एआई'), ENT_QUOTES, 'UTF-8') ?></strong>
      </span>
      <span class="dp-premium-description"><?= htmlspecialchars(dp_t('Deepfake detection is not available yet. Do not treat media preview or metadata as an authenticity check.', 'डीपफेक पहिचान अहिले उपलब्ध छैन। मिडिया पूर्वावलोकन वा मेटाडेटालाई वास्तविकता जाँच नमान्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></span>
        <span class="dp-premium-action"><?= htmlspecialchars(dp_t('Not available yet', 'अहिले उपलब्ध छैन'), ENT_QUOTES, 'UTF-8') ?></span>
      </article>
    </div>
    <p class="dp-premium-note"><?= htmlspecialchars(dp_t('Premium features are locked. Payment and activation are not available yet.', 'प्रिमियम सुविधाहरू लक गरिएका छन्। भुक्तानी र सक्रियता अहिले उपलब्ध छैन।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>
</dialog>
<main class="dp-main">
