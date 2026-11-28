<link rel="stylesheet" href="/assets/pages-student.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-student.css') ?>">
<div class="certificate-page ps-cert">
    <div class="container text-center print-hide ps-cert-toolbar">
        <a href="/dashboard" class="btn btn-outline btn-sm" onclick="if(typeof SoundFX!=='undefined')SoundFX.click()"><?= t('← O‘quvchi paneliga qaytish') ?></a>
        <button onclick="if(typeof SoundFX!=='undefined')SoundFX.click();window.print()" class="btn btn-primary btn-sm">
            <?= icon('download', '', 16) ?> <?= t('Sertifikatni Chop Etish / PDF Saqlash') ?>
        </button>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof window.SoundFX !== 'undefined') window.SoundFX.fanfare();
        if (typeof window.triggerConfetti === 'function') {
            window.triggerConfetti({
                particleCount: 100,
                colors: ['#f59e0b', '#fbbf24', '#10b981', '#0284c7', '#d97706', '#ffffff']
            });
        }
    });
    </script>

    <div class="certificate-sheet">
        <div class="cert-outer-border">
            <div class="cert-inner-border">
                <!-- National Ornament Corners (SVG) -->
                <div class="cert-corner corner-tl"><?= icon('corner-ornament', '', 22) ?></div>
                <div class="cert-corner corner-tr"><?= icon('corner-ornament', '', 22) ?></div>
                <div class="cert-corner corner-bl"><?= icon('corner-ornament', '', 22) ?></div>
                <div class="cert-corner corner-br"><?= icon('corner-ornament', '', 22) ?></div>

                <div class="cert-header">
                    <div class="cert-institution">GULOMOV’S ACADEMY • LINGOUZ</div>
                    <div class="cert-subtitle"><?= t('O‘ZBEK TILI ONLAYN AKADEMIYASI') ?></div>
                </div>

                <div class="cert-title-wrap">
                    <h1 class="cert-main-title"><?= t('DIPLOM') ?></h1>
                    <div class="cert-award-tag"><?= icon('award', '', 16) ?> <?= t('O‘ZBEK TILI BILIMDONI') ?></div>
                </div>

                <div class="cert-body">
                    <p class="cert-presentation"><?= t('Ushbu diplom faxr bilan topshiriladi:') ?></p>
                    <div class="cert-student-name"><?= e($student['display_name']) ?></div>
                    <p class="cert-description">
                        <?= t('O‘zbek tilini mehr bilan o‘rgangani, <strong>«:course»</strong> kursining :n ta darsini, interaktiv mashqlar va testlarni muvaffaqiyatli topshirib, o‘rtacha <strong>:mastery%</strong> natija bilan tamomlagani uchun!', ['course' => loc($course, 'title'), 'n' => (int) $state['total'], 'mastery' => (int) $state['mastery']]) ?>
                    </p>
                </div>

                <div class="cert-footer-row">
                    <div class="cert-col cert-date">
                        <div class="cert-line"><?= e(date('d.m.Y', strtotime((string) $completedAt))) ?></div>
                        <span class="cert-label"><?= t('Sana / Date') ?></span>
                    </div>

                    <div class="cert-col cert-seal-col">
                        <div class="cert-gold-seal">
                            <span class="seal-icon"><?= icon('registon', '', 24) ?></span>
                            <span class="seal-text">LINGOUZ<br><?= t('RASMIY MUHR') ?></span>
                        </div>
                    </div>

                    <div class="cert-col cert-qr-col">
                        <?php 
                        $certCode = 'LU-' . (int) $course['id'] . '-' . str_pad((string) $student['id'], 4, '0', STR_PAD_LEFT);
                        $verifyUrl = 'https://lingo.vexa.uz/verify/' . $certCode;
                        ?>
                        <div class="cert-qr-wrap">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&margin=2&data=<?= urlencode($verifyUrl) ?>" alt="QR Code" width="68" height="68" class="cert-qr-img">
                            <a href="/verify/<?= $certCode ?>" target="_blank" class="cert-qr-subtext"><?= t('Tekshirish') ?> <?= icon('external-link', 'ui-ico', 14) ?></a>
                        </div>
                    </div>

                    <div class="cert-col cert-sign">
                        <div class="cert-signature-img">Gulomov</div>
                        <div class="cert-line"><?= t('Gulomov Ustoz') ?></div>
                        <span class="cert-label"><?= t('Akademiya Rahbari') ?></span>
                    </div>
                </div>

                <div class="cert-code"><?= t('Sertifikat ID:') ?> <strong><?= $certCode ?></strong> · <a href="/verify/<?= $certCode ?>" target="_blank" style="color:#0284c7;text-decoration:underline"><?= $verifyUrl ?></a></div>
            </div>
        </div>
    </div>
</div>

<style>
.certificate-sheet {
    max-width: 880px;
    margin: 0 auto;
    background: #ffffff;
    padding: 24px;
    box-shadow: var(--shadow-lg);
    border-radius: 12px;
}
.cert-outer-border {
    border: 6px double #059669;
    padding: 12px;
    background: #fffdfa;
}
.cert-inner-border {
    border: 2px solid #d97706;
    padding: 40px 30px;
    position: relative;
    text-align: center;
}
.cert-corner {
    position: absolute;
    color: #d97706;
}
.corner-tl { top: 8px; left: 8px; }
.corner-tr { top: 8px; right: 8px; transform: scaleX(-1); }
.corner-bl { bottom: 8px; left: 8px; transform: scaleY(-1); }
.corner-br { bottom: 8px; right: 8px; transform: scale(-1); }

.cert-institution {
    font-family: var(--font-heading);
    font-size: 16px;
    font-weight: 700;
    letter-spacing: 2px;
    color: #0f172a;
}
.cert-subtitle {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    color: #059669;
    margin-top: 2px;
}
.cert-main-title {
    font-family: var(--font-heading);
    font-size: 52px;
    font-weight: 800;
    letter-spacing: 6px;
    color: #b45309;
    margin: 16px 0 6px;
}
.cert-award-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fef3c7;
    color: #92400e;
    font-weight: 800;
    font-size: 14px;
    padding: 6px 20px;
    border-radius: 999px;
    border: 1px solid #fde68a;
    letter-spacing: 1px;
}
.cert-presentation {
    font-size: 15px;
    color: #475569;
    margin-top: 24px;
}
.cert-student-name {
    font-family: var(--font-heading);
    font-size: 38px;
    font-weight: 700;
    color: #0f172a;
    border-bottom: 2px solid #059669;
    display: inline-block;
    padding: 6px 36px;
    margin: 8px 0 16px;
}
.cert-description {
    font-size: 15px;
    color: #334155;
    max-width: 620px;
    margin: 0 auto 36px;
    line-height: 1.6;
}
.cert-footer-row {
    display: flex;
    justify-content: space-around;
    align-items: flex-end;
    margin-top: 20px;
    gap: 16px;
}
.cert-line {
    border-top: 1px solid #94a3b8;
    padding-top: 4px;
    font-weight: 700;
    font-size: 14px;
    min-width: 140px;
}
.cert-label {
    font-size: 11px;
    color: #64748b;
}
.cert-gold-seal {
    width: 84px;
    height: 84px;
    border-radius: 50%;
    background: radial-gradient(circle, #fde047 0%, #d97706 100%);
    box-shadow: 0 4px 10px rgba(217, 119, 6, 0.4);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #78350f;
    border: 3px dashed #ffffff;
}
.seal-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 2px;
}
.seal-text {
    font-size: 8.5px;
    font-weight: 800;
    line-height: 1.1;
    text-align: center;
}
.cert-signature-img {
    font-family: cursive;
    font-size: 22px;
    color: #0369a1;
    margin-bottom: -6px;
}
.cert-code {
    margin-top: 28px;
    font-size: 11px;
    color: #64748b;
    font-family: monospace;
}

@media (max-width: 650px) {
    .certificate-sheet { padding: 8px; }
    .cert-inner-border { padding: 24px 12px; }
    .cert-main-title { font-size: 34px; letter-spacing: 2px; }
    .cert-student-name { font-size: 24px; padding: 4px 14px; }
    .cert-description { font-size: 13.5px; }
    .cert-footer-row { flex-direction: column; align-items: center; gap: 24px; }
    .cert-line { min-width: 180px; }
}

@media print {
    body { background: #ffffff; }
    .site-header, .site-footer, .print-hide { display: none !important; }
    .certificate-sheet { box-shadow: none; border: none; padding: 0; }
}
</style>
