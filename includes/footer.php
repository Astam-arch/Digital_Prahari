<?php
$cyberBureauPhone = (string) ($config['cyber_bureau_phone'] ?? '01-5319044');
$cyberBureauExtensions = (string) ($config['cyber_bureau_extensions'] ?? 'Ext. 108 Fraud / 112 Fake ID');
$dutyMobile = (string) ($config['duty_mobile'] ?? '+977 9851286770');
$cyberBureauEmail = (string) ($config['cyber_bureau_email'] ?? 'cyberbureau@nepalpolice.gov.np');
?>
<footer class="dp-footer">
  <div class="dp-container">
    <section class="dp-footer-card" aria-labelledby="dpFooterTitle">
      <div class="dp-footer-heading">
        <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('OFFICIAL CONTACT REFERENCE', 'आधिकारिक सम्पर्क जानकारी'), ENT_QUOTES, 'UTF-8') ?></span>
        <div class="dp-footer-intro">
          <h2 id="dpFooterTitle"><?= htmlspecialchars(dp_t('Nepal Police Cyber Bureau', 'नेपाल प्रहरी साइबर ब्युरो'), ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars(dp_t('Contact the Bureau directly to confirm current contact details and reporting steps.', 'हालको सम्पर्क विवरण र रिपोर्ट प्रक्रियाका लागि ब्युरोसँग सिधै पुष्टि गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
      <div class="dp-footer-contacts">
        <a class="dp-footer-contact" href="tel:015319044">
          <span><?= htmlspecialchars(dp_t('Telephone', 'टेलिफोन'), ENT_QUOTES, 'UTF-8') ?></span>
          <strong><?= htmlspecialchars($cyberBureauPhone, ENT_QUOTES, 'UTF-8') ?></strong>
          <small><?= htmlspecialchars($cyberBureauExtensions, ENT_QUOTES, 'UTF-8') ?></small>
        </a>
        <a class="dp-footer-contact" href="tel:+9779851286770">
          <span><?= htmlspecialchars(dp_t('Duty mobile', 'ड्युटी मोबाइल'), ENT_QUOTES, 'UTF-8') ?></span>
          <strong><?= htmlspecialchars($dutyMobile, ENT_QUOTES, 'UTF-8') ?></strong>
        </a>
        <a class="dp-footer-contact" href="mailto:<?= htmlspecialchars($cyberBureauEmail, ENT_QUOTES, 'UTF-8') ?>">
          <span><?= htmlspecialchars(dp_t('Email', 'इमेल'), ENT_QUOTES, 'UTF-8') ?></span>
          <strong><?= htmlspecialchars($cyberBureauEmail, ENT_QUOTES, 'UTF-8') ?></strong>
        </a>
      </div>
      <p class="dp-footer-note"><?= htmlspecialchars(dp_t('Digital Prahari flags possible impersonation and organizes evidence. It does not verify legal account ownership or file complaints automatically.', 'Digital Prahari ले सम्भावित प्रतिरूपणका सङ्केत देखाउँछ र प्रमाण मिलाउँछ। यसले कानुनी स्वामित्व प्रमाणित गर्दैन वा उजुरी स्वतः दर्ता गर्दैन।'), ENT_QUOTES, 'UTF-8') ?></p>
    </section>
  </div>
</footer>
</main>
</body>
</html>

