<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/i18n.php';

$langParam = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'en');
$lang = in_array($langParam, ['en', 'np'], true) ? $langParam : 'en';
$GLOBALS['lang'] = $lang;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lang = ($_POST['lang'] ?? 'en') === 'np' ? 'np' : 'en';
    $GLOBALS['lang'] = $lang;
    $configuredHash = getenv('DP_ADMIN_PASSWORD_HASH');
    if (!csrf_token_is_valid($_POST['csrf_token'] ?? null)) {
        $error = dp_t('Your session expired. Reload the page and try again.', 'तपाईंको सत्रको समय सकियो। पृष्ठ पुनः लोड गरी प्रयास गर्नुहोस्।');
    } elseif (!is_string($configuredHash) || $configuredHash === '') {
        $error = dp_t('Admin access is not configured on this server.', 'यस सर्भरमा एडमिन पहुँच कन्फिगर गरिएको छैन।');
    } elseif (isset($_POST['password']) && is_string($_POST['password']) && password_verify($_POST['password'], $configuredHash)) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Location: index.php?lang=' . $lang, true, 303);
        exit;
    } else {
        $error = dp_t('The password was not accepted.', 'पासवर्ड स्वीकार भएन।');
    }
}

$pageTitle = dp_t('Admin Login', 'एडमिन लगइन') . ' — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container dp-narrow">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('RESTRICTED ACCESS', 'सीमित पहुँच'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Admin gateway', 'एडमिन गेटवे'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('This checks the configured administrator password and starts a session. No admin dashboard or organizer controls are currently available.', 'यसले कन्फिगर गरिएको एडमिन पासवर्ड जाँच्छ र सत्र सुरु गर्छ। हाल कुनै एडमिन ड्यासबोर्ड वा आयोजक नियन्त्रण उपलब्ध छैन।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <section class="dp-card">
    <?php if ($error !== ''): ?>
      <p class="dp-alert dp-alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form method="post" action="login.php" class="dp-form">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="lang" value="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
      <label for="adminPassword"><?= htmlspecialchars(dp_t('Admin password', 'एडमिन पासवर्ड'), ENT_QUOTES, 'UTF-8') ?></label>
      <input id="adminPassword" name="password" type="password" autocomplete="current-password" required>
      <button class="dp-btn dp-btn-primary" type="submit"><?= htmlspecialchars(dp_t('Sign in', 'साइन इन'), ENT_QUOTES, 'UTF-8') ?></button>
    </form>
    <p class="dp-muted dp-small"><?= htmlspecialchars(dp_t('Configure DP_ADMIN_PASSWORD_HASH in the PHP server environment to enable sign-in.', 'लगइन सक्षम गर्न PHP सर्भर वातावरणमा DP_ADMIN_PASSWORD_HASH कन्फिगर गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
  </section>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
