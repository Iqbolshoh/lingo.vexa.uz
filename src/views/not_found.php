<link rel="stylesheet" href="/assets/pages-public.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-public.css') ?>">
<div class="not-found-page pp-404">
    <div class="container">
        <div class="pp-404-card">
            <div class="pp-404-glow" aria-hidden="true"></div>
            <div class="pp-404-code" aria-hidden="true">404</div>
            <div class="pp-404-owl"><?= mascot('mistake', 140) ?></div>
            <h1><?= t('Sahifa topilmadi (404)') ?></h1>
            <p>
                <?= t('Lingo ham bu sahifani topa olmadi. U mavjud emas yoki boshqa manzilga ko‘chirilgan bo‘lishi mumkin.') ?>
            </p>
            <a href="/" class="btn btn-primary btn-lg"><?= icon('registon', '', 18) ?> <?= t('Bosh sahifaga qaytish') ?></a>
        </div>
    </div>
</div>
