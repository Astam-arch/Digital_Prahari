<?php
$pageTitle = 'Password Strength Checker — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container dp-narrow">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('PASSWORD SAFETY', 'पासवर्ड सुरक्षा'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Password strength checker', 'पासवर्डको बल जाँच'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Get a private, on-device estimate of password length and variety. Nothing is sent to a server or saved by this page.', 'पासवर्डको लम्बाइ र विविधताको निजी अनुमान यसै उपकरणमा पाउनुहोस्। यो पृष्ठले केही पनि सर्भरमा पठाउँदैन वा सुरक्षित गर्दैन।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>

  <section class="dp-card dp-panel dp-password-card">
    <div class="dp-stack">
      <label for="passwordStrengthInput"><?= htmlspecialchars(dp_t('Enter a password to check', 'जाँच्न पासवर्ड लेख्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></label>
      <input id="passwordStrengthInput" type="password" maxlength="256" autocomplete="off" autocapitalize="off" spellcheck="false" aria-describedby="passwordPrivacy">
      <p class="dp-muted dp-small" id="passwordPrivacy"><?= htmlspecialchars(dp_t('Analysis runs only in this browser. Do not reuse a password from another account.', 'विश्लेषण यस ब्राउजरमै हुन्छ। अर्को खातामा प्रयोग भएको पासवर्ड यहाँ नदोहोर्‍याउनुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <div class="dp-password-meter-wrap">
      <div class="dp-password-meter" id="passwordStrengthMeter" role="meter" aria-label="<?= htmlspecialchars(dp_t('Estimated password strength', 'अनुमानित पासवर्ड बल'), ENT_QUOTES, 'UTF-8') ?>" aria-valuemin="0" aria-valuemax="4" aria-valuenow="0" aria-valuetext="<?= htmlspecialchars(dp_t('No password entered', 'पासवर्ड लेखिएको छैन'), ENT_QUOTES, 'UTF-8') ?>">
        <span id="passwordStrengthFill"></span>
      </div>
      <div class="dp-password-result">
        <strong id="passwordStrengthLabel"><?= htmlspecialchars(dp_t('Not checked', 'जाँचिएको छैन'), ENT_QUOTES, 'UTF-8') ?></strong>
        <p id="passwordStrengthStatus" aria-live="polite"><?= htmlspecialchars(dp_t('Type a password to see a local estimate.', 'यसै उपकरणमा अनुमान हेर्न पासवर्ड लेख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
      </div>
    </div>

    <div class="dp-checklist dp-password-checklist">
      <strong><?= htmlspecialchars(dp_t('A safer password should', 'सुरक्षित पासवर्डमा'), ENT_QUOTES, 'UTF-8') ?></strong>
      <ul class="dp-password-checks">
        <li id="passwordCheckLength"><?= htmlspecialchars(dp_t('Be at least 12 characters long', 'कम्तीमा १२ अक्षर लामो हुनु'), ENT_QUOTES, 'UTF-8') ?></li>
        <li id="passwordCheckCase"><?= htmlspecialchars(dp_t('Mix upper- and lowercase letters', 'ठूला र साना अक्षर मिसिनु'), ENT_QUOTES, 'UTF-8') ?></li>
        <li id="passwordCheckNumber"><?= htmlspecialchars(dp_t('Include a number', 'अङ्क समावेश हुनु'), ENT_QUOTES, 'UTF-8') ?></li>
        <li id="passwordCheckSymbol"><?= htmlspecialchars(dp_t('Include a symbol', 'प्रतीक समावेश हुनु'), ENT_QUOTES, 'UTF-8') ?></li>
      </ul>
    </div>

    <p class="dp-muted dp-small dp-password-note"><?= htmlspecialchars(dp_t('This is a basic estimate, not a security guarantee or a check against breached-password databases. Prefer a long, unique passphrase and use a password manager.', 'यो आधारभूत अनुमान मात्र हो, सुरक्षा ग्यारेन्टी वा चुहिएका पासवर्डको डेटाबेस जाँच होइन। लामो, फरक पासफ्रेज र पासवर्ड म्यानेजर प्रयोग गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
  </section>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
