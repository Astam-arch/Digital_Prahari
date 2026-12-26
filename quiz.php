<?php
$pageTitle = 'Safety Quiz — Digital Prahari';
require __DIR__ . '/includes/header.php';
?>
<section class="dp-page dp-container dp-narrow">
  <div class="dp-page-heading">
    <span class="dp-eyebrow"><?= htmlspecialchars(dp_t('PRACTICE BEFORE A REAL ALERT', 'वास्तविक सूचनाअघि अभ्यास'), ENT_QUOTES, 'UTF-8') ?></span>
    <h1><?= htmlspecialchars(dp_t('Digital safety quiz', 'डिजिटल सुरक्षा क्विज'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars(dp_t('Answer 10 practical Nepal-focused questions about scams, accounts, and safer online habits. Learn from each answer and play again; nothing is tracked.', 'स्क्याम, खाता र सुरक्षित अनलाइन बानीबारे नेपाल केन्द्रित १० व्यावहारिक प्रश्नको उत्तर दिनुहोस्। हरेक उत्तरबाट सिक्नुहोस् र फेरि खेल्नुहोस्; कुनै ट्र्याकिङ हुँदैन।'), ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <section class="dp-card dp-panel dp-quiz-card" id="quizApp" data-language="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
    <div class="dp-quiz-top"><span class="dp-pill" id="quizProgress"><?= htmlspecialchars(dp_t('Question 1 of 10', 'प्रश्न १ / १०'), ENT_QUOTES, 'UTF-8') ?></span><span class="dp-muted dp-small"><?= htmlspecialchars(dp_t('No account or score tracking', 'खाता वा स्कोर ट्र्याक हुँदैन'), ENT_QUOTES, 'UTF-8') ?></span></div>
    <div class="dp-quiz-progress" id="quizProgressTrack" role="progressbar" aria-label="<?= htmlspecialchars(dp_t('Quiz progress', 'क्विज प्रगति'), ENT_QUOTES, 'UTF-8') ?>" aria-valuemin="0" aria-valuemax="10" aria-valuenow="1"><span id="quizProgressBar"></span></div>
    <h2 id="quizQuestion" class="dp-quiz-question" tabindex="-1"></h2>
    <div id="quizAnswers" class="dp-quiz-answers" role="group" aria-labelledby="quizQuestion"></div>
    <p id="quizFeedback" class="dp-quiz-feedback" aria-live="polite"></p>
    <div class="dp-row-between">
      <span id="quizScore" class="dp-muted dp-small"></span>
      <button id="quizNext" class="dp-btn dp-btn-primary" type="button" disabled><?= htmlspecialchars(dp_t('Next question', 'अर्को प्रश्न'), ENT_QUOTES, 'UTF-8') ?></button>
    </div>
    <div id="quizComplete" class="dp-quiz-complete" hidden>
      <p id="quizResult" role="status"></p>
      <button id="quizRestart" class="dp-btn dp-btn-primary" type="button"><?= htmlspecialchars(dp_t('Play again', 'फेरि खेल्नुहोस्'), ENT_QUOTES, 'UTF-8') ?></button>
    </div>
  </section>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
