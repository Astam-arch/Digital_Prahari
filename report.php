<?php
$pageTitle = 'Cyber Bureau Complaint Letter Draft — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container dp-report-page">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('Smart Report · COMPLAINT PREPARATION', 'स्क्यामसाथी · उजुरी तयारी'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Prepare a cyber incident complaint letter.', 'साइबर घटनाको उजुरी पत्र तयार गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Complete a local consistency check and review your report. Open a prefilled Gmail draft, or share multiple original evidence files through a compatible device email app. Digital Prahari cannot prove that fraud occurred or file a complaint for you.', 'स्थानीय रूपमा विवरण मिलान जाँच गरी रिपोर्ट समीक्षा गर्नुहोस्। Gmail मस्यौदा खोल्नुहोस् वा मिल्ने डिभाइस इमेल एपबाट धेरै मूल प्रमाण फाइल साझा गर्नुहोस्। डिजिटल प्रहरीले ठगी भएको प्रमाणित गर्न वा तपाईंको तर्फबाट उजुरी दर्ता गर्न सक्दैन।'), ENT_QUOTES, 'UTF-8') ?></p>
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
            <input id="applicantContact" type="text" maxlength="160" autocomplete="off" required>
          </div>
          <div>
            <label for="applicantLocation"><?= htmlspecialchars(dp_t('District / municipality (optional)', 'जिल्ला / नगरपालिका (वैकल्पिक)'), ENT_QUOTES, 'UTF-8') ?></label>
            <input id="applicantLocation" type="text" maxlength="120" autocomplete="address-level2">
          </div>
          <div>
            <label for="incidentDate"><?= htmlspecialchars(dp_t('Approximate incident date and time', 'घटनाको अनुमानित मिति र समय'), ENT_QUOTES, 'UTF-8') ?></label>
            <input id="incidentDate" type="datetime-local">
            <label class="dp-report-check"><input id="incidentDateUnknown" type="checkbox"> <span><?= htmlspecialchars(dp_t('I do not know the incident date or time', 'मलाई घटनाको मिति वा समय थाहा छैन'), ENT_QUOTES, 'UTF-8') ?></span></label>
          </div>
          <div>
            <label for="incidentType"><?= htmlspecialchars(dp_t('Incident type', 'घटनाको प्रकार'), ENT_QUOTES, 'UTF-8') ?></label>
            <select id="incidentType" required>
              <option value="" selected disabled><?= htmlspecialchars(dp_t('Choose an incident type', 'घटनाको प्रकार छान्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></option>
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
            <label for="incidentOutcome"><?= htmlspecialchars(dp_t('What happened to you?', 'तपाईंलाई के भयो?'), ENT_QUOTES, 'UTF-8') ?></label>
            <select id="incidentOutcome" required>
              <option value="" selected disabled><?= htmlspecialchars(dp_t('Choose the closest description', 'मिल्दो विवरण छान्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="financial_loss"><?= htmlspecialchars(dp_t('Money was lost or an unauthorized transaction occurred', 'पैसा हरायो वा अनधिकृत कारोबार भयो'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="account_access"><?= htmlspecialchars(dp_t('Someone accessed or took over my account', 'कसैले मेरो खातामा पहुँच पायो वा नियन्त्रण गर्‍यो'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="credentials_shared"><?= htmlspecialchars(dp_t('I shared a password, OTP, MPIN, or other sensitive code', 'मैले पासवर्ड, OTP, MPIN वा अन्य गोप्य कोड साझा गरेँ'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="direct_harm"><?= htmlspecialchars(dp_t('I experienced threats, harassment, blackmail, or other direct harm', 'मैले धम्की, दुर्व्यवहार, ब्ल्याकमेल वा अन्य प्रत्यक्ष हानि भोगेँ'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="contact_no_known_harm"><?= htmlspecialchars(dp_t('I responded to suspicious contact, but know of no loss or direct harm', 'मैले शङ्कास्पद सम्पर्कमा प्रतिक्रिया दिएँ, तर क्षति वा प्रत्यक्ष हानि थाहा छैन'), ENT_QUOTES, 'UTF-8') ?></option>
              <option value="suspicious_only"><?= htmlspecialchars(dp_t('I only received a suspicious message and did not interact', 'मैले शङ्कास्पद सन्देश मात्र पाएँ र कुनै प्रतिक्रिया दिइनँ'), ENT_QUOTES, 'UTF-8') ?></option>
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
        <textarea id="incidentNarrative" rows="5" minlength="40" maxlength="3000" required placeholder="<?= htmlspecialchars(dp_t('Include how contact was made, what was requested, and what happened next. Use dates and amounts where known.', 'कसरी सम्पर्क भयो, के अनुरोध गरियो र त्यसपछि के भयो लेख्नुहोस्। थाहा भए मिति र रकम पनि राख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?>"></textarea>
        <p class="dp-report-hint"><?= htmlspecialchars(dp_t('Never include passwords, OTPs, MPINs, full card/account numbers, or recovery codes.', 'पासवर्ड, OTP, MPIN, पूरै कार्ड/खाता नम्बर वा रिकभरी कोड नराख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
        <label for="actionsTaken"><?= htmlspecialchars(dp_t('Steps already taken (optional)', 'पहिले नै चालिएका कदम (वैकल्पिक)'), ENT_QUOTES, 'UTF-8') ?></label>
        <textarea id="actionsTaken" rows="3" maxlength="1200" placeholder="<?= htmlspecialchars(dp_t('For example, contacted your bank or wallet provider, blocked a card, or secured an account.', 'उदाहरण: बैंक वा वालेट प्रदायकलाई सम्पर्क, कार्ड रोक्का वा खाता सुरक्षित।'), ENT_QUOTES, 'UTF-8') ?>"></textarea>
        <label for="evidenceFiles"><?= htmlspecialchars(dp_t('Evidence and signature files (optional)', 'प्रमाण र हस्ताक्षर फाइल (वैकल्पिक)'), ENT_QUOTES, 'UTF-8') ?></label>
        <input id="evidenceFiles" type="file" multiple>
        <div id="evidenceHashes" class="dp-hash-list" aria-live="polite"></div>
        <p class="dp-report-hint"><?= htmlspecialchars(dp_t('Choose up to 10 files (10 MB each; 25 MB total), including photos, screenshots, PDFs, or a signature. Files stay in this browser; SHA-256 fingerprints are calculated locally.', '१० वटासम्म फाइल (प्रत्येक १० MB; जम्मा २५ MB) छान्नुहोस्। फोटो, स्क्रिनसट, PDF वा हस्ताक्षर समावेश गर्न सकिन्छ। फाइल यही ब्राउजरमा रहन्छ; SHA-256 फिङ्गरप्रिन्ट स्थानीय रूपमा बनाइन्छ।'), ENT_QUOTES, 'UTF-8') ?></p>
        <label for="signatureEvidence"><?= htmlspecialchars(dp_t('Use an uploaded image as your signature in the letter (optional)', 'पत्रमा हस्ताक्षरका रूपमा अपलोड गरिएको तस्बिर प्रयोग गर्नुहोस् (वैकल्पिक)'), ENT_QUOTES, 'UTF-8') ?></label>
        <select id="signatureEvidence" disabled>
          <option value=""><?= htmlspecialchars(dp_t('No signature image selected', 'हस्ताक्षरको तस्बिर छानिएको छैन'), ENT_QUOTES, 'UTF-8') ?></option>
        </select>
        <p id="signatureStatus" class="dp-report-hint" aria-live="polite"></p>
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
      <section class="dp-report-review" id="reportReview" aria-labelledby="reportReviewTitle" hidden>
        <h3 id="reportReviewTitle"><?= htmlspecialchars(dp_t('Local report screening', 'स्थानीय रिपोर्ट जाँच'), ENT_QUOTES, 'UTF-8') ?></h3>
        <p id="reportVerificationStatus" class="dp-report-verification-status" role="status" aria-live="polite"></p>
        <ul id="reportVerificationChecks" class="dp-report-verification-checks"></ul>
        <label class="dp-report-check"><input id="reportAccuracyConfirm" type="checkbox"> <span><?= htmlspecialchars(dp_t('I reviewed the report and confirm it is accurate to the best of my knowledge.', 'मैले रिपोर्ट समीक्षा गरेँ र मेरो जानकारीअनुसार सही भएको पुष्टि गर्छु।'), ENT_QUOTES, 'UTF-8') ?></span></label>
        <label class="dp-report-check"><input id="reportEmailConsent" type="checkbox"> <span><?= htmlspecialchars(dp_t('I understand Digital Prahari cannot verify that fraud occurred. Gmail receives report details when opened, but I must attach files manually; the share sheet passes selected files to the app I choose. Nothing reaches the Cyber Bureau until I press Send.', 'डिजिटल प्रहरीले ठगी भएको प्रमाणित गर्न सक्दैन भन्ने कुरा म बुझ्छु। Gmail खोल्दा रिपोर्ट विवरण जान्छ तर फाइल आफैँ संलग्न गर्नुपर्छ; Share ले छानिएका फाइल मैले रोजेको एपमा दिन्छ। मैले Send नथिचेसम्म साइबर ब्युरोलाई केही पुग्दैन।'), ENT_QUOTES, 'UTF-8') ?></span></label>
      </section>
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
        <button class="dp-btn dp-btn-ghost" type="button" id="shareEvidenceEmail" disabled><?= htmlspecialchars(dp_t('Share report + evidence', 'रिपोर्ट + प्रमाण साझा गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
        <a class="dp-btn dp-btn-ghost" id="emailReport" aria-disabled="true" tabindex="-1" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars(dp_t('Open Gmail draft', 'Gmail मस्यौदा खोल्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></a>
      </div>
      <p class="dp-report-hint"><?= htmlspecialchars(dp_t('On supported phones and browsers, “Share report + evidence” opens the device share sheet with the selected original files and report text; choose Mail/Gmail and confirm the Cyber Bureau address. The Gmail draft button pre-fills recipient, subject, and report, but browsers do not let websites attach local files to Gmail drafts—attach them manually. Review everything and press Send yourself. Nothing is sent automatically.', 'समर्थित फोन र ब्राउजरमा “रिपोर्ट + प्रमाण साझा गर्नुहोस्” ले छानिएका मूल फाइल र रिपोर्ट विवरणसहित डिभाइसको Share खुलाउँछ; Mail/Gmail छानेर साइबर ब्युरोको ठेगाना पुष्टि गर्नुहोस्। Gmail मस्यौदा बटनले प्राप्तकर्ता, विषय र रिपोर्ट भर्छ, तर ब्राउजरले वेबसाइटबाट Gmail मा स्थानीय फाइल संलग्न गर्न दिँदैन—ती आफैँ संलग्न गर्नुहोस्। सबै जाँचेर आफैँ Send थिच्नुहोस्। कुनै कुरा स्वतः पठाइँदैन।'), ENT_QUOTES, 'UTF-8') ?></p>
      <aside class="dp-report-note">
        <strong><?= htmlspecialchars(dp_t('Important: this is your draft, not a government-issued letter.', 'महत्त्वपूर्ण: यो तपाईंको मस्यौदा हो, सरकारी निकायले जारी गरेको पत्र होइन।'), ENT_QUOTES, 'UTF-8') ?></strong>
        <p><?= htmlspecialchars(dp_t('Local checks only assess completeness and basic consistency; they cannot verify identity, evidence authenticity, or whether fraud truly occurred. The Cyber Bureau decides how to assess and process a report. Digital Prahari does not submit complaints.', 'स्थानीय जाँचले विवरणको पूर्णता र सामान्य मिलान मात्र हेर्छ; पहिचान, प्रमाणको वास्तविकता वा साँच्चै ठगी भएको पुष्टि गर्न सक्दैन। रिपोर्ट कसरी जाँच्ने र प्रक्रिया गर्ने भन्ने निर्णय साइबर ब्युरोले गर्छ। डिजिटल प्रहरीले उजुरी बुझाउँदैन।'), ENT_QUOTES, 'UTF-8') ?></p>
      </aside>
    </section>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
