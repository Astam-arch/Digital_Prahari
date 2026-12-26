<?php
$pageTitle = 'Cyber Bureau Report Pack — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('PRIVATE EVIDENCE ORGANIZER', 'निजी प्रमाण व्यवस्थापक'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Cyber Bureau Report Pack', 'साइबर ब्युरो रिपोर्ट प्याक'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Create a draft summary and fingerprint evidence locally. Files and report details are never uploaded.', 'मस्यौदा सारांश र प्रमाणको फिङ्गरप्रिन्ट स्थानीय रूपमा बनाउनुहोस्। फाइल र विवरण अपलोड हुँदैनन्।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <div class="dp-workspace-grid">
    <section class="dp-card dp-panel">
      <div class="dp-panel-title"><span class="dp-icon" aria-hidden="true">▤</span><div><h2><?= htmlspecialchars(dp_t('Incident details', 'घटनाको विवरण'), ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars(dp_t('Enter only information you are comfortable including in a draft.', 'मस्यौदामा राख्न सहज हुने विवरण मात्र लेख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p></div></div>
      <form id="reportForm" class="dp-stack">
        <label for="incidentDate"><?= htmlspecialchars(dp_t('Approximate incident date and time', 'घटनाको अनुमानित मिति र समय'), ENT_QUOTES, 'UTF-8') ?></label>
        <input id="incidentDate" type="datetime-local">
        <label for="incidentType"><?= htmlspecialchars(dp_t('Incident type', 'घटनाको प्रकार'), ENT_QUOTES, 'UTF-8') ?></label>
        <select id="incidentType">
          <option value="Phishing / suspicious link">Phishing / suspicious link</option>
          <option value="Wallet or bank impersonation">Wallet or bank impersonation</option>
          <option value="Payment fraud / edited slip">Payment fraud / edited slip</option>
          <option value="Impersonation / fake profile">Impersonation / fake profile</option>
          <option value="Other">Other</option>
        </select>
        <label for="incidentNarrative"><?= htmlspecialchars(dp_t('What happened? (avoid passwords, OTPs, or full card numbers)', 'के भयो? (पासवर्ड, OTP वा पूरै कार्ड नम्बर नराख्नुहोस्)'), ENT_QUOTES, 'UTF-8') ?></label>
        <textarea id="incidentNarrative" rows="5" maxlength="3000" placeholder="<?= htmlspecialchars(dp_t('Briefly describe the contact, request, and any action taken.', 'सम्पर्क, गरिएको अनुरोध र चालिएको कदम छोटकरीमा लेख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?>"></textarea>
        <label for="evidenceFiles"><?= htmlspecialchars(dp_t('Evidence files (fingerprinted in this browser)', 'प्रमाण फाइल (यस ब्राउजरमै फिङ्गरप्रिन्ट)'), ENT_QUOTES, 'UTF-8') ?></label>
        <input id="evidenceFiles" type="file" multiple>
        <div id="evidenceHashes" class="dp-hash-list" aria-live="polite"></div>
        <button class="dp-btn dp-btn-primary" type="submit"><?= htmlspecialchars(dp_t('Generate private draft', 'निजी मस्यौदा बनाउनुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
      </form>
    </section>
    <section class="dp-card dp-panel">
      <div class="dp-panel-title"><span class="dp-icon dp-icon-purple" aria-hidden="true">⌕</span><div><h2><?= htmlspecialchars(dp_t('Draft summary', 'मस्यौदा सारांश'), ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars(dp_t('Review before sharing with the Nepal Police Cyber Bureau.', 'नेपाल प्रहरी साइबर ब्युरोसँग साझा गर्नुअघि समीक्षा गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p></div></div>
      <label class="dp-sr-only" for="reportOutput"><?= htmlspecialchars(dp_t('Generated report draft', 'बनाइएको रिपोर्ट मस्यौदा'), ENT_QUOTES, 'UTF-8') ?></label>
      <textarea id="reportOutput" class="dp-report-output" rows="18" readonly placeholder="<?= htmlspecialchars(dp_t('Your draft will appear here after you select Generate.', 'बनाउनुहोस् थिचेपछि तपाईंको मस्यौदा यहाँ देखिनेछ।'), ENT_QUOTES, 'UTF-8') ?>"></textarea>
      <div class="dp-actions">
        <button class="dp-btn dp-btn-primary" type="button" id="copyReport" disabled><?= htmlspecialchars(dp_t('Copy draft', 'मस्यौदा प्रतिलिपि गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
        <button class="dp-btn dp-btn-ghost" type="button" id="downloadReport" disabled><?= htmlspecialchars(dp_t('Download .txt', '.txt डाउनलोड'), ENT_QUOTES, 'UTF-8') ?></button>
      </div>
      <p class="dp-alert dp-alert-warn"><?= htmlspecialchars(dp_t('This is an organizer-generated draft, not a filed complaint or legal proof. Contact the Nepal Police Cyber Bureau through its official channels to confirm current procedures and contact details.', 'यो व्यवस्थापनका लागि बनाइएको मस्यौदा हो, दर्ता भएको उजुरी वा कानुनी प्रमाण होइन। हालको प्रक्रिया र सम्पर्क विवरण पुष्टि गर्न नेपाल प्रहरी साइबर ब्युरोको आधिकारिक माध्यम प्रयोग गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
      <div class="dp-checklist"><strong><?= htmlspecialchars(dp_t('Before you submit', 'पठाउनुअघि'), ENT_QUOTES, 'UTF-8') ?></strong><ul><li><?= htmlspecialchars(dp_t('Keep original files unchanged and retain your own copies.', 'मूल फाइल नबदल्नुहोस् र आफ्नै प्रतिलिपि राख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li><li><?= htmlspecialchars(dp_t('Do not send OTPs, passwords, or full payment card details.', 'OTP, पासवर्ड वा पूरै भुक्तानी कार्ड विवरण नपठाउनुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li></ul></div>
    </section>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
