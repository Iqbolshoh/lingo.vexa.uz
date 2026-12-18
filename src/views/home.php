<link rel="stylesheet" href="/assets/pages-public.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-public.css') ?>">
<div class="pp-home">
<section class="hero-section registon-hero">
    <div class="registon-pattern-overlay"></div>
    <div class="container hero-inner">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="badge-icon-wrap"><?= icon('registon', 'icon-registon-svg', 18) ?></span>
                <span><?= t('Bolalar, kattalar va sayyohlar — özbek tilini örganmoqçi bölgan hamma uçun') ?></span>
            </div>
            <h1 class="hero-title">
                <?= t('Özbek tili — <span class="text-gradient-registon">sehrli sarguzaştga</span> aylanadi!') ?>
            </h1>
            <p class="hero-subtitle">
                <?= t('Samarqand va Buxoro ruhida yaratilgan zamonaviy onlayn maktab. Xorijda ulğayayotgan farzandingiz, Özbekistonga sayohatga otlangan mehmon yoki tilni noldan boşlagan katta yoşli — har kim 3–5 daqiqalik darslar, ovozli maşqlar va jonli muloqot bilan özbekça gapira boşlaydi.') ?>
            </p>

            <div class="hero-cta-group">
                <a href="/register" class="btn btn-primary btn-lg pulse-hover">
                    <?= icon('sparkles', '', 20) ?> <?= t('Darslarni boşlaş') ?>
                </a>
                <a href="/login" class="btn btn-secondary btn-lg">
                    <?= icon('play', '', 18) ?> <?= t('Tizimga kiriş') ?>
                </a>
            </div>

            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number"><?= t('3–5 daqiqa') ?></span>
                    <span class="stat-label"><?= t('Mikro-dars formati') ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?= t('80% qoidasi') ?></span>
                    <span class="stat-label"><?= t('Interaktiv test nazorati') ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">Zoom Live</span>
                    <span class="stat-label"><?= t('Ustoz bilan jonli suhbat') ?></span>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-card-stack">
                <div class="mascot-hero-wrap" id="heroMascotWrap" style="cursor:pointer;" title="<?= t('Lingo bilan gaplaşiş uçun bosing!') ?>">
                    <?= mascot('welcome', 120, 'hero-owl', ['id' => 'heroOwlMascot']) ?>
                    <div class="mascot-speech-bubble" id="heroSpeechBubble">
                        <?= t('«Assalomu alaykum! Men <strong>Lingo</strong> — sizning özbek tili döstingizman. Birga örganamiz!»') ?>
                    </div>
                </div>

                <div class="hero-interactive-card registon-arch-card">
                    <div class="arch-top-ornament">
                        <?= icon('registon', 'arch-icon', 28) ?>
                    </div>
                    <div class="card-top-bar">
                        <span class="card-chip"><?= t('NAMUNAVIY SÖZ') ?></span>
                        <span class="card-level"><?= t('A0 / Boşlanğiç') ?></span>
                    </div>
                    <h3 class="card-uz-word" id="heroWord">Salom!</h3>
                    <p class="card-pronounce"><?= t('Talaffuz:') ?> <em>[Sah-lom]</em></p>
                    <p class="card-en-meaning">English: <strong>Hello / Hi</strong></p>
                    <div class="card-audio-action">
                        <button class="btn-voice" onclick="speakUzbek('Salom, xush kelibsiz!')" title="<?= t('Ovozni eşitiş') ?>">
                            <?= icon('volume-2', '', 16) ?> <?= t('Ovozli eşitiş') ?>
                        </button>
                        <button class="btn-voice btn-voice-mic" type="button" data-check-speech="Salom" title="<?= t('Talaffuzni sinaş') ?>">
                            <?= icon('mic', '', 16) ?> <?= t('Özingiz ayting') ?>
                        </button>
                    </div>
                    <div class="card-example">
                        «Salom, mening döstim!»
                    </div>
                </div>

                <div class="floating-badge badge-trophy">
                    <?= icon('trophy', '', 18) ?> <span><?= t('80%+ ball — keyingi dars oçildi!') ?></span>
                </div>
                <div class="floating-badge badge-zoom">
                    <?= icon('video', '', 18) ?> <span><?= t('Jonli Zoom • Toşkent, Yevropa, AQŞ vaqtida') ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Muammo va Yechim -->
<!-- Kimlar uchun -->
<section class="section" id="kimlar-uchun">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag"><?= t('KIMLAR UÇUN?') ?></span>
            <h2 class="section-title"><?= t('Özbek tilini örganmoqçi bölgan hamma uçun') ?></h2>
            <p class="section-desc"><?= t('Uzbek for everyone — kids, adults and travellers. Har bir söz ovoz va inglizça tarjima bilan.') ?></p>
        </div>
        <div class="feature-trio">
            <?php foreach ([
                ['users', 'tone-lapis', t('Xorijdagi oilalar'), t('AQŞ, Yevropa, Koreya yoki Rossiyada ulğayayotgan farzandlar ona tilini öyin orqali örganadi va buvisi bilan özbekça gaplaşadi.')],
                ['map-pin', 'tone-emerald', t('Sayyohlar'), t('Samarqand, Buxoro, Xivaga sayohatdan oldin: bozorda savdolaşiş, taksi, çoyxona va mehmonxona iboralari.')],
                ['book-open', 'tone-gold', t('Kattalar'), t('Işi, oilasi yoki qiziqişi uçun özbek tilini noldan boşlayotganlar — kuniga 5 daqiqa yetarli.')],
                ['heart', 'tone-ruby', t('Madaniyat ixlosmandlari'), t('Oş, non, Navröz, mehmondöstlik va qadimiy şaharlar — til bilan birga madaniyatni ham his qilasiz.')],
            ] as [$ico, $tone, $h, $p]): ?>
                <div class="feature-box <?= $tone ?>">
                    <span class="stat-ico"><?= icon($ico, '', 22) ?></span>
                    <h3><?= $h ?></h3>
                    <p><?= $p ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-problem-solution" id="muammo">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag"><?= t('MUAMMO VA YEÇIM') ?></span>
            <h2 class="section-title"><?= t('Nega özbek tilini örganiş qiyin tuyuladi?') ?></h2>
            <p class="section-desc"><?= t('Bolalar, kattalar va sayyohlar uçun bir xil qulay, qisqa va qiziqarli ta’lim modeli') ?></p>
        </div>

        <div class="problem-solution-grid">
            <div class="card-problem">
                <div class="card-icon red-icon">
                    <?= icon('x-circle', '', 28) ?>
                </div>
                <h3><?= t('Eski an’anaviy usul') ?></h3>
                <ul class="comparison-list">
                    <li><?= t('40–60 daqiqalik zerikarli grammatika qoidalari') ?></li>
                    <li><?= t('Özbek tili uçun sifatli onlayn materiallar juda kam') ?></li>
                    <li><?= t('Darslikdagi sözlar bozorda, taksida, mehmonda işlatilmaydi') ?></li>
                    <li><?= t('Örganuvçi öz rivojlanişini köra olmaydi') ?></li>
                </ul>
            </div>

            <div class="card-solution">
                <div class="card-icon green-icon">
                    <?= icon('check-circle', '', 28) ?>
                </div>
                <h3><?= t('LingoUz zamonaviy yeçimi') ?></h3>
                <ul class="comparison-list">
                    <li><?= t('<strong>3–5 daqiqalik mikro-darslar:</strong> animatsiya va rangli tasvirlar') ?></li>
                    <li><?= t('<strong>Öyinlaştirilgan maşqlar:</strong> sözlarni moslaştiriş va flesh-kartalar') ?></li>
                    <li><?= t('<strong>80% Content Locking:</strong> mavzuni özlaştirmay keyingi darsga ötmaydi') ?></li>
                    <li><?= t('<strong>Hayotiy mavzular:</strong> oila, bozor, çoyxona, sayohat, bayramlar va madaniyat') ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Metodika: 4 qadamli o'quv sikli -->
<section class="section section-methodology" id="metodika">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag"><?= t('TA’LIM METODIKASI') ?></span>
            <h2 class="section-title"><?= t('Darslar qanday tizimda ötiladi?') ?></h2>
            <p class="section-desc"><?= t('Har bir dars — qisqa, qiziqarli va ölçanadigan bosqiçlar zanjiri. Öynab örganasiz, natijangizni har kuni körasiz.') ?></p>
        </div>

        <div class="feature-trio">
            <?php foreach ([
                ['video', 'tone-lapis', t('Mikro-sahna'), t('3–5 daqiqalik qisqa sahna: Lingo iboralarni aytadi, siz takrorlaysiz.')],
                ['volume-2', 'tone-gold', t('Ovozli luğat'), t('Ağdariluvçi kartalar, talaffuz va misol gaplar — har biri ovoz bilan.')],
                ['message-square', 'tone-emerald', t('Öqiş + «Bilasizmi?»'), t('Qisqa hikoya gapma-gap öqiladi, yonida özbek madaniyati haqida qiziq fakt.')],
                ['coins', 'tone-ruby', t('Öyin va tangalar'), t('Juftlik öyini, tangalar, XP, ketma-ket kunlar olovi va nişonlar.')],
                ['layers', 'tone-lapis', t('Englify uslubidagi maşq'), t('Tinglab top, söz bloklaridan gap tuz, özbekça yoz — darhol javob bilan.')],
                ['trophy', 'tone-gold', t('80% test va diplom'), t('Testdan 80%+ — keyingi dars oçiladi. Kurs oxirida diplom çop etiladi.')],
                ['video', 'tone-emerald', t('Haftalik Zoom'), t('Ustoz bilan jonli suhbat; vaqt Toşkent, Yevropa va AQŞ böyiça avtomatik körsatiladi.')],
                ['shield-check', 'tone-ruby', t('Şaxsiy kuzatuv'), t('Har bir dars natijasi va özlaştiriş foizi sizga ham, ustozga ham, ota-onaga ham körinadi.')],
            ] as [$ico, $tone, $h, $p]): ?>
                <div class="feature-box <?= $tone ?>">
                    <span class="stat-ico"><?= icon($ico, '', 22) ?></span>
                    <h3><?= $h ?></h3>
                    <p><?= $p ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Kurslar -->
<section class="section section-lessons" id="darslar">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag"><?= t('KURSLAR') ?></span>
            <h2 class="section-title"><?= t('Nimalarni örganasiz?') ?></h2>
            <p class="section-desc"><?= t('Hozirça :lessons ta dars, :words ta söz va :exercises ta maşq.', ['lessons' => $stats['lessons'], 'words' => $stats['words'], 'exercises' => $stats['exercises']]) ?> <?= t('Ustozlar har hafta yangi darslar qöşib boradi.') ?></p>
        </div>

        <div class="course-grid">
            <?php foreach ($courses as $c): ?>
                <div class="course-card theme-<?= e($c['theme']) ?>">
                    <div class="course-cover">
                        <div class="cover-tags"><span class="tag"><?= e($c['level']) ?></span><span class="tag"><?= count($c['lessons']) ?> <?= t('dars') ?></span></div>
                        <div class="cover-ico"><?= icon($c['icon'], '', 26) ?></div>
                        <h3><?= e(loc($c, 'title')) ?></h3>
                        <?php if (!empty($c['subtitle'])): ?><p><?= e(loc($c, 'subtitle')) ?></p><?php endif; ?>
                    </div>
                    <div class="course-body">
                        <ul class="lock-list" style="margin-top:0">
                            <?php foreach (array_slice($c['lessons'], 0, 6) as $l): ?>
                                <li><?= icon($l['icon'], '', 16) ?> <span style="flex:1"><?= e(loc($l, 'title')) ?></span> <span class="small muted"><?= (int) $l['duration_min'] ?> <?= t('daq') ?></span></li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="/register" class="btn btn-primary btn-block"><?= icon('play', '', 16) ?> <?= t('Bepul boşlaş') ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($culture): ?>
<!-- Madaniyat burchagi -->
<section class="section" id="madaniyat">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag"><?= t('MADANIYAT BURÇAGI') ?></span>
            <h2 class="section-title"><?= t('Ildizlarini faxr bilan örganadi') ?></h2>
            <p class="section-desc"><?= t('Oş nega YUNESKO merosi? Nonni nega teskari qöymaymiz? Navröz va Thanksgiving qançalik öxşaş? Ikki madaniyat — bitta köprik.') ?></p>
        </div>
        <div class="culture-strip">
            <?php foreach ($culture as $l): ?>
                <div class="culture-tile">
                    <div class="ct-ico"><?= icon($l['icon'], '', 24) ?></div>
                    <h3><?= e(is_en() ? $l['title_en'] : $l['title']) ?></h3>
                    <div class="ct-en"><?= e(is_en() ? $l['title'] : $l['title_en']) ?></div>
                    <p><?= e(loc($l, 'culture_title') ? loc($l, 'culture_title') . ' — ' : '') ?><?= e(mb_strimwidth(loc($l, 'culture_note'), 0, 120, '…')) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Interaktiv namunaviy lug'at -->
<section class="section section-demo-interactive">
    <div class="container">
        <div class="demo-box registon-mosaic-box">
            <div class="demo-header">
                <span class="badge-pill"><?= icon('volume-2', '', 14) ?> <?= t('TALAFUZ SINOVI') ?></span>
                <h2><?= t('Sözlarni ovozli eşitib köring!') ?></h2>
                <p><?= t('Quyidagi kartoçkalarni bosing va özbekça talaffuzni tinglang:') ?></p>
            </div>

            <div class="vocab-interactive-grid">
                <?php foreach ($sampleVocab as $v): ?>
                    <div class="vocab-demo-card" data-speak="<?= e($v['word_uz']) ?>" role="button" tabindex="0">
                        <div class="vocab-word"><?= e($v['word_uz']) ?></div>
                        <div class="vocab-phonetic">[<?= e($v['pronunciation']) ?>]</div>
                        <div class="vocab-en"><?= e($v['word_en']) ?></div>
                        <button class="btn-play-voice" type="button"><?= icon('volume-2', '', 14) ?> <?= t('Tinglaş') ?></button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>



<!-- FAQ Ota-onalar uchun -->
<section class="section section-faq" id="faq">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-tag"><?= t('SAVOL-JAVOBLAR') ?></span>
            <h2 class="section-title"><?= t('Köp beriladigan savollar') ?></h2>
        </div>

        <div class="faq-list">
            <details class="faq-item">
                <summary class="faq-question">
                    <span><?= t('Men özbek tilini umuman bilmayman. Kurs mos keladimi?') ?></span>
                    <span class="faq-toggle">+</span>
                </summary>
                <div class="faq-answer">
                    <?= t('<p>Ha, albatta! Kurslar A0 darajasidan — noldan boşlanadi. Har bir söz ovoz, talaffuz va inglizça tarjima bilan beriladi. Bolalar ham, kattalar ham, Özbekistonga sayohatga kelayotgan xorijliklar ham bemalol örganadi.</p>') ?>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span><?= t('80% content locking qoidasi nima degani?') ?></span>
                    <span class="faq-toggle">+</span>
                </summary>
                <div class="faq-answer">
                    <?= t('<p>Har bir dars oxirida 5–7 ta qiziqarli savol böladi: tinglab topiş, gap tuziş, söz yoziş va variant tanlaş. Kamida 80% töplanmagunça keyingi dars oçilmaydi. Agar 80% dan kam töplasa, tizim: «Yana bir bor urinib kör!» deb darsni qayta örganişni taklif qiladi.</p>') ?>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span><?= t('Darslar uçun qanday qurilma kerak?') ?></span>
                    <span class="faq-toggle">+</span>
                </summary>
                <div class="faq-answer">
                    <?= t('<p>Istalgan planşet (iPad), noutbuk yoki smartfon yetarli. Heç qanday murakkab dastur örnatiş şart emas, barçasi brauzer orqali işlaydi.</p>') ?>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span><?= t('Jonli Zoom darslari qaçon böladi?') ?></span>
                    <span class="faq-toggle">+</span>
                </summary>
                <div class="faq-answer">
                    <?= t('<p>Ustoz jadvalni oldindan e’lon qiladi va vaqt Toşkent, Yevropa va AQŞ böyiça körsatiladi. Darsda ötilgan mavzular böyiça qisqa öyinlar va suhbatlar böladi.</p>') ?>
                </div>
            </details>

            <details class="faq-item">
                <summary class="faq-question">
                    <span><?= t('Bolaning şaxsiy ma’lumotlari qançalik xavfsiz?') ?></span>
                    <span class="faq-toggle">+</span>
                </summary>
                <div class="faq-answer">
                    <?= t('<p>Biz AQŞning COPPA (Children\'s Online Privacy Protection Act) qoidalariga rioya qilamiz. Bolaning familiyasi, uy manzili yoki telefon raqami talab qilinmaydi. Profil uçun taxallus (nickname) yetarli.</p>') ?>
                </div>
            </details>
        </div>
    </div>
</section>

<!-- Boshlash va ro‘yxatdan o‘tish -->
<section class="section section-cta">
    <div class="container text-center">
        <div class="registon-portal-card pp-cta-card">
            <span class="section-tag tag-white"><?= t('BOŞLAŞ') ?></span>
            <h2 class="title-white"><?= t('Özbek tilini bugunoq örganişni boşlang!') ?></h2>
            <p class="desc-white"><?= t('Bepul hisob yarating va birinçi interaktiv darsingizga hoziroq kiring.') ?></p>
            <a href="/register" class="btn btn-accent btn-xl">
                <?= icon('arrow-right', '', 20) ?> <?= t('Röyxatdan ötiş') ?>
            </a>
        </div>
    </div>
</section>
</div>
