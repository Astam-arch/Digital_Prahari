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
        'digital_rakshak' => 'Digital Rakshak',
        'report' => 'Scam Shati',
        'media' => 'Media Check',
        'cyber_class' => 'Cyber Class',
        'wifi_guardian' => 'WiFi Guardian',
        'password_check' => 'Password Check',
        'cta' => 'Analyze a link',
    ],
    'np' => [
        'overview' => 'अवलोकन',
        'analyzer' => 'साइबर शिल्ड',
        'digital_rakshak' => 'डिजिटल रक्षक',
        'report' => 'स्क्याम साथी',
        'media' => 'मिडिया जाँच',
        'cyber_class' => 'साइबर कक्षा',
        'wifi_guardian' => 'वाइफाइ गार्डियन',
        'password_check' => 'पासवर्ड जाँच',
        'cta' => 'लिङ्क जाँच्नुहोस्',
    ],
][$lang];

$navItems = [
    ['href' => 'index.php', 'file' => 'index.php', 'label' => $navCopy['overview']],
    ['href' => 'analyzer.php', 'file' => 'analyzer.php', 'label' => $navCopy['analyzer']],
    ['href' => 'impersonation.php', 'file' => 'impersonation.php', 'label' => $navCopy['digital_rakshak']],
    ['href' => 'report.php', 'file' => 'report.php', 'label' => $navCopy['report']],
    ['href' => 'media.php', 'file' => 'media.php', 'label' => $navCopy['media']],
    ['href' => 'quiz.php', 'file' => 'quiz.php', 'label' => $navCopy['cyber_class']],
    ['href' => 'wifi-guardian.php', 'file' => 'wifi-guardian.php', 'label' => $navCopy['wifi_guardian']],
    ['href' => 'password-checker.php', 'file' => 'password-checker.php', 'label' => $navCopy['password_check']],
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
        <a class="dp-header-cta" href="analyzer.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
          <span><?= htmlspecialchars($navCopy['cta'], ENT_QUOTES, 'UTF-8') ?></span><span aria-hidden="true">→</span>
        </a>
      </div>
    </div>
    <button type="button" class="dp-nav-toggle" id="dpNavToggle" aria-expanded="false" aria-controls="dpNavMenu" aria-label="Toggle navigation">
      <span></span><span></span><span></span>
    </button>
  </div>
</header><main class="dp-main">
