<?php
$pageTitle = 'Impersonation Check — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container dp-narrow">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('PROFILE & BRAND SAFETY', 'प्रोफाइल र ब्रान्ड सुरक्षा'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Impersonation check', 'प्रतिरूपण जाँच'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Review a suspicious profile, page, or message for local warning signs. This does not query social platforms or confirm who owns an account; any comparison uses only the reference you enter.', 'स्थानीय चेतावनी सङ्केतका लागि शङ्कास्पद प्रोफाइल, पेज वा सन्देश हेर्नुहोस्। यसले सामाजिक प्लेटफर्म जाँच्दैन वा खाताको मालिक पुष्टि गर्दैन; तुलना तपाईंले दिएको सन्दर्भमा मात्र आधारित हुन्छ।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <section class="dp-card dp-panel">
    <div class="dp-panel-title"><span class="dp-icon" aria-hidden="true">◎</span><div><h2><?= htmlspecialchars(dp_t('Review warning signs', 'चेतावनी सङ्केत समीक्षा'), ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars(dp_t('A local pattern check only. A result with no warning signs is still unverified.', 'स्थानीय ढाँचा जाँच मात्र। चेतावनी सङ्केत नभएको नतिजा पनि पुष्टि भएको होइन।'), ENT_QUOTES, 'UTF-8') ?></p></div></div>
    <div class="dp-stack">
      <label for="claimedName"><?= htmlspecialchars(dp_t('Claimed person, organization, or service', 'दाबी गरिएको व्यक्ति, संस्था वा सेवा'), ENT_QUOTES, 'UTF-8') ?></label>
      <input id="claimedName" type="text" maxlength="120" placeholder="eSewa / Khalti / Nepal Police">
      <label for="officialProfile"><?= htmlspecialchars(dp_t('Known official website or profile (optional)', 'थाहा भएको आधिकारिक वेबसाइट वा प्रोफाइल (वैकल्पिक)'), ENT_QUOTES, 'UTF-8') ?></label>
      <input id="officialProfile" type="url" maxlength="500" placeholder="https://www.example.com">
      <label for="suspiciousProfile"><?= htmlspecialchars(dp_t('Suspicious profile URL or message', 'शङ्कास्पद प्रोफाइल URL वा सन्देश'), ENT_QUOTES, 'UTF-8') ?></label>
      <textarea id="suspiciousProfile" rows="4" maxlength="3000" placeholder="<?= htmlspecialchars(dp_t('Paste the public URL or a short message. Do not include private account details.', 'सार्वजनिक URL वा छोटो सन्देश राख्नुहोस्। निजी खाता विवरण नराख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?>"></textarea>
      <button class="dp-btn dp-btn-primary" type="button" id="checkImpersonation"><?= htmlspecialchars(dp_t('Review warning signs', 'चेतावनी संकेत हेर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
    </div>
    <div class="dp-risk-card dp-result-spaced" id="impersonationResult" aria-live="polite">
      <span class="dp-risk dp-risk-low"><?= htmlspecialchars(dp_t('READY', 'तयार'), ENT_QUOTES, 'UTF-8') ?></span>
      <p><?= htmlspecialchars(dp_t('Enter a profile or message to begin a local review.', 'स्थानीय समीक्षा सुरु गर्न प्रोफाइल वा सन्देश लेख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
    </div>
    <div class="dp-checklist"><strong><?= htmlspecialchars(dp_t('Verify independently', 'स्वतन्त्र रूपमा पुष्टि गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></strong><ul><li><?= htmlspecialchars(dp_t('Open the organization’s official app or type its website yourself.', 'संस्थाको आधिकारिक एप खोल्नुहोस् वा वेबसाइट आफैँ टाइप गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li><li><?= htmlspecialchars(dp_t('Do not use contact details or links supplied by a suspicious account.', 'शङ्कास्पद खाताले दिएको सम्पर्क वा लिङ्क प्रयोग नगर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li><li><?= htmlspecialchars(dp_t('Look for verified status on the platform, but do not treat it as proof by itself.', 'प्लेटफर्मको प्रमाणित स्थिति हेर्नुहोस्, तर त्यसलाई एक्लै प्रमाण नमान्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li></ul></div>
  </section>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
