<?php $c = $state['course']; $done = $state['total'] > 0 && $state['completed'] === $state['total']; ?>
<link rel="stylesheet" href="/assets/pages-learn.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-learn.css') ?>">
<div class="pg pl-course">
    <div class="container">
        <section class="pg-hero theme-<?= e($c['theme']) ?>">
            <div class="hero-split">
                <div>
                    <div class="crumbs"><a href="/courses"><?= t('Kurslar') ?></a> <span>/</span> <span><?= e(loc($c, 'title')) ?></span></div>
                    <h1><?= e(loc($c, 'title')) ?></h1>
                    <p><?= e(loc($c, 'description')) ?></p>
                    <div class="xp-strip">
                        <span class="xp-chip"><?= icon('book-open', '', 16) ?> <?= t(':n ta dars', ['n' => $state['total']]) ?></span>
                        <span class="xp-chip"><?= icon('users', '', 16) ?> <?= e(t($c['age_range'])) ?></span>
                        <span class="xp-chip"><?= icon('target', '', 16) ?> <?= t('Daraja: :level', ['level' => $c['level']]) ?></span>
                    </div>
                </div>
                <div class="ring" style="--p: <?= $state['percent'] ?>">
                    <div><strong><?= $state['completed'] ?>/<?= $state['total'] ?></strong><span><?= t('tugatildi') ?></span></div>
                </div>
            </div>
        </section>

        <div class="layout-main-side" style="margin-top:28px">
            <div>
                <?php if (!empty($tests['offer'])): ?>
                    <div class="card course-test-card">
                        <span class="pick-ico"><?= icon('target', '', 22) ?></span>
                        <div style="flex:1;min-width:200px">
                            <strong><?= $tests['offer'] === 'pre' ? t('Kurs boshidagi test · 2 daqiqa') : t('Yakuniy test · 2 daqiqa') ?></strong>
                            <p class="small muted" style="margin:4px 0 0"><?= $tests['offer'] === 'pre' ? t('10 ta savol. Kurs oxirida xuddi shu savollar qaytadi va o‘sishingiz ko‘rinadi.') : t('Kurs boshidagi savollar qaytadi: qancha o‘sganingizni ko‘ring.') ?></p>
                        </div>
                        <a href="/courses/<?= (int) $c['id'] ?>/test/<?= $tests['offer'] ?>" class="btn btn-primary btn-sm"><?= icon('play', '', 14) ?> <?= t('Testni boshlash') ?></a>
                    </div>
                <?php elseif (!empty($tests['pre']) && !empty($tests['post'])): ?>
                    <div class="card course-test-card">
                        <span class="pick-ico"><?= icon('trending-up', '', 22) ?></span>
                        <div><strong><?= t('O‘sishingiz: :pre% → :post%', ['pre' => (int) $tests['pre']['score'], 'post' => (int) $tests['post']['score']]) ?></strong>
                            <p class="small muted" style="margin:4px 0 0"><?= t('Kurs boshidagi va yakuniy test natijasi.') ?></p></div>
                    </div>
                <?php endif; ?>
                <h2 class="section-h mt-0"><?= icon('map-pin', '', 24) ?> <?= t('Darslar yo‘li') ?></h2>
                <?php if (!$state['lessons']): ?>
                    <div class="card empty"><?= mascot('sleeping', 90) ?><p><?= t('Bu kursga darslar tez orada qo‘shiladi.') ?></p></div>
                <?php endif; ?>
                <div class="path">
                    <?php $currentShown = false; foreach ($state['lessons'] as $l):
                        $st = $l['user_status'];
                        $isCurrent = $st === 'available' && !$currentShown;
                        $currentShown = $currentShown || $isCurrent;
                        [$mLabel, $mTone] = mastery_label((int) $l['best_score']);
                    ?>
                        <div class="path-node is-<?= $st ?> <?= $isCurrent ? 'is-current' : '' ?>">
                            <?php if ($isCurrent): ?><span class="path-start-tip"><?= t('Boshlash') ?></span><?php endif; ?>
                            <?php if ($st === 'locked'): ?>
                                <span class="path-dot" aria-label="<?= t('Qulflangan') ?>"><?= icon('lock', '', 26) ?></span>
                            <?php else: ?>
                                <a class="path-dot" href="/lessons/<?= (int) $l['id'] ?>" aria-label="<?= e(loc($l, 'title')) ?>">
                                    <?= $st === 'completed' ? icon('check-circle', '', 30) : icon($l['icon'], '', 28) ?>
                                </a>
                            <?php endif; ?>
                            <div class="path-card">
                                <div class="small muted" style="font-weight:800;letter-spacing:.4px"><?= t(':n-DARS', ['n' => (int) $l['position']]) ?></div>
                                <h3><?= e(is_en() ? $l['title_en'] : $l['title']) ?></h3>
                                <div class="en"><?= e(is_en() ? $l['title'] : $l['title_en']) ?></div>
                                <div class="row">
                                    <div class="meta">
                                        <span><?= icon('clock', '', 13) ?> <?= (int) $l['duration_min'] ?> <?= t('daq') ?></span>
                                        <?php if ($st !== 'locked' && $l['best_score'] > 0): ?><span class="heat heat-<?= $mTone ?>"><?= (int) $l['best_score'] ?>%</span><?php endif; ?>
                                    </div>
                                    <?php if ($st === 'completed'): ?>
                                        <a href="/lessons/<?= (int) $l['id'] ?>" class="btn btn-ghost btn-xs"><?= icon('rotate-cw', '', 13) ?> <?= t('Takrorlash') ?></a>
                                    <?php elseif ($st === 'available'): ?>
                                        <a href="/lessons/<?= (int) $l['id'] ?>" class="btn btn-primary btn-xs"><?= icon('play', '', 12) ?> <?= t('Boshlash') ?></a>
                                    <?php else: ?>
                                        <span class="small muted"><?= icon('lock', '', 12) ?> <?= t('Oldingi darsdan :n%+', ['n' => (int) ($l['prev_lesson']['passing_score'] ?? 80)]) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if ($state['lessons']): ?>
                    <div class="path-finish">
                        <?= mascot($done ? 'celebrate' : 'encourage', 64, 'owl--mini') ?>
                        <div style="flex:1">
                            <strong style="font-family:var(--font-heading);font-size:19px"><?= t('Marra — kurs diplomi!') ?></strong>
                            <div class="small"><?= t('Barcha darslarni 80%+ bilan tugating va diplomni chop eting.') ?></div>
                        </div>
                        <?php if ($done): ?>
                            <a class="btn btn-accent btn-sm" href="/certificate?course=<?= (int) $c['id'] ?>"><?= t('Diplomni ochish') ?></a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="stack-sm">
                <div class="card tone-lapis">
                    <h3 class="card-title"><span class="icon-wrap"><?= icon('target', '', 20) ?></span> <?= t('O‘zlashtirish') ?></h3>
                    <div class="row-between" style="align-items:center">
                        <div class="ring ring-light" style="--p: <?= $state['mastery'] ?>; --size:110px">
                            <div><strong><?= $state['mastery'] ?>%</strong><span><?= t('o‘rtacha ball') ?></span></div>
                        </div>
                        <div class="small muted" style="flex:1;min-width:140px"><?= t('Har bir darsning eng yaxshi test natijasi asosida hisoblanadi. 80% va undan yuqori — dars o‘zlashtirilgan.') ?></div>
                    </div>
                </div>
                <div class="card tone-gold">
                    <h3 class="card-title"><span class="icon-wrap"><?= icon('sparkles', '', 20) ?></span> <?= t('Har bir dars ichida') ?></h3>
                    <ul class="lock-list">
                        <li><?= icon('video', '', 16) ?> <?= t('Mikro-sahna va video') ?></li>
                        <li><?= icon('book-open', '', 16) ?> <?= t('Ovozli lug‘at kartalari') ?></li>
                        <li><?= icon('message-square', '', 16) ?> <?= t('O‘qish matni + «Bilasizmi?»') ?></li>
                        <li><?= icon('coins', '', 16) ?> <?= t('Juftlik o‘yini va mashqlar') ?></li>
                        <li><?= icon('check-circle', '', 16) ?> <?= t('Yakuniy test (80%)') ?></li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</div>
