<link rel="stylesheet" href="/assets/pages-student.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-student.css') ?>">
<div class="live-page ps-live">
    <div class="container">
        <div class="live-header-banner pg-hero">
            <span class="live-pill"><?= icon('video', '', 14) ?> <?= t('JONLI EFIR VA NUTQIY AMALIYOT') ?></span>
            <h1><?= t('Zoom Live Speaking Room') ?></h1>
            <p><?= t('Ustoz va boshqa o‘quvchilar bilan o‘zbek tilida jonli muloqot. Vaqt Toshkent, Yevropa va AQSh bo‘yicha ko‘rsatiladi.') ?></p>
        </div>

        <div class="live-grid">
            <div class="live-main-card">
                <?php if (!$sessions): ?>
                    <div class="card empty"><div class="e-ico"><?= icon('calendar', '', 26) ?></div><?= t('Hozircha rejalashtirilgan jonli dars yo‘q. Ustoz yangi vaqtni e’lon qilganda shu yerda paydo bo‘ladi.') ?></div>
                <?php endif; ?>
                <?php foreach ($sessions as $s): ?>
                    <div class="session-box registon-session-box">
                        <div class="session-status-badge">
                            <span class="pulse-dot red"></span>
                            <?= t('Rejalashtirilgan sessiya') ?>
                        </div>

                        <h2><?= e($s['title']) ?></h2>
                        <p class="session-desc"><?= e($s['description']) ?></p>

                        <p class="small muted" style="margin:-4px 0 10px;font-weight:700"><?= icon('calendar', '', 14) ?> <?= e(uz_date($s['starts_at'], normalize_timezone($user['timezone']))) ?></p>
                        <div class="session-time-grid">
                            <?php $zoneNames = ['Toshkent' => t('O‘zbekiston (Toshkent)'), 'London' => t('Yevropa (London)'), 'ET' => t('AQSh Sharqiy (NY)'), 'CT' => t('AQSh Markaziy (Chicago)'), 'PT' => t('AQSh G‘arbiy (LA)')]; ?>
                            <?php foreach (live_time_labels($s['starts_at']) as $zone => $time): ?>
                                <div class="time-block">
                                    <span class="time-zone"><?= e($zoneNames[$zone] ?? $zone) ?></span>
                                    <span class="time-val"><?= e($time) ?> <?= e($zone) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="session-host-info">
                            <span><?= icon('user', '', 16) ?> <?= t('Mas’ul mentor:') ?> <strong><?= e($s['mentor_name']) ?></strong></span>
                        </div>

                        <div class="session-action">
                            <a href="<?= e($s['zoom_url']) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-xl pulse-hover">
                                <?= icon('video', '', 20) ?> <?= t('Zoom Xonasiga Ulanish') ?>
                            </a>
                            <span class="zoom-note"><?= t('Parol va kirish huquqi faqat ro‘yxatdan o‘tgan oilalarga beriladi.') ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="live-rules-card">
                <h3><?= icon('shield-check', '', 20) ?> <?= t('Xavfsizlik qoidalari') ?></h3>
                <ul class="rules-list">
                    <li>
                        <strong><?= t('Kutish xonasi (Waiting Room):') ?></strong> <?= t('Har bir qatnashchi mentor tomonidan tekshirilib, xonaga qabul qilinadi.') ?>
                    </li>
                    <li>
                        <strong><?= t('Bolalar guruhlari alohida:') ?></strong> <?= t('bolalar va kattalar darslari alohida o‘tadi; bolalar darsida ota-onaning birga o‘tirishi tavsiya etiladi.') ?>
                    </li>
                    <li>
                        <strong><?= t('Ochiq chat yo‘qligi:') ?></strong> <?= t('Qatnashchilar o‘rtasida shaxsiy xabar yozish xavfsizlik uchun yopilgan.') ?>
                    </li>
                    <li>
                        <strong><?= t('Yozib olish siyosati:') ?></strong> <?= t('Darslar qatnashchilarning roziligisiz yozib olinmaydi va ommaga tarqatilmaydi.') ?>
                    </li>
                </ul>

                <div class="badge-speaker-earned">
                    <?= icon('award', '', 18) ?> <em><?= t('Ushbu xonaga kirganingiz uchun profilingizga <strong>«Jonli Muloqotchi»</strong> nishoni qo‘shildi!') ?></em>
                </div>
            </div>
        </div>
    </div>
</div>
