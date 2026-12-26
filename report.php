<?php
$pageTitle = 'Cyber Bureau Report Pack — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container dp-report-page">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('REPORT PREPARATION', 'रिपोर्ट तयारी'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Make a clear record of what happened.', 'के भयो भन्ने कुरा स्पष्ट रूपमा टिप्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Write down what you remember before contacting the Cyber Bureau. Nothing is submitted from this page; your notes and selected files stay in this browser.', 'साइबर ब्युरोसँग सम्पर्क गर्नुअघि आफूलाई सम्झना भएका कुरा टिप्नुहोस्। यस पृष्ठबाट केही पनि पठाइँदैन; तपाईंका टिपोट र छानिएका फाइल यसै ब्राउजरमा रहन्छन्।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <div class="dp-workspace-grid">
    <section class="dp-card dp-panel dp-report-panel">
      <div class="dp-report-panel-heading">
        <div>
          <h2><?= htmlspecialchars(dp_t('Incident details', 'घटनाको विवरण'), ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars(dp_t('Start with the key facts. It is fine to leave something blank if you are unsure.', 'मुख्य कुरा लेखेर सुरु गर्नुहोस्। निश्चित नभएको कुरा खाली छोड्न सक्नुहुन्छ।'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
      <form id="reportForm" class="dp-stack dp-report-form">
        <div class="dp-report-meta-fields">
          <div>
            <label for="incidentDate"><?= htmlspecialchars(dp_t('Approximate date and time', 'घटनाको अनुमानित मिति र समय'), ENT_QUOTES, 'UTF-8') ?></label>
            <input id="incidentDate" type="datetime-local">
          </div>
          <div>
            <label for="incidentType"><?= htmlspecialchars(dp_t('Incident type', 'घटनाको प्रकार'), ENT_QUOTES, 'UTF-8') ?></label>
            <select id="incidentType">
              <option value="Phishing / suspicious link"><?= htmlspecialchars(dp_t('Phishing / suspicious link', 'फिसिङ / शङ्कास्पद लिङ्क'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Wallet or bank impersonation"><?= htmlspecialchars(dp_t('Wallet or bank impersonation', 'वालेट वा बैंकको नक्कली परिचय'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Payment fraud / edited slip"><?= htmlspecialchars(dp_t('Payment fraud / edited slip', 'भुक्तानी ठगी / सम्पादन गरिएको रसिद'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Impersonation / fake profile"><?= htmlspecialchars(dp_t('Impersonation / fake profile', 'नक्कली परिचय / प्रोफाइल'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Other"><?= htmlspecialchars(dp_t('Other', 'अन्य'), ENT_QUOTES, 'UTF-8') ?></option>
            </select>
          </div>
        </div>
        <label for="incidentNarrative"><?= htmlspecialchars(dp_t('What happened?', 'के भयो?'), ENT_QUOTES, 'UTF-8') ?></label>
        <textarea id="incidentNarrative" rows="5" maxlength="3000" placeholder="<?= htmlspecialchars(dp_t('Briefly describe the contact, request, and any action taken.', 'सम्पर्क, गरिएको अनुरोध र चालिएको कदम छोटकरीमा लेख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?>"></textarea>
        <p class="dp-report-hint"><?= htmlspecialchars(dp_t('Leave out passwords, OTPs, MPINs, and full card numbers.', 'पासवर्ड, OTP, MPIN वा पूरै कार्ड नम्बर नराख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
        <label for="evidenceFiles"><?= htmlspecialchars(dp_t('Evidence files (optional)', 'प्रमाण फाइल (वैकल्पिक)'), ENT_QUOTES, 'UTF-8') ?></label>
        <input id="evidenceFiles" type="file" multiple>
        <div id="evidenceHashes" class="dp-hash-list" aria-live="polite"></div>
        <p class="dp-report-hint"><?= htmlspecialchars(dp_t('Files are not uploaded. Only a SHA-256 fingerprint is calculated in your browser.', 'फाइल अपलोड हुँदैन। SHA-256 फिङ्गरप्रिन्ट तपाईंको ब्राउजरमै गणना गरिन्छ।'), ENT_QUOTES, 'UTF-8') ?></p>
        <button class="dp-btn dp-btn-primary" type="submit"><?= htmlspecialchars(dp_t('Create draft', 'मस्यौदा बनाउनुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
      </form>
    </section>
    <section class="dp-card dp-panel dp-report-panel">
      <div class="dp-report-panel-heading">
        <div>
          <h2><?= htmlspecialchars(dp_t('Review your draft', 'आफ्नो मस्यौदा जाँच्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars(dp_t('Read it through, then copy or download a copy for yourself.', 'पढेर जाँच्नुहोस्, त्यसपछि आफ्नो लागि प्रतिलिपि गर्नुहोस् वा डाउनलोड गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
      <label class="dp-sr-only" for="reportOutput"><?= htmlspecialchars(dp_t('Generated report draft', 'बनाइएको रिपोर्ट मस्यौदा'), ENT_QUOTES, 'UTF-8') ?></label>
      <textarea id="reportOutput" class="dp-report-output" rows="16" readonly placeholder="<?= htmlspecialchars(dp_t('Your draft will appear here after you create it.', 'मस्यौदा बनाएपछि यहाँ देखिनेछ।'), ENT_QUOTES, 'UTF-8') ?>"></textarea>
      <div class="dp-actions dp-report-actions">
        <button class="dp-btn dp-btn-primary" type="button" id="copyReport" disabled><?= htmlspecialchars(dp_t('Copy draft', 'मस्यौदा प्रतिलिपि गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
        <button class="dp-btn dp-btn-ghost" type="button" id="downloadReport" disabled><?= htmlspecialchars(dp_t('Download a copy', 'प्रतिलिपि डाउनलोड गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
      </div>
      <aside class="dp-report-note">
        <strong><?= htmlspecialchars(dp_t('A note before you share', 'साझा गर्नुअघि ध्यान दिनुहोस्'), ENT_QUOTES, 'UTF-8') ?></strong>
        <p><?= htmlspecialchars(dp_t('This is only a draft, not an official complaint. Keep your original files unchanged and use the Cyber Bureau’s official channels to confirm how to submit it.', 'यो मस्यौदा मात्र हो, आधिकारिक उजुरी होइन। मूल फाइल सुरक्षित राख्नुहोस् र बुझाउने तरिका पुष्टि गर्न साइबर ब्युरोका आधिकारिक माध्यम प्रयोग गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
      </aside>
    </section>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
