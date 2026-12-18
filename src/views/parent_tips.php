<link rel="stylesheet" href="/assets/pages-public.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-public.css') ?>">
<div class="legal-page pp-legal pp-tips">
    <div class="container">
        <section class="pg-hero pp-legal-hero">
            <div class="pp-hero-grid">
                <div>
                    <span class="hero-chip"><?= icon('book-open', '', 14) ?> <?= t('SAMARALI ÖRGANIŞ QÖLLANMASI') ?></span>
                    <h1><?= t('Özbek tilini tez va zavq bilan örganiş') ?></h1>
                    <p class="pp-legal-meta"><?= icon('sparkles', '', 15) ?> <?= t('LingoUz metodikasi asosida tayyorlandi') ?></p>
                </div>
                <div class="pp-hero-owl"><?= mascot('welcome', 110) ?></div>
            </div>
        </section>
        <div class="legal-card">
            <div class="legal-content">
                <h2 class="pp-tips-title"><span class="pp-tips-title-ico tone-lapis"><?= icon('map-pin', '', 20) ?></span> <?= t('Kattalar va sayyohlar uçun 5 maslahat') ?></h2>
                <?php foreach ([
                    ['clock', t('Kuniga 5 daqiqa, lekin har kuni'), t('Bir soatlik dars haftada bir marta emas — har kuni bitta qisqa dars. Ketma-ket kunlar «olovi» sizni uşlab turadi.')],
                    ['volume-2', t('Baland ovozda takrorlang'), t('Öqiş bölimidagi har gapni bosing, tinglang va ovoz çiqarib qaytaring. Talaffuz faqat oğizda şakllanadi.')],
                    ['map-pin', t('Sayohatdan oldin «Sayohatçilar uçun» kursi'), t('Bozor, taksi, çoyxona va mehmonxona iboralarini 6 ta darsda örganib oling — Özbekistonda darhol işlatasiz.')],
                    ['heart', t('Xatodan qörqmang'), t('Tezkor maşq baholanmaydi — bemalol xato qiling. Özbeklar çet elliklarning bir oğiz özbekçasidan ham juda xursand böladi!')],
                    ['globe', t('Madaniyat bilan birga'), t('«Bilasizmi?» kartalari va «Ikki madaniyat köprigi» kursi sözlarning ortidagi hayotni körsatadi — şunda ular esda qoladi.')],
                ] as $i => [$ico, $h, $p]): ?>
                    <div class="tip-box pp-tip <?= ['tone-lapis', 'tone-emerald', 'tone-gold', 'tone-ruby', 'tone-lapis'][$i] ?>">
                        <span class="pp-tip-ico"><?= icon($ico, '', 22) ?></span>
                        <div class="pp-tip-body">
                            <h3><?= $i + 1 ?>. <?= $h ?></h3>
                            <p><?= $p ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>

                <h2 class="pp-tips-title pp-tips-title-2"><span class="pp-tips-title-ico tone-gold"><?= icon('users', '', 20) ?></span> <?= t('Xorijdagi ota-onalar uçun 5 oltin qoida') ?></h2>
                <div class="tip-box pp-tip tone-emerald">
                    <span class="pp-tip-ico"><?= icon('users', '', 22) ?></span>
                    <div class="pp-tip-body">
                        <h3><?= t('1. «Bitta ota-ona — bitta til» tamoyili (One Parent, One Language)') ?></h3>
                        <p><?= t('Uyda doimiy ravişda özbek tilida gapiring. Bola inglizça javob qaytarsa ham, siz özbekça söraşda va qöllab-quvvatlaşda davom eting. Uning xatosini kulgiga olmang, töğri variantini mehr bilan takrorlang.') ?></p>
                    </div>
                </div>

                <div class="tip-box pp-tip tone-gold">
                    <span class="pp-tip-ico"><?= icon('clock', '', 22) ?></span>
                    <div class="pp-tip-body">
                        <h3><?= t('2. Kuniga 10–15 daqiqa muntazamlik — haftada bir marta 2 soatdan yaxşiroq') ?></h3>
                        <p><?= t('Bolaning miyasi qisqa va takrorlanuvçi tajribalarni oson özlaştiradi. LingoUz mikro-darslarini har kuni 5 daqiqadan körib çiqiş uzoq muddatda ajoyib natija beradi.') ?></p>
                    </div>
                </div>

                <div class="tip-box pp-tip tone-lapis">
                    <span class="pp-tip-ico"><?= icon('book-open', '', 22) ?></span>
                    <div class="pp-tip-body">
                        <h3><?= t('3. Özbekona ertaklar va multfilmlar') ?></h3>
                        <p><?= t('Uyqudan oldin özbek xalq ertaklarini birgalikda öqing yoki LingoUz audio luğatidagi yangi sözlarni kundalik buyumlarga boğlang (masalan, muzlatgiçdagi olma, anor, sabzini birga sanaş).') ?></p>
                    </div>
                </div>

                <div class="tip-box pp-tip tone-lapis">
                    <span class="pp-tip-ico"><?= icon('video', '', 22) ?></span>
                    <div class="pp-tip-body">
                        <h3><?= t('4. Bobo va buvilar bilan muntazam video-qönğiroqlar') ?></h3>
                        <p><?= t('Özbekistondagi yaqinlar bilan haftalik suhbatlar bolada tilga bölgan tabiiy ehtiyojni va faxr tuyğusini uyğotadi. LingoUzda örgangan yangi sözlarini buvasiga aytib beriş bola uçun eng katta faxr!') ?></p>
                    </div>
                </div>

                <div class="tip-box pp-tip tone-ruby">
                    <span class="pp-tip-ico"><?= icon('mic', '', 22) ?></span>
                    <div class="pp-tip-body">
                        <h3><?= t('5. LingoUz Zoom Live Speaking Room’da faol iştirok') ?></h3>
                        <p><?= t('Boşqa şahar va davlatlardagi tengdoşlari ham özbekça gapirayotganini köriş bolaga kuçli motivatsiya beradi: «Men yolğiz emasman, bu til juda qiziq ekan!»') ?></p>
                    </div>
                </div>
            </div>

            <div class="pp-legal-actions">
                <a href="/dashboard" class="btn btn-primary"><?= icon('arrow-left', '', 16) ?> <?= t('Öquvçi paneliga qaytiş') ?></a>
                <a href="/" class="btn btn-outline"><?= icon('registon', '', 16) ?> <?= t('Boş sahifa') ?></a>
            </div>
        </div>
    </div>
</div>
