<?php
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/i18n.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config = require __DIR__ . '/../config/app.php';
$appName = (string) ($config['app_name'] ?? 'Digital Prahari');
$styleVersion = (string) filemtime(__DIR__ . '/../assets/css/style.css');
$pageTitle = isset($pageTitle) && is_string($pageTitle) && $pageTitle !== ''
    ? $pageTitle
    : $appName . ' — Digital Safety';

$langParam = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'en');
$lang = in_array($langParam, ['en', 'np'], true) ? $langParam : 'en';
$_SESSION['lang'] = $lang;
$nextLang = $lang === 'en' ? 'np' : 'en';
$queryParams = $_GET;
$queryParams['lang'] = $nextLang;
$langSwitchUrl = '?' . http_build_query($queryParams);
$currentScript = basename((string) ($_SERVER['PHP_SELF'] ?? 'index.php'));
$isLoggedIn = !empty($_SESSION['admin_logged_in']);

$navCopy = [
    'en' => [
        'overview' => 'Home',
        'analyzer' => 'Scam Check',
        'impersonation' => 'Fake Profile Check',
        'report' => 'Report Help',
        'media' => 'Media Check',
        'quiz' => 'Safety Quiz',
        'switch' => 'नेपाली',
        'login' => 'Admin Login',
        'logout' => 'Log out',
    ],
    'np' => [
        'overview' => 'अवलोकन',
        'analyzer' => 'स्क्याम विश्लेषक',
        'impersonation' => 'प्रतिरूपण जाँच',
        'report' => 'रिपोर्ट प्याक',
        'media' => 'मिडिया जाँच',
        'quiz' => 'सुरक्षा क्विज',
        'switch' => 'English',
        'login' => 'एडमिन लगइन',
        'logout' => 'लगआउट',
    ],
][$lang];

$navItems = [
    ['href' => 'index.php', 'file' => 'index.php', 'label' => $navCopy['overview'], 'icon' => '⌂'],
    ['href' => 'analyzer.php', 'file' => 'analyzer.php', 'label' => $navCopy['analyzer'], 'icon' => '⌕'],
    ['href' => 'impersonation.php', 'file' => 'impersonation.php', 'label' => $navCopy['impersonation'], 'icon' => '◎'],
    ['href' => 'report.php', 'file' => 'report.php', 'label' => $navCopy['report'], 'icon' => '▤'],
    ['href' => 'media.php', 'file' => 'media.php', 'label' => $navCopy['media'], 'icon' => '◈'],
    ['href' => 'quiz.php', 'file' => 'quiz.php', 'label' => $navCopy['quiz'], 'icon' => '✧'],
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
  <script src="assets/js/app.js" defer></script>
</head><body><header class="dp-header">
  <div class="dp-container dp-header-inner">
    <a class="dp-brand" href="index.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>" aria-label="Digital Prahari home">
      <img class="dp-brand-mark" src="assets/images/digital-prahari-mark.png" alt="Digital Prahari shield logo">
      <span class="dp-brand-copy"><strong>Digital Prahari</strong><small>NEPAL CYBER SAFETY</small></span>
    </a>
    <button type="button" class="dp-nav-toggle" id="dpNavToggle" aria-expanded="false" aria-controls="dpNavMenu" aria-label="Toggle navigation">
      <span></span><span></span><span></span>
    </button>
    <nav class="dp-nav" id="dpNavMenu" aria-label="Primary">
      <?php foreach ($navItems as $item): ?>
        <?php $active = $currentScript === $item['file'] ? ' is-active' : ''; ?>
        <a class="dp-nav-link<?= $active ?>" href="<?= htmlspecialchars($item['href'] . '?lang=' . $lang, ENT_QUOTES, 'UTF-8') ?>"<?= $active !== '' ? ' aria-current="page"' : '' ?>>
          <span class="dp-nav-glyph" aria-hidden="true"><?= htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') ?></span>
          <span class="dp-nav-label"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></span>
        </a>
      <?php endforeach; ?>
      <a class="dp-nav-lang" href="<?= htmlspecialchars($langSwitchUrl, ENT_QUOTES, 'UTF-8') ?>" lang="<?= $lang === 'np' ? 'en' : 'ne' ?>"><?= htmlspecialchars($navCopy['switch'], ENT_QUOTES, 'UTF-8') ?></a>
      <?php if ($isLoggedIn): ?>
        <form class="dp-nav-logout" action="logout.php" method="post">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="lang" value="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
          <button class="dp-nav-login" type="submit"><?= htmlspecialchars($navCopy['logout'], ENT_QUOTES, 'UTF-8') ?></button>
        </form>
      <?php else: ?>
        <a class="dp-nav-login" href="login.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($navCopy['login'], ENT_QUOTES, 'UTF-8') ?></a>
      <?php endif; ?>
    </nav>
  </div>
</header><main class="dp-main">
