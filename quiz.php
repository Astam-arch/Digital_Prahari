<?php
$pageTitle = 'Safety Quiz — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container dp-narrow">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('PRACTICE BEFORE A REAL ALERT', 'वास्तविक सूचनाअघि अभ्यास'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Digital safety quiz', 'डिजिटल सुरक्षा क्विज'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Try practical scenarios about fake KYC calls, suspicious links, and payment slips. Your answers stay in this browser.', 'नक्कली KYC कल, शङ्कास्पद लिङ्क र भुक्तानी रसिदका व्यावहारिक परिदृश्य अभ्यास गर्नुहोस्। तपाईंका उत्तर यस ब्राउजरमै रहन्छन्।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <section class="dp-card dp-panel dp-quiz-card" id="quizApp" data-language="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
    <div class="dp-quiz-top"><span class="dp-pill" id="quizProgress"><?= htmlspecialchars(dp_t('Question 1 of 5', 'प्रश्न १ / ५'), ENT_QUOTES, 'UTF-8') ?></span><span class="dp-muted dp-small"><?= htmlspecialchars(dp_t('No account or score tracking', 'खाता वा स्कोर ट्र्याक हुँदैन'), ENT_QUOTES, 'UTF-8') ?></span></div>
    <div id="quizQuestion" class="dp-quiz-question"></div>
    <div id="quizAnswers" class="dp-quiz-answers"></div>
    <p id="quizFeedback" class="dp-quiz-feedback" aria-live="polite"></p>
    <div class="dp-row-between">
      <span id="quizScore" class="dp-muted dp-small"></span>
      <button id="quizNext" class="dp-btn dp-btn-primary" type="button" disabled><?= htmlspecialchars(dp_t('Next question', 'अर्को प्रश्न'), ENT_QUOTES, 'UTF-8') ?></button>
    </div>
    <div id="quizComplete" class="dp-quiz-complete" hidden></div>
  </section>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
