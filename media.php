<?php
$pageTitle = 'Media Evidence Triage — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container dp-narrow">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('MEDIA EVIDENCE REVIEW', 'मिडिया प्रमाण समीक्षा'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Media evidence triage', 'मिडिया प्रमाण प्रारम्भिक जाँच'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Inspect supported images, audio, and video locally. No AI/deepfake model runs here; a file fingerprint and metadata cannot prove whether media is genuine.', 'समर्थित तस्बिर, अडियो र भिडियो यसै उपकरणमा जाँच्नुहोस्। यहाँ AI/deepfake मोडेल चल्दैन; फाइल फिङ्गरप्रिन्ट र मेटाडेटाले मिडिया वास्तविक हो कि होइन प्रमाणित गर्दैन।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <div class="dp-workspace-grid">
    <section class="dp-card dp-panel">
      <div class="dp-panel-title"><span class="dp-icon dp-icon-purple" aria-hidden="true">◈</span><div><h2><?= htmlspecialchars(dp_t('Inspect media privately', 'मिडिया निजी रूपमा जाँच्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars(dp_t('The selected file stays in this browser.', 'छानिएको फाइल यस ब्राउजरमै रहन्छ।'), ENT_QUOTES, 'UTF-8') ?></p></div></div>
      <label class="dp-dropzone" for="mediaFile">
        <span class="dp-drop-icon" aria-hidden="true">↑</span>
        <strong><?= htmlspecialchars(dp_t('Choose image, audio, or video', 'तस्बिर, अडियो वा भिडियो छान्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></strong>
        <small><?= htmlspecialchars(dp_t('Up to 50 MB · no file is sent to the server', '५० MB सम्म · फाइल सर्भरमा पठाइँदैन'), ENT_QUOTES, 'UTF-8') ?></small>
      </label>
      <input class="dp-sr-only" type="file" id="mediaFile" accept="image/*,audio/*,video/*">
      <div id="mediaPreview" class="dp-media-preview" aria-live="polite"></div>
      <div class="dp-alert dp-alert-info"><strong><?= htmlspecialchars(dp_t('Triage limitation', 'प्रारम्भिक जाँचको सीमा'), ENT_QUOTES, 'UTF-8') ?></strong><p><?= htmlspecialchars(dp_t('This prototype reviews file type and basic metadata only. It does not use an AI/deepfake detector and must not be used to identify a person or decide authenticity.', 'यो प्रोटोटाइपले फाइल प्रकार र आधारभूत मेटाडेटा मात्र हेर्छ। यसले AI/deepfake पहिचान प्रयोग गर्दैन र व्यक्ति चिन्ने वा वास्तविकता निर्णय गर्ने काममा प्रयोग गर्नु हुँदैन।'), ENT_QUOTES, 'UTF-8') ?></p></div>
    </section>
    <section class="dp-card dp-panel">
      <div class="dp-panel-title"><span class="dp-icon" aria-hidden="true">⌖</span><div><h2><?= htmlspecialchars(dp_t('Review checklist', 'समीक्षा सूची'), ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars(dp_t('Practical checks before sharing or reporting media', 'मिडिया साझा वा रिपोर्ट गर्नुअघि उपयोगी जाँच'), ENT_QUOTES, 'UTF-8') ?></p></div></div>
      <div id="mediaTriageResult" class="dp-risk-card" aria-live="polite">
        <span class="dp-risk dp-risk-low"><?= htmlspecialchars(dp_t('WAITING FOR FILE', 'फाइल पर्खँदै'), ENT_QUOTES, 'UTF-8') ?></span>
        <p><?= htmlspecialchars(dp_t('Select a media file to read its basic properties and calculate a local SHA-256 hash.', 'आधारभूत विवरण र स्थानीय SHA-256 ह्यासका लागि मिडिया फाइल छान्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></p>
      </div>
      <ul class="dp-media-checks">
        <li><?= htmlspecialchars(dp_t('Check the original source and date with the person who shared it.', 'साझा गर्ने व्यक्तिसँग मूल स्रोत र मिति पुष्टि गर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li>
        <li><?= htmlspecialchars(dp_t('Search for the same claim through trusted news or official channels.', 'विश्वसनीय समाचार वा आधिकारिक माध्यममा उही दाबी खोज्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li>
        <li><?= htmlspecialchars(dp_t('Keep the original file; avoid re-saving or editing evidence.', 'मूल फाइल राख्नुहोस्; प्रमाण पुनः सेभ वा सम्पादन नगर्नुहोस्।'), ENT_QUOTES, 'UTF-8') ?></li>
        <li><?= htmlspecialchars(dp_t('A SHA-256 hash helps identify a file later; it does not establish authenticity.', 'SHA-256 ह्यासले पछि फाइल पहिचान गर्न मद्दत गर्छ; वास्तविकता प्रमाणित गर्दैन।'), ENT_QUOTES, 'UTF-8') ?></li>
      </ul>
      <a class="dp-btn dp-btn-ghost dp-btn-wide" href="report.php?lang=<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(dp_t('Add evidence to a report draft', 'रिपोर्ट मस्यौदामा प्रमाण थप्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></a>
    </section>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
