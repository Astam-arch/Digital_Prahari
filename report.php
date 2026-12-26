<?php
$pageTitle = 'Cyber Bureau Complaint Letter Draft — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container dp-report-page">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('SCAMSATHI · COMPLAINT PREPARATION', 'स्क्यामसाथी · उजुरी तयारी'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Prepare a cyber incident complaint letter.', 'साइबर घटनाको उजुरी पत्र तयार गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Create a formal letter addressed to Nepal Police Cyber Bureau. Review, print, and submit it through the Bureau’s official process. This page does not file a complaint.', 'नेपाल प्रहरी साइबर ब्युरोलाई सम्बोधन गरिएको औपचारिक पत्र तयार गर्नुहोस्। जाँचेर प्रिन्ट गर्नुहोस् र ब्युरोको आधिकारिक प्रक्रियाबाट बुझाउनुहोस्। यस पृष्ठबाट उजुरी दर्ता हुँदैन।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <div class="dp-workspace-grid">
    <section class="dp-card dp-panel dp-report-panel">
      <div class="dp-report-panel-heading">
        <div>
          <h2><?= htmlspecialchars(dp_t('Your details and incident', 'तपाईंको विवरण र घटना'), ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars(dp_t('Add only information you are comfortable including in your complaint.', 'उजुरीमा समावेश गर्न सहज लाग्ने विवरण मात्र राख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
      <form id="reportForm" class="dp-stack dp-report-form" data-bureau-email="<?= htmlspecialchars((string) ($config['cyber_bureau_email'] ?? 'cyberbureau@nepalpolice.gov.np'), ENT_QUOTES, 'UTF-8') ?>">
        <div class="dp-report-meta-fields">
          <div>
            <label for="applicantName"><?= htmlspecialchars(dp_t('Your full name', 'तपाईंको पूरा नाम'), ENT_QUOTES, 'UTF-8') ?></label>
            <input id="applicantName" type="text" maxlength="120" autocomplete="name" required>
          </div>
          <div>
            <label for="applicantContact"><?= htmlspecialchars(dp_t('Phone or email for contact', 'सम्पर्कका लागि फोन वा इमेल'), ENT_QUOTES, 'UTF-8') ?></label>
            <input id="applicantContact" type="text" maxlength="160" autocomplete="off">
          </div>
          <div>
            <label for="applicantLocation"><?= htmlspecialchars(dp_t('District / municipality (optional)', 'जिल्ला / नगरपालिका (वैकल्पिक)'), ENT_QUOTES, 'UTF-8') ?></label>
            <input id="applicantLocation" type="text" maxlength="120" autocomplete="address-level2">
          </div>
          <div>
            <label for="incidentDate"><?= htmlspecialchars(dp_t('Approximate incident date and time', 'घटनाको अनुमानित मिति र समय'), ENT_QUOTES, 'UTF-8') ?></label>
            <input id="incidentDate" type="datetime-local">
          </div>
          <div>
            <label for="incidentType"><?= htmlspecialchars(dp_t('Incident type', 'घटनाको प्रकार'), ENT_QUOTES, 'UTF-8') ?></label>
            <select id="incidentType">
              <option value="Phishing / suspicious link"><?= htmlspecialchars(dp_t('Phishing / suspicious link', 'फिसिङ / शङ्कास्पद लिङ्क'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Online financial fraud / unauthorized transfer"><?= htmlspecialchars(dp_t('Online financial fraud / unauthorized transfer', 'अनलाइन वित्तीय ठगी / अनधिकृत कारोबार'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Account takeover / unauthorized access"><?= htmlspecialchars(dp_t('Account takeover / unauthorized access', 'खाता नियन्त्रण / अनधिकृत पहुँच'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Wallet or bank impersonation"><?= htmlspecialchars(dp_t('Wallet or bank impersonation', 'वालेट वा बैंकको नक्कली परिचय'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Payment fraud / fake payment slip"><?= htmlspecialchars(dp_t('Payment fraud / fake payment slip', 'भुक्तानी ठगी / नक्कली भुक्तानी रसिद'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Cyberbullying / online harassment"><?= htmlspecialchars(dp_t('Cyberbullying / online harassment', 'साइबर दुर्व्यवहार / अनलाइन उत्पीडन'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="Other"><?= htmlspecialchars(dp_t('Other', 'अन्य'), ENT_QUOTES, 'UTF-8') ?></option>
            </select>
          </div>
          <div>
            <label for="incidentPlatform"><?= htmlspecialchars(dp_t('Platform or service involved (optional)', 'सम्बन्धित प्लेटफर्म वा सेवा (वैकल्पिक)'), ENT_QUOTES, 'UTF-8') ?></label>
            <input id="incidentPlatform" type="text" maxlength="160">
          </div>
          <div>
            <label for="incidentLoss"><?= htmlspecialchars(dp_t('Approximate loss (optional)', 'अनुमानित क्षति (वैकल्पिक)'), ENT_QUOTES, 'UTF-8') ?></label>
            <input id="incidentLoss" type="text" maxlength="100" placeholder="<?= htmlspecialchars(dp_t('For example, NPR 5,000', 'उदाहरण: रु. ५,०००'), ENT_QUOTES, 'UTF-8') ?>">
          </div>
        </div>
        <label for="incidentNarrative"><?= htmlspecialchars(dp_t('Describe what happened', 'के भयो भन्ने विवरण'), ENT_QUOTES, 'UTF-8') ?></label>
        <textarea id="incidentNarrative" rows="5" maxlength="3000" required placeholder="<?= htmlspecialchars(dp_t('Include how contact was made, what was requested, and what happened next. Use dates and amounts where known.', 'कसरी सम्पर्क भयो, के अनुरोध गरियो र त्यसपछि के भयो लेख्नुहोस्। थाहा भए मिति र रकम पनि राख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?>"></textarea>
        <p class="dp-report-hint"><?= htmlspecialchars(dp_t('Never include passwords, OTPs, MPINs, full card/account numbers, or recovery codes.', 'पासवर्ड, OTP, MPIN, पूरै कार्ड/खाता नम्बर वा रिकभरी कोड नराख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
        <label for="actionsTaken"><?= htmlspecialchars(dp_t('Steps already taken (optional)', 'पहिले नै चालिएका कदम (वैकल्पिक)'), ENT_QUOTES, 'UTF-8') ?></label>
        <textarea id="actionsTaken" rows="3" maxlength="1200" placeholder="<?= htmlspecialchars(dp_t('For example, contacted your bank or wallet provider, blocked a card, or secured an account.', 'उदाहरण: बैंक वा वालेट प्रदायकलाई सम्पर्क, कार्ड रोक्का वा खाता सुरक्षित।'), ENT_QUOTES, 'UTF-8') ?>"></textarea>
        <label for="signatureFile"><?= htmlspecialchars(dp_t('Signature image (optional)', 'हस्ताक्षरको तस्बिर (वैकल्पिक)'), ENT_QUOTES, 'UTF-8') ?></label>
        <input id="signatureFile" type="file" accept="image/*">
        <p id="signatureStatus" class="dp-report-hint" aria-live="polite"></p>
        <p class="dp-report-hint"><?= htmlspecialchars(dp_t('Choose a photo from your phone or files (up to 10 MB). The image stays in this browser and appears in the preview and print. Text copies use a placeholder.', 'फोनको फोटो वा फाइलबाट (१० MB सम्म) छान्नुहोस्। तस्बिर यही ब्राउजरमा रहन्छ र पूर्वावलोकन तथा प्रिन्टमा देखिन्छ। टेक्स्ट प्रतिलिपिमा सङ्केत मात्र हुन्छ।'), ENT_QUOTES, 'UTF-8') ?></p>
        <label for="evidenceFiles"><?= htmlspecialchars(dp_t('Evidence files (optional)', 'प्रमाण फाइल (वैकल्पिक)'), ENT_QUOTES, 'UTF-8') ?></label>
        <input id="evidenceFiles" type="file" multiple>
        <div id="evidenceHashes" class="dp-hash-list" aria-live="polite"></div>
        <p class="dp-report-hint"><?= htmlspecialchars(dp_t('Choose up to five evidence files, each no larger than 10 MB. Files are not uploaded; SHA-256 fingerprints are calculated in your browser. Attach original evidence separately when submitting.', '१० MB सम्मका बढीमा पाँच प्रमाण फाइल छान्नुहोस्। फाइल अपलोड हुँदैन; SHA-256 फिङ्गरप्रिन्ट ब्राउजरमै गणना हुन्छ। बुझाउँदा मूल प्रमाण छुट्टै संलग्न गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
        <button class="dp-btn dp-btn-primary" type="submit"><?= htmlspecialchars(dp_t('Create complaint letter draft', 'उजुरी पत्रको मस्यौदा बनाउनुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
      </form>
    </section>

    <section class="dp-card dp-panel dp-report-panel">
      <div class="dp-report-panel-heading">
        <div>
          <h2><?= htmlspecialchars(dp_t('Review your complaint letter', 'आफ्नो उजुरी पत्र जाँच्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars(dp_t('Check every detail before printing or sharing it.', 'प्रिन्ट वा साझा गर्नुअघि सबै विवरण जाँच्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
      <div class="dp-report-empty" id="reportEmpty">
        <strong><?= htmlspecialchars(dp_t('Your letter preview will appear here.', 'तपाईंको पत्रको पूर्वावलोकन यहाँ देखिनेछ।'), ENT_QUOTES, 'UTF-8') ?></strong>
        <p><?= htmlspecialchars(dp_t('Complete the incident description and select “Create complaint letter draft.”', 'घटनाको विवरण भरेर “उजुरी पत्रको मस्यौदा बनाउनुहोस्” छान्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
      </div>
      <div id="reportPaper" class="dp-report-paper dp-report-document" hidden>
        <header class="dp-report-letterhead">
          <div class="dp-report-letterhead-brand">
            <span class="dp-report-monogram" aria-hidden="true">DP</span>
            <div>
              <span class="dp-report-letter-eyebrow"><?= htmlspecialchars(dp_t('DIGITAL PRAHARI · CITIZEN DRAFT', 'डिजिटल प्रहरी · नागरिक मस्यौदा'), ENT_QUOTES, 'UTF-8') ?></span>
              <h3><?= htmlspecialchars(dp_t('Cyber Incident Complaint', 'साइबर घटना उजुरी'), ENT_QUOTES, 'UTF-8') ?></h3>
              <p><?= htmlspecialchars(dp_t('Prepared for Nepal Police Cyber Bureau', 'नेपाल प्रहरी साइबर ब्युरोका लागि तयार गरिएको'), ENT_QUOTES, 'UTF-8') ?></p>
            </div>
          </div>
          <div class="dp-report-letter-meta">
            <strong><?= htmlspecialchars(dp_t('DRAFT · NOT OFFICIAL', 'मस्यौदा · आधिकारिक होइन'), ENT_QUOTES, 'UTF-8') ?></strong>
            <span><?= htmlspecialchars(dp_t('Date', 'मिति'), ENT_QUOTES, 'UTF-8') ?>: <time id="reportLetterDate"></time></span>
          </div>
        </header>
        <div class="dp-report-letter-rule"></div>
        <pre id="reportOutput" class="dp-report-output" aria-live="polite"></pre>
        <footer class="dp-report-letter-footer">
          <span><?= htmlspecialchars(dp_t('Official contact reference', 'आधिकारिक सम्पर्क'), ENT_QUOTES, 'UTF-8') ?></span>
          <a href="https://cyberbureau.nepalpolice.gov.np/">cyberbureau.nepalpolice.gov.np</a>
          <a href="mailto:<?= htmlspecialchars((string) ($config['cyber_bureau_email'] ?? 'cyberbureau@nepalpolice.gov.np'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) ($config['cyber_bureau_email'] ?? 'cyberbureau@nepalpolice.gov.np'), ENT_QUOTES, 'UTF-8') ?></a>
        </footer>
      </div>
      <p class="dp-report-status" id="reportDraftStatus" aria-live="polite"></p>
      <div class="dp-actions dp-report-actions">
        <button class="dp-btn dp-btn-primary" type="button" id="copyReport" disabled><?= htmlspecialchars(dp_t('Copy letter', 'पत्र प्रतिलिपि गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
        <button class="dp-btn dp-btn-ghost" type="button" id="downloadReport" disabled><?= htmlspecialchars(dp_t('Download text copy', 'टेक्स्ट प्रतिलिपि डाउनलोड'), ENT_QUOTES, 'UTF-8') ?></button>
        <button class="dp-btn dp-btn-ghost" type="button" id="printReport" disabled><?= htmlspecialchars(dp_t('Print / save as PDF', 'प्रिन्ट / PDF का रूपमा सुरक्षित'), ENT_QUOTES, 'UTF-8') ?></button>
        <a class="dp-btn dp-btn-ghost" id="emailReport" href="#" aria-disabled="true" tabindex="-1"><?= htmlspecialchars(dp_t('Email Cyber Bureau', 'साइबर ब्युरोलाई इमेल'), ENT_QUOTES, 'UTF-8') ?></a>
      </div>
      <p class="dp-report-hint"><?= htmlspecialchars(dp_t('On iPhone, use Print / save as PDF, then Share > Save to Files. Email opens a draft with the Bureau address and applicant name in the subject; attach the saved PDF and press Send yourself. Nothing is sent automatically.', 'iPhone मा PDF बनाउन प्रिन्ट / PDF का रूपमा सुरक्षित छान्नुहोस्, त्यसपछि Share > Save to Files गर्नुहोस्। इमेलले ब्युरोको ठेगाना र उजुरीकर्ताको नाम विषयमा राखेर मस्यौदा खोल्छ; PDF संलग्न गरी आफैँ पठाउनुहोस्। कुनै इमेल स्वतः पठाइँदैन।'), ENT_QUOTES, 'UTF-8') ?></p>
      <aside class="dp-report-note">
        <strong><?= htmlspecialchars(dp_t('Important: this is your draft, not a government-issued letter.', 'महत्त्वपूर्ण: यो तपाईंको मस्यौदा हो, सरकारी निकायले जारी गरेको पत्र होइन।'), ENT_QUOTES, 'UTF-8') ?></strong>
        <p><?= htmlspecialchars(dp_t('Review and sign it yourself, attach original evidence separately, and confirm the Cyber Bureau’s current submission process through its official channels. Digital Prahari does not submit complaints.', 'आफैँ जाँचेर हस्ताक्षर गर्नुहोस्, मूल प्रमाण छुट्टै संलग्न गर्नुहोस् र साइबर ब्युरोको आधिकारिक माध्यमबाट हालको बुझाउने प्रक्रिया पुष्टि गर्नुहोस्। डिजिटल प्रहरीले उजुरी बुझाउँदैन।'), ENT_QUOTES, 'UTF-8') ?></p>
      </aside>
    </section>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
