<link rel="stylesheet" href="/assets/pages-learn.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-learn.css') ?>">
<div class="pg pl-courses">
    <div class="container">
        <section class="pg-hero">
            <div class="hero-split">
                <div>
                    <span class="hero-chip"><?= icon('layers', '', 14) ?> <?= t('Kurslar katalogi') ?></span>
                    <h1><?= t('Bilim yöllari') ?></h1>
                    <p><?= t('Til kursida söz va gaplarni örganamiz, madaniyat kursida esa oş, non, Navröz va qadimiy şaharlar bilan tanişamiz. Har bir kurs oxirida — çiroyli diplom!') ?></p>
                </div>
                <div class="pl-hero-art" aria-hidden="true"><?= mascot('learning', 128) ?></div>
            </div>
        </section>
        <h2 class="section-h"><?= icon('book-open', '', 24) ?> <?= t('Barça kurslar') ?></h2>
        <div class="course-grid">
            <?php foreach ($courseStates as $cs): $c = $cs['course']; ?>
                <?php require __DIR__ . '/partials/course_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
