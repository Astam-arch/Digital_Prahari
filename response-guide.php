<?php
$pageTitle = 'Scam First Aid — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container dp-first-aid-page">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('PRACTICAL INCIDENT RESPONSE', 'घटनामा व्यावहारिक प्रतिक्रिया'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Analysis Of Flaws', 'स्क्याम प्राथमिक सहायता'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Choose what happened and get an action checklist in priority order. It runs in this browser only: no incident details are requested, saved, or sent. This is practical guidance, not an investigation or a guarantee.', 'के भयो छानेर प्राथमिकताक्रममा कार्यसूची पाउनुहोस्। यो यस ब्राउजरमै चल्छ: घटनाका विवरण मागिँदैन, सुरक्षित गरिँदैन वा पठाइँदैन। यो व्यावहारिक मार्गदर्शन हो, अनुसन्धान वा ग्यारेन्टी होइन।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>

  <div class="dp-alert dp-alert-warn dp-first-aid-emergency">
    <strong><?= htmlspecialchars(dp_t('Are you in immediate physical danger?', 'के तपाईं तत्काल शारीरिक खतरामा हुनुहुन्छ?'), ENT_QUOTES, 'UTF-8') ?></strong>
    <p><?= htmlspecialchars(dp_t('Move to a safer place and contact local emergency services or Nepal Police directly. Do not wait for this website if someone is at immediate risk.', 'सुरक्षित ठाउँमा जानुहोस् र स्थानीय आपतकालीन सेवा वा नेपाल प्रहरीलाई सिधै सम्पर्क गर्नुहोस्। कसैलाई तत्काल जोखिम छ भने यो वेबसाइटको प्रतीक्षा नगर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>

  <div class="dp-first-aid-layout">
    <section class="dp-card dp-panel">
      <div class="dp-panel-title">
        <span class="dp-icon" aria-hidden="true">!</span>
        <div>
          <h2><?= htmlspecialchars(dp_t('What happened?', 'के भयो?'), ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars(dp_t('Select every situation that applies. Do not enter names, account numbers, passwords, or OTPs.', 'लागू हुने सबै अवस्था छान्नुहोस्। नाम, खाता नम्बर, पासवर्ड वा OTP नलेख्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
      <fieldset class="dp-first-aid-options">
        <legend><?= htmlspecialchars(dp_t('Select one or more', 'एक वा बढी छान्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></legend>
        <label class="dp-wifi-option"><input type="checkbox" name="incident" value="message"><span><strong><?= htmlspecialchars(dp_t('I received or clicked a suspicious message or link', 'मैले शङ्कास्पद सन्देश वा लिङ्क पाएँ वा खोलेँ'), ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars(dp_t('No known money loss or account takeover', 'पैसा हराएको वा खाता कब्जा भएको थाहा छैन'), ENT_QUOTES, 'UTF-8') ?></small></span></label>
        <label class="dp-wifi-option"><input type="checkbox" name="incident" value="credentials"><span><strong><?= htmlspecialchars(dp_t('I shared a password, OTP, MPIN, or identity document', 'मैले पासवर्ड, OTP, MPIN वा परिचयपत्र साझा गरेँ'), ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars(dp_t('Act quickly to protect affected accounts and services', 'सम्बन्धित खाता र सेवा जोगाउन छिटो कदम चाल्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></small></span></label>
        <label class="dp-wifi-option"><input type="checkbox" name="incident" value="money"><span><strong><?= htmlspecialchars(dp_t('Money was transferred or an unknown transaction appeared', 'पैसा पठाइयो वा अपरिचित कारोबार देखियो'), ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars(dp_t('Contact your bank or wallet provider immediately', 'आफ्नो बैंक वा वालेट प्रदायकलाई तुरुन्त सम्पर्क गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></small></span></label>
        <label class="dp-wifi-option"><input type="checkbox" name="incident" value="account"><span><strong><?= htmlspecialchars(dp_t('I lost access to an account or someone else controls it', 'मैले खाताको पहुँच गुमाएँ वा अरू कसैले नियन्त्रण गरिरहेको छ'), ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars(dp_t('Use only the service’s official recovery route', 'सेवाको आधिकारिक पुनःप्राप्ति माध्यम मात्र प्रयोग गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></small></span></label>
        <label class="dp-wifi-option"><input type="checkbox" name="incident" value="remote"><span><strong><?= htmlspecialchars(dp_t('I installed remote-access software or shared my screen', 'मैले रिमोट पहुँच सफ्टवेयर स्थापना गरेँ वा स्क्रिन साझा गरेँ'), ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars(dp_t('Use a different trusted device to secure accounts', 'खाता सुरक्षित गर्न अर्को विश्वासिलो उपकरण प्रयोग गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></small></span></label>
        <label class="dp-wifi-option"><input type="checkbox" name="incident" value="threat"><span><strong><?= htmlspecialchars(dp_t('I received threats, blackmail, or online harassment', 'मैले धम्की, ब्ल्याकमेल वा अनलाइन दुर्व्यवहार पाएँ'), ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars(dp_t('Keep original evidence and prioritize personal safety', 'मूल प्रमाण सुरक्षित राख्नुहोस् र व्यक्तिगत सुरक्षालाई प्राथमिकता दिनुहोस्'), ENT_QUOTES, 'UTF-8') ?></small></span></label>
      </fieldset>
      <button class="dp-btn dp-btn-primary dp-btn-wide dp-result-spaced" id="createFirstAidPlan" type="button"><?= htmlspecialchars(dp_t('Build my action checklist', 'मेरो कार्यसूची बनाउनुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
      <p class="dp-first-aid-status" id="firstAidStatus" aria-live="polite"></p>
    </section>

    <section class="dp-card dp-panel dp-first-aid-results" id="firstAidResults" aria-live="polite" hidden>
      <div class="dp-panel-title">
        <span class="dp-icon dp-icon-purple" aria-hidden="true">✓</span>
        <div>
          <h2><?= htmlspecialchars(dp_t('Your next steps', 'तपाईंका अर्को कदम'), ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars(dp_t('Work from the top down. Tick off steps as you complete them.', 'माथिबाट क्रमशः अघि बढ्नुहोस्। पूरा भएका कदममा चिन्ह लगाउनुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
      <div class="dp-first-aid-plan" id="firstAidPlan"></div>
      <p class="dp-first-aid-progress" id="firstAidProgress" role="status"></p>
      <div class="dp-actions dp-first-aid-actions">
        <button class="dp-btn dp-btn-primary" id="printFirstAidPlan" type="button"><?= htmlspecialchars(dp_t('Print / save checklist', 'कार्यसूची प्रिन्ट / सुरक्षित गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
        <a class="dp-btn dp-btn-ghost" href="report.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(dp_t('Prepare a report draft', 'रिपोर्ट मस्यौदा तयार गर्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></a>
        <a class="dp-btn dp-btn-ghost" href="analyzer.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(dp_t('Check a suspicious message', 'शङ्कास्पद सन्देश जाँच्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></a>
      </div>
      <p class="dp-first-aid-disclaimer"><?= htmlspecialchars(dp_t('This checklist is generated on your device and disappears when you leave or reload the page. It does not contact a bank, recover an account, submit a report, or verify evidence.', 'यो कार्यसूची तपाईंको उपकरणमै तयार हुन्छ र पृष्ठ छोड्दा वा पुनः लोड गर्दा हट्छ। यसले बैंकलाई सम्पर्क, खाता पुनःप्राप्ति, रिपोर्ट दर्ता वा प्रमाण प्रमाणीकरण गर्दैन।'), ENT_QUOTES, 'UTF-8') ?></p>
    </section>
  </div>

  <section class="dp-card dp-panel dp-password-card dp-result-spaced" id="password-checker">
    <div class="dp-panel-title">
      <span class="dp-icon dp-icon-purple" aria-hidden="true">⌁</span>
      <div>
        <h2><?= htmlspecialchars(dp_t('Password strength check', 'पासवर्डको बल जाँच'), ENT_QUOTES, 'UTF-8') ?></h2>
        <p><?= htmlspecialchars(dp_t('Get a private, on-device estimate. Your password is never sent or saved.', 'निजी अनुमान यसै उपकरणमा पाउनुहोस्। तपाईंको पासवर्ड पठाइँदैन वा सुरक्षित गरिँदैन।'), ENT_QUOTES, 'UTF-8') ?></p>
      </div>
    </div>
    <div class="dp-stack">
      <label for="passwordStrengthInput"><?= htmlspecialchars(dp_t('Enter a password to check', 'जाँच्न पासवर्ड लेख्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></label>
      <div class="dp-password-input-wrap">
        <input id="passwordStrengthInput" type="password" maxlength="256" autocomplete="off" autocapitalize="off" spellcheck="false" aria-describedby="passwordPrivacy">
        <button class="dp-btn dp-btn-ghost dp-password-visibility" id="passwordVisibilityToggle" type="button" aria-controls="passwordStrengthInput" aria-pressed="false" aria-label="<?= htmlspecialchars(dp_t('Show password', 'पासवर्ड देखाउनुहोस्'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(dp_t('Show', 'देखाउनुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
      </div>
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
