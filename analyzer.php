<?php
$pageTitle = 'Scam & URL Analyzer — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('MESSAGE & LINK CHECK', 'सन्देश र लिङ्क जाँच'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Scam & URL Analyzer', 'स्क्याम र URL विश्लेषक'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Check suspicious messages and links for common warning signs. Results are indicators, not a guarantee.', 'शङ्कास्पद सन्देश र लिङ्कमा सामान्य चेतावनी संकेत जाँच्नुहोस्। नतिजा सङ्केत मात्र हुन्, ग्यारेन्टी होइनन्।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>

  <div class="dp-workspace-grid">
    <section class="dp-card dp-panel">
      <div class="dp-panel-title">
        <span class="dp-icon" aria-hidden="true">⌁</span>
        <div><h2><?= htmlspecialchars(dp_t('Inspect a message', 'सन्देश जाँच्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars(dp_t('The text is sent to this app server for pattern-based analysis, then discarded; it is not saved. No live threat-intelligence lookup is performed.', 'ढाँचा-आधारित विश्लेषणका लागि सन्देश यस एपको सर्भरमा पठाइन्छ र त्यसपछि हटाइन्छ; सुरक्षित गरिँदैन। प्रत्यक्ष खतरा-जानकारी खोजिँदैन।'), ENT_QUOTES, 'UTF-8') ?></p></div>
      </div>
      <div class="dp-stack">
        <label for="analyzerInput"><?= htmlspecialchars(dp_t('Suspicious message or link', 'शङ्कास्पद सन्देश वा लिङ्क'), ENT_QUOTES, 'UTF-8') ?></label>
        <textarea id="analyzerInput" rows="6" maxlength="12000" placeholder="<?= htmlspecialchars(dp_t('Example: Your wallet will be frozen. Verify your MPIN at https://esewa-login.example.com', 'उदाहरण: तपाईंको वालेट बन्द हुनेछ। यहाँ MPIN प्रमाणित गर्नुहोस्...'), ENT_QUOTES, 'UTF-8') ?>"></textarea>
        <div class="dp-row-between">
          <span class="dp-muted dp-small"><?= htmlspecialchars(dp_t('Do not paste real passwords or OTPs.', 'वास्तविक पासवर्ड वा OTP नराख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></span>
          <button class="dp-text-button" type="button" id="loadScamSample"><?= htmlspecialchars(dp_t('Load Nepal sample', 'नेपालको नमुना'), ENT_QUOTES, 'UTF-8') ?></button>
        </div>
        <label for="officialDomain"><?= htmlspecialchars(dp_t('Official website to compare', 'तुलना गर्ने आधिकारिक वेबसाइट'), ENT_QUOTES, 'UTF-8') ?></label>
        <input id="officialDomain" type="text" value="<?= htmlspecialchars((string) ($config['default_official_domain'] ?? 'esewa.com.np'), ENT_QUOTES, 'UTF-8') ?>" maxlength="253" autocomplete="url">
        <button class="dp-btn dp-btn-primary dp-btn-wide" type="button" id="analyzeMessage"><?= htmlspecialchars(dp_t('Analyze risk signals', 'जोखिम संकेत विश्लेषण गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
        <p class="dp-muted dp-small" id="analysisStatus" aria-live="polite"></p>
      </div>
      <div class="dp-upload-box">
        <strong><?= htmlspecialchars(dp_t('QR, payment slip, or screenshot', 'QR, भुक्तानी रसिद वा स्क्रिनसट'), ENT_QUOTES, 'UTF-8') ?></strong>
        <p><?= htmlspecialchars(dp_t('Choose an image up to 25 MB for a local SHA-256 fingerprint only. QR codes are not decoded, text is not read, and payments are not verified.', 'स्थानीय SHA-256 फिङ्गरप्रिन्टका लागि २५ MB सम्मको तस्बिर छान्नुहोस्। QR कोड पढिँदैन, अक्षर निकालिँदैन र भुक्तानी प्रमाणीकरण हुँदैन।'), ENT_QUOTES, 'UTF-8') ?></p>
        <label class="dp-btn dp-btn-ghost dp-file-label" for="slipFile"><?= htmlspecialchars(dp_t('Choose image', 'तस्बिर छान्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></label>
        <input class="dp-sr-only" type="file" id="slipFile" accept="image/*">
        <div class="dp-file-result dp-muted dp-small" id="slipFileResult" aria-live="polite"></div>
      </div>
    </section>

    <section class="dp-card dp-panel dp-results-panel">
      <div class="dp-panel-title">
        <span class="dp-icon dp-icon-purple" aria-hidden="true">◉</span>
        <div><h2><?= htmlspecialchars(dp_t('Threat signals', 'जोखिम सङ्केत'), ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars(dp_t('Pattern-based indicators; no live reputation check', 'ढाँचा-आधारित सङ्केत; प्रत्यक्ष प्रतिष्ठा जाँच होइन'), ENT_QUOTES, 'UTF-8') ?></p></div>
      </div>
      <div class="dp-risk-card" id="analysisResult" aria-live="polite">
        <span class="dp-risk dp-risk-low"><?= htmlspecialchars(dp_t('READY', 'तयार'), ENT_QUOTES, 'UTF-8') ?></span>
        <p><?= htmlspecialchars(dp_t('Analyze a message to see its risk indicators.', 'जोखिम सङ्केत हेर्न सन्देश विश्लेषण गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
      </div>
      <div class="dp-domain-card">
        <div class="dp-row-between"><h3><?= htmlspecialchars(dp_t('Domain comparison', 'डोमेन तुलना'), ENT_QUOTES, 'UTF-8') ?></h3><span class="dp-pill"><?= htmlspecialchars(dp_t('Compare before you tap', 'खोल्नुअघि तुलना'), ENT_QUOTES, 'UTF-8') ?></span></div>
        <div class="dp-domain-row dp-domain-reference"><span>↔</span><div><strong><?= htmlspecialchars(dp_t('Reference you entered', 'तपाईंले राख्नुभएको सन्दर्भ'), ENT_QUOTES, 'UTF-8') ?></strong><small id="officialDomainDisplay"><?= htmlspecialchars((string) ($config['default_official_domain'] ?? 'esewa.com.np'), ENT_QUOTES, 'UTF-8') ?></small></div></div>
        <p class="dp-domain-note"><?= htmlspecialchars(dp_t('.fr is France, .us is the United States, and .np is Nepal. .com and .xyz are generic endings. Similar names with different endings are different domains. Ending labels are format-based; no DNS, registration, or reputation lookup is performed. No ending proves a site is safe or fraudulent, and the reference you enter is not independently verified.', '.fr फ्रान्स, .us संयुक्त राज्य अमेरिका र .np नेपालका डोमेन अन्त्य हुन्। .com र .xyz सामान्य अन्त्य हुन्। फरक अन्त्य भएका उस्तै नामका डोमेन छुट्टाछुट्टै हुन्छन्। अन्त्यको वर्गीकरण ढाँचामा आधारित छ; DNS, दर्ता वा प्रतिष्ठा खोजी हुँदैन। कुनै अन्त्यले साइट सुरक्षित वा ठगी भएको प्रमाणित गर्दैन र तपाईंले राख्नुभएको सन्दर्भ स्वतन्त्र रूपमा जाँचिँदैन।'), ENT_QUOTES, 'UTF-8') ?></p>
        <div id="domainComparisons"><p class="dp-muted dp-small"><?= htmlspecialchars(dp_t('Suspicious domains found in the message will appear here.', 'सन्देशमा भेटिएका शङ्कास्पद डोमेन यहाँ देखिनेछन्।'), ENT_QUOTES, 'UTF-8') ?></p></div>
      </div>
      <div class="dp-alert dp-alert-warn"><strong><?= htmlspecialchars(dp_t('OTP & call guard', 'OTP र कल सुरक्षा'), ENT_QUOTES, 'UTF-8') ?></strong><p><?= htmlspecialchars(dp_t('Never share OTP/MPIN or install remote-access apps for a caller. Call the organization using the number in its official app.', 'OTP/MPIN नदिनुहोस् र फोन गर्ने व्यक्तिका लागि रिमोट पहुँच एप नहाल्नुहोस्। आधिकारिक एपमा भएको नम्बरमा आफैँ फोन गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p></div>
      <div class="dp-alert dp-alert-info"><strong><?= htmlspecialchars(dp_t('QR / slip safety', 'QR / रसिद सुरक्षा'), ENT_QUOTES, 'UTF-8') ?></strong><p><?= htmlspecialchars(dp_t('Confirm the merchant and amount inside your own official payment app. A screenshot or QR image alone cannot prove a payment.', 'आफ्नो आधिकारिक भुक्तानी एपमा व्यापारी र रकम पुष्टि गर्नुहोस्। स्क्रिनसट वा QR तस्बिरले मात्र भुक्तानी प्रमाणित गर्दैन।'), ENT_QUOTES, 'UTF-8') ?></p></div>
      <a class="dp-btn dp-btn-ghost dp-btn-wide" href="report.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(dp_t('Prepare a Cyber Bureau report', 'साइबर ब्युरो रिपोर्ट तयार गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?> <span aria-hidden="true">→</span></a>
    </section>
  </div>  
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
