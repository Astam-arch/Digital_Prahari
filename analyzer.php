<?php
require_once __DIR__ . '/includes/csrf.php';
$pageTitle = 'Scam & URL Analyzer — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('MESSAGE & LINK CHECK', 'सन्देश र लिङ्क जाँच'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Scam & URL Analyzer', 'स्क्याम र URL विश्लेषक'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Check suspicious messages and links for common warning signs. Known domains for WhatsApp, Facebook, Instagram, Snapchat, Messenger, TikTok, Telegram, Viber, X, YouTube, LinkedIn, and Discord are recognized, but a match does not prove a link or its content is safe.', 'शङ्कास्पद सन्देश र लिङ्कमा सामान्य चेतावनी संकेत जाँच्नुहोस्। WhatsApp, Facebook, Instagram, Snapchat, Messenger, TikTok, Telegram, Viber, X, YouTube, LinkedIn र Discord का ज्ञात डोमेन पहिचान गरिन्छन्, तर डोमेन मिल्दैमा लिङ्क वा यसको सामग्री सुरक्षित भएको प्रमाण हुँदैन।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>

  <div class="dp-workspace-grid">
    <section class="dp-card dp-panel">
      <div class="dp-panel-title">
        <span class="dp-icon" aria-hidden="true">⌁</span>
        <div><h2><?= htmlspecialchars(dp_t('Inspect a message', 'सन्देश जाँच्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars(dp_t('Your message is analyzed and discarded, not stored. For supported URLs, up to four full URL paths and query parameters are sent in HEAD requests to those hosts, which may log them; HTTP requests expose them unencrypted. Your message text is not sent to those sites. Page contents are not downloaded, and redirects are not followed.', 'तपाईंको सन्देश विश्लेषणपछि हटाइन्छ, सुरक्षित गरिँदैन। समर्थित URL का बढीमा चार पूरा पथ र query प्यारामिटर सम्बन्धित होस्टलाई HEAD अनुरोधमा पठाइन्छ, जुन त्यहाँ लग हुन सक्छ; HTTP अनुरोधमा ती इन्क्रिप्टेड हुँदैनन्। तपाईंको सन्देशको पाठ ती साइटमा पठाइँदैन। पृष्ठ सामग्री डाउनलोड गरिँदैन र रिडाइरेक्ट पछ्याइँदैन।'), ENT_QUOTES, 'UTF-8') ?></p></div>
      </div>
      <div class="dp-stack">
        <label for="analyzerInput"><?= htmlspecialchars(dp_t('Suspicious message or link', 'शङ्कास्पद सन्देश वा लिङ्क'), ENT_QUOTES, 'UTF-8') ?></label>
        <textarea id="analyzerInput" rows="6" maxlength="12000" placeholder="<?= htmlspecialchars(dp_t('Example: https://example.com', 'उदाहरण: https://example.com'), ENT_QUOTES, 'UTF-8') ?>"></textarea>
        <div class="dp-analyzer-input-meta">
          <span class="dp-muted dp-small"><?= htmlspecialchars(dp_t('Do not paste passwords, OTPs, or private links containing access tokens.', 'पासवर्ड, OTP वा पहुँच टोकन भएका निजी लिङ्क नराख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></span>
          <span class="dp-analyzer-char-count" id="analyzerCharacterCount" aria-live="polite">0 / 12,000 bytes</span>
        </div>
        <div class="dp-analyzer-secondary-actions">
          <button class="dp-btn dp-btn-ghost" type="button" id="loadScamSample"><?= htmlspecialchars(dp_t('Load Nepal sample', 'नेपालको नमुना'), ENT_QUOTES, 'UTF-8') ?></button>
          <button class="dp-btn dp-btn-ghost" type="button" id="clearAnalysisInput"><?= htmlspecialchars(dp_t('Clear input', 'इनपुट हटाउनुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
        </div>
        <button class="dp-btn dp-btn-primary dp-btn-wide" type="button" id="analyzeMessage" data-csrf-token="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(dp_t('Analyze risk signals', 'जोखिम संकेत विश्लेषण गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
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
        <div><h2><?= htmlspecialchars(dp_t('Threat signals', 'जोखिम सङ्केत'), ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars(dp_t('Message patterns and passive DNS, TLS, security-header, and observed-cookie checks; no phishing database or exploit testing', 'सन्देश ढाँचा र निष्क्रिय DNS, TLS, सुरक्षा-हेडर तथा देखिएका कुकी जाँच; फिसिङ डाटाबेस वा एक्सप्लोइट परीक्षण होइन'), ENT_QUOTES, 'UTF-8') ?></p></div>
      </div>
      <div class="dp-risk-card" id="analysisResult" aria-live="polite">
        <span class="dp-risk dp-risk-low"><?= htmlspecialchars(dp_t('READY', 'तयार'), ENT_QUOTES, 'UTF-8') ?></span>
        <p><?= htmlspecialchars(dp_t('Analyze a message to see its risk indicators.', 'जोखिम सङ्केत हेर्न सन्देश विश्लेषण गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
      </div>
      <div class="dp-analyzer-result-actions">
        <button class="dp-btn dp-btn-ghost" type="button" id="copyAnalysisSummary" hidden title="<?= htmlspecialchars(dp_t('Copies risk signals and hostnames only; excludes your message and URL paths or query parameters.', 'जोखिम सङ्केत र होस्टनाम मात्र प्रतिलिपि गर्छ; सन्देश र URL पथ वा query प्यारामिटर समावेश हुँदैन।'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(dp_t('Copy safe summary', 'सुरक्षित सारांश प्रतिलिपि'), ENT_QUOTES, 'UTF-8') ?></button>
        <span class="dp-muted dp-small" id="analysisActionStatus" aria-live="polite"></span>
      </div>
      <div class="dp-domain-card">
        <div class="dp-row-between"><h3><?= htmlspecialchars(dp_t('Live website checks', 'प्रत्यक्ष वेबसाइट जाँच'), ENT_QUOTES, 'UTF-8') ?></h3><span class="dp-pill"><?= htmlspecialchars(dp_t('DNS + TLS + headers', 'DNS + TLS + हेडर'), ENT_QUOTES, 'UTF-8') ?></span></div>
        <p class="dp-domain-note"><?= htmlspecialchars(dp_t('The first four unique supported URL endpoints receive a public DNS check and one HEAD request to the submitted path and query. HTTPS responses are TLS-verified; HTTP path and query data are sent unencrypted. Avoid URLs containing passwords or access tokens. Only selected HTTPS response headers are inspected; cookie values are never displayed or stored. Redirects are not followed and page content is not downloaded. A 404/410 means that URL path was not found at check time, not that the whole host does not exist. No phishing reputation database or exploit tests are used, so this cannot certify a site as safe.', 'पहिला चार फरक समर्थित URL endpoint को सार्वजनिक DNS जाँच र दिइएको पथ तथा query मा एउटा HEAD अनुरोध गरिन्छ। HTTPS प्रतिक्रिया TLS बाट प्रमाणीकरण हुन्छ; HTTP पथ र query इन्क्रिप्ट नगरिई पठाइन्छ। पासवर्ड वा पहुँच टोकन भएका URL नदिनुहोस्। HTTPS का छानिएका प्रतिक्रिया हेडर मात्र जाँचिन्छन्; कुकीका मान देखाइँदैन वा सुरक्षित गरिँदैन। रिडाइरेक्ट पछ्याइँदैन र पृष्ठ सामग्री डाउनलोड गरिँदैन। 404/410 ले जाँचको समयमा त्यो URL पथ भेटिएन भन्ने जनाउँछ, पूरै होस्ट छैन भन्ने होइन। फिसिङ प्रतिष्ठा डाटाबेस वा एक्सप्लोइट परीक्षण प्रयोग हुँदैन, त्यसैले साइट सुरक्षित छ भनी प्रमाणित गर्न सकिँदैन।'), ENT_QUOTES, 'UTF-8') ?></p>
        <div id="domainComparisons"><p class="dp-muted dp-small"><?= htmlspecialchars(dp_t('Domains found in the message will be checked online after analysis.', 'विश्लेषणपछि सन्देशमा भेटिएका डोमेन अनलाइन जाँचिनेछन्।'), ENT_QUOTES, 'UTF-8') ?></p></div>
      </div>
      <div class="dp-alert dp-alert-warn"><strong><?= htmlspecialchars(dp_t('OTP & call guard', 'OTP र कल सुरक्षा'), ENT_QUOTES, 'UTF-8') ?></strong><p><?= htmlspecialchars(dp_t('Never share OTP/MPIN or install remote-access apps for a caller. Call the organization using the number in its official app.', 'OTP/MPIN नदिनुहोस् र फोन गर्ने व्यक्तिका लागि रिमोट पहुँच एप नहाल्नुहोस्। आधिकारिक एपमा भएको नम्बरमा आफैँ फोन गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p></div>
      <div class="dp-alert dp-alert-info"><strong><?= htmlspecialchars(dp_t('QR / slip safety', 'QR / रसिद सुरक्षा'), ENT_QUOTES, 'UTF-8') ?></strong><p><?= htmlspecialchars(dp_t('Confirm the merchant and amount inside your own official payment app. A screenshot or QR image alone cannot prove a payment.', 'आफ्नो आधिकारिक भुक्तानी एपमा व्यापारी र रकम पुष्टि गर्नुहोस्। स्क्रिनसट वा QR तस्बिरले मात्र भुक्तानी प्रमाणित गर्दैन।'), ENT_QUOTES, 'UTF-8') ?></p></div>
      <a class="dp-btn dp-btn-ghost dp-btn-wide" href="report.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(dp_t('Prepare a Cyber Bureau report', 'साइबर ब्युरो रिपोर्ट तयार गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?> <span aria-hidden="true">→</span></a>
    </section>
  </div>  
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
