<link rel="stylesheet" href="/assets/pages-student.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-student.css') ?>">
<div class="live-page ps-live">
    <div class="container">
        <div class="live-header-banner pg-hero">
            <span class="live-pill"><?= icon('video', '', 14) ?> <?= t('JONLI EFIR VA NUTQIY AMALIYOT') ?></span>
            <h1><?= t('Zoom Live Speaking Room') ?></h1>
            <p><?= t('Ustoz va boşqa öquvçilar bilan özbek tilida jonli muloqot. Vaqt Toşkent, Yevropa va AQŞ böyiça körsatiladi.') ?></p>
        </div>

        <div class="live-grid">
            <div class="live-main-card">
                <?php if (!$sessions): ?>
                    <div class="card empty"><div class="e-ico"><?= icon('calendar', '', 26) ?></div><?= t('Hozirça rejalaştirilgan jonli dars yöq. Ustoz yangi vaqtni e’lon qilganda şu yerda paydo böladi.') ?></div>
                <?php endif; ?>
                <?php foreach ($sessions as $s): ?>
                    <div class="session-box registon-session-box">
                        <div class="session-status-badge">
                            <span class="pulse-dot red"></span>
                            <?= t('Rejalaştirilgan sessiya') ?>
                        </div>

                        <h2><?= e($s['title']) ?></h2>
                        <p class="session-desc"><?= e($s['description']) ?></p>

                        <p class="small muted" style="margin:-4px 0 10px;font-weight:700"><?= icon('calendar', '', 14) ?> <?= e(uz_date($s['starts_at'], normalize_timezone($user['timezone']))) ?></p>
                        <div class="session-time-grid">
                            <?php $zoneNames = ['Toshkent' => t('Özbekiston (Toşkent)'), 'London' => t('Yevropa (London)'), 'ET' => t('AQŞ Şarqiy (NY)'), 'CT' => t('AQŞ Markaziy (Chicago)'), 'PT' => t('AQŞ Ğarbiy (LA)')]; ?>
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
                                <?= icon('video', '', 20) ?> <?= t('Zoom Xonasiga Ulaniş') ?>
                            </a>
                            <span class="zoom-note"><?= t('Parol va kiriş huquqi faqat röyxatdan ötgan oilalarga beriladi.') ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="live-rules-card">
                <h3><?= icon('shield-check', '', 20) ?> <?= t('Xavfsizlik qoidalari') ?></h3>
                <ul class="rules-list">
                    <li>
                        <strong><?= t('Kutiş xonasi (Waiting Room):') ?></strong> <?= t('Har bir qatnaşçi mentor tomonidan tekşirilib, xonaga qabul qilinadi.') ?>
                    </li>
                    <li>
                        <strong><?= t('Bolalar guruhlari alohida:') ?></strong> <?= t('bolalar va kattalar darslari alohida ötadi; bolalar darsida ota-onaning birga ötirişi tavsiya etiladi.') ?>
                    </li>
                    <li>
                        <strong><?= t('Oçiq chat yöqligi:') ?></strong> <?= t('Qatnaşçilar örtasida şaxsiy xabar yoziş xavfsizlik uçun yopilgan.') ?>
                    </li>
                    <li>
                        <strong><?= t('Yozib oliş siyosati:') ?></strong> <?= t('Darslar qatnaşçilarning roziligisiz yozib olinmaydi va ommaga tarqatilmaydi.') ?>
                    </li>
                </ul>

                <div class="badge-speaker-earned">
                    <?= icon('award', '', 18) ?> <em><?= t('Uşbu xonaga kirganingiz uçun profilingizga <strong>«Jonli Muloqotçi»</strong> nişoni qöşildi!') ?></em>
                </div>
            </div>
        </div>
    </div>
</div>
