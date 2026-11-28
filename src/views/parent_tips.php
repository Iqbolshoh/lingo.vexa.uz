<link rel="stylesheet" href="/assets/pages-public.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-public.css') ?>">
<div class="legal-page pp-legal pp-tips">
    <div class="container">
        <section class="pg-hero pp-legal-hero">
            <div class="pp-hero-grid">
                <div>
                    <span class="hero-chip"><?= icon('book-open', '', 14) ?> <?= t('SAMARALI O‘RGANISH QO‘LLANMASI') ?></span>
                    <h1><?= t('O‘zbek tilini tez va zavq bilan o‘rganish') ?></h1>
                    <p class="pp-legal-meta"><?= icon('sparkles', '', 15) ?> <?= t('LingoUz metodikasi asosida tayyorlandi') ?></p>
                </div>
                <div class="pp-hero-owl"><?= mascot('welcome', 110) ?></div>
            </div>
        </section>
        <div class="legal-card">
            <div class="legal-content">
                <h2 class="pp-tips-title"><span class="pp-tips-title-ico tone-lapis"><?= icon('map-pin', '', 20) ?></span> <?= t('Kattalar va sayyohlar uchun 5 maslahat') ?></h2>
                <?php foreach ([
                    ['clock', t('Kuniga 5 daqiqa, lekin har kuni'), t('Bir soatlik dars haftada bir marta emas — har kuni bitta qisqa dars. Ketma-ket kunlar «olovi» sizni ushlab turadi.')],
                    ['volume-2', t('Baland ovozda takrorlang'), t('O‘qish bo‘limidagi har gapni bosing, tinglang va ovoz chiqarib qaytaring. Talaffuz faqat og‘izda shakllanadi.')],
                    ['map-pin', t('Sayohatdan oldin «Sayohatchilar uchun» kursi'), t('Bozor, taksi, choyxona va mehmonxona iboralarini 6 ta darsda o‘rganib oling — O‘zbekistonda darhol ishlatasiz.')],
                    ['heart', t('Xatodan qo‘rqmang'), t('Tezkor mashq baholanmaydi — bemalol xato qiling. O‘zbeklar chet elliklarning bir og‘iz o‘zbekchasidan ham juda xursand bo‘ladi!')],
                    ['globe', t('Madaniyat bilan birga'), t('«Bilasizmi?» kartalari va «Ikki madaniyat ko‘prigi» kursi so‘zlarning ortidagi hayotni ko‘rsatadi — shunda ular esda qoladi.')],
                ] as $i => [$ico, $h, $p]): ?>
                    <div class="tip-box pp-tip <?= ['tone-lapis', 'tone-emerald', 'tone-gold', 'tone-ruby', 'tone-lapis'][$i] ?>">
                        <span class="pp-tip-ico"><?= icon($ico, '', 22) ?></span>
                        <div class="pp-tip-body">
                            <h3><?= $i + 1 ?>. <?= $h ?></h3>
                            <p><?= $p ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>

                <h2 class="pp-tips-title pp-tips-title-2"><span class="pp-tips-title-ico tone-gold"><?= icon('users', '', 20) ?></span> <?= t('Xorijdagi ota-onalar uchun 5 oltin qoida') ?></h2>
                <div class="tip-box pp-tip tone-emerald">
                    <span class="pp-tip-ico"><?= icon('users', '', 22) ?></span>
                    <div class="pp-tip-body">
                        <h3><?= t('1. «Bitta ota-ona — bitta til» tamoyili (One Parent, One Language)') ?></h3>
                        <p><?= t('Uyda doimiy ravishda o‘zbek tilida gapiring. Bola inglizcha javob qaytarsa ham, siz o‘zbekcha so‘rashda va qo‘llab-quvvatlashda davom eting. Uning xatosini kulgiga olmang, to‘g‘ri variantini mehr bilan takrorlang.') ?></p>
                    </div>
                </div>

                <div class="tip-box pp-tip tone-gold">
                    <span class="pp-tip-ico"><?= icon('clock', '', 22) ?></span>
                    <div class="pp-tip-body">
                        <h3><?= t('2. Kuniga 10–15 daqiqa muntazamlik — haftada bir marta 2 soatdan yaxshiroq') ?></h3>
                        <p><?= t('Bolaning miyasi qisqa va takrorlanuvchi tajribalarni oson o‘zlashtiradi. LingoUz mikro-darslarini har kuni 5 daqiqadan ko‘rib chiqish uzoq muddatda ajoyib natija beradi.') ?></p>
                    </div>
                </div>

                <div class="tip-box pp-tip tone-lapis">
                    <span class="pp-tip-ico"><?= icon('book-open', '', 22) ?></span>
                    <div class="pp-tip-body">
                        <h3><?= t('3. O‘zbekona ertaklar va multfilmlar') ?></h3>
                        <p><?= t('Uyqudan oldin o‘zbek xalq ertaklarini birgalikda o‘qing yoki LingoUz audio lug‘atidagi yangi so‘zlarni kundalik buyumlarga bog‘lang (masalan, muzlatgichdagi olma, anor, sabzini birga sanash).') ?></p>
                    </div>
                </div>

                <div class="tip-box pp-tip tone-lapis">
                    <span class="pp-tip-ico"><?= icon('video', '', 22) ?></span>
                    <div class="pp-tip-body">
                        <h3><?= t('4. Bobo va buvilar bilan muntazam video-qo‘ng‘iroqlar') ?></h3>
                        <p><?= t('O‘zbekistondagi yaqinlar bilan haftalik suhbatlar bolada tilga bo‘lgan tabiiy ehtiyojni va faxr tuyg‘usini uyg‘otadi. LingoUzda o‘rgangan yangi so‘zlarini buvasiga aytib berish bola uchun eng katta faxr!') ?></p>
                    </div>
                </div>

                <div class="tip-box pp-tip tone-ruby">
                    <span class="pp-tip-ico"><?= icon('mic', '', 22) ?></span>
                    <div class="pp-tip-body">
                        <h3><?= t('5. LingoUz Zoom Live Speaking Room’da faol ishtirok') ?></h3>
                        <p><?= t('Boshqa shahar va davlatlardagi tengdoshlari ham o‘zbekcha gapirayotganini ko‘rish bolaga kuchli motivatsiya beradi: «Men yolg‘iz emasman, bu til juda qiziq ekan!»') ?></p>
                    </div>
                </div>
            </div>

            <div class="pp-legal-actions">
                <a href="/dashboard" class="btn btn-primary"><?= icon('arrow-left', '', 16) ?> <?= t('O‘quvchi paneliga qaytish') ?></a>
                <a href="/" class="btn btn-outline"><?= icon('registon', '', 16) ?> <?= t('Bosh sahifa') ?></a>
            </div>
        </div>
    </div>
</div>
