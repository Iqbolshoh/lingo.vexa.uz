<link rel="stylesheet" href="/assets/pages-learn.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-learn.css') ?>">
<div class="pg pl-courses">
    <div class="container">
        <section class="pg-hero">
            <div class="hero-split">
                <div>
                    <span class="hero-chip"><?= icon('layers', '', 14) ?> <?= t('Kurslar katalogi') ?></span>
                    <h1><?= t('Bilim yo‘llari') ?></h1>
                    <p><?= t('Til kursida so‘z va gaplarni o‘rganamiz, madaniyat kursida esa osh, non, Navro‘z va qadimiy shaharlar bilan tanishamiz. Har bir kurs oxirida — chiroyli diplom!') ?></p>
                </div>
                <div class="pl-hero-art" aria-hidden="true"><?= mascot('learning', 128) ?></div>
            </div>
        </section>
        <h2 class="section-h"><?= icon('book-open', '', 24) ?> <?= t('Barcha kurslar') ?></h2>
        <div class="course-grid">
            <?php foreach ($courseStates as $cs): $c = $cs['course']; ?>
                <?php require __DIR__ . '/partials/course_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
