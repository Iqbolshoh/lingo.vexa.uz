<?php

declare(strict_types=1);

/**
 * Schema v3 content: the platform is for everyone who wants to learn Uzbek
 * (kids abroad, adults, tourists), so existing courses get audience-neutral copy
 * and a "Sayohatchilar uchun" (Uzbek for travellers) survival course is added.
 * Idempotent like seed_v2_content().
 */
function seed_v3_content(PDO $pdo): void
{
    $pdo->exec("
        UPDATE courses SET age_range = 'Hamma uchun · 7+',
            description = 'O‘zbek tilini noldan boshlovchilar uchun interaktiv, o‘yinli kurs: bolalar ham, kattalar ham. Har dars: mikro-sahna, ovozli lug‘at, o‘qish, o‘yin, mashq va test.'
        WHERE id = 1 AND description LIKE 'AQShda ulg‘ayayotgan%'
    ");
    $pdo->exec("
        UPDATE courses SET age_range = 'Hamma uchun · 7+',
            description = 'O‘zbekiston madaniyatini qiziqib o‘rganamiz: milliy taomlar, bayramlar, mehmondo‘stlik, qadimiy shaharlar va kiyimlar — Amerika va boshqa madaniyatlar bilan solishtirib. Xorijdagi oilalar va sayyohlar uchun birdek qiziq.'
        WHERE title = 'Ikki madaniyat ko‘prigi' AND description LIKE 'O‘zbekiston va Amerika madaniyatini%'
    ");

    $exists = (int) $pdo->query("SELECT count(*) FROM courses WHERE title = 'Sayohatchilar uchun o‘zbek tili'")->fetchColumn();
    if ($exists > 0) {
        return;
    }

    $pdo->prepare("
        INSERT INTO courses (title, subtitle, level, age_range, description, status, category, icon, theme, sort_order, created_at)
        VALUES (?, ?, 'A0', 'Sayyohlar va kattalar', ?, 'published', 'language', 'map-pin', 'emerald', 3, datetime('now'))
    ")->execute([
        'Sayohatçilar uçun özbek tili',
        'Uzbek for travellers: bozor, taksi, çoyxona, mehmonxona',
        'Özbekistonga sayohatga keladiganlar uçun eng kerakli iboralar: salomlaşiş, narx söraş va savdolaşiş, taksida yöl körsatiş, çoyxonada buyurtma beriş, mehmonxona va yordam söraş. Each lesson explains phrases in English too.',
    ]);
    $courseId = (int) $pdo->lastInsertId();

    foreach (travel_course_lessons() as $position => $l) {
        $seq = (int) $pdo->query('SELECT COALESCE(MAX(sequence_number), 0) + 1 FROM lessons')->fetchColumn();
        $pdo->prepare('
            INSERT INTO lessons (sequence_number, course_id, position, title, title_en, objective, duration_min, summary,
                                 passing_score, status, icon, reading_uz, reading_en, culture_title, culture_note)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 80, \'published\', ?, ?, ?, ?, ?)
        ')->execute([
            $seq, $courseId, $position + 1, $l['title'], $l['title_en'], $l['objective'], $l['duration'], $l['summary'],
            $l['icon'], $l['reading_uz'], $l['reading_en'], $l['culture_title'], $l['culture_note'],
        ]);
        $lessonId = (int) $pdo->lastInsertId();

        $vocab = $pdo->prepare("INSERT INTO vocabulary (lesson_id, word_uz, word_en, pronunciation, icon, example) VALUES (?, ?, ?, ?, '', ?)");
        foreach ($l['vocab'] as $v) {
            $vocab->execute([$lessonId, $v[0], $v[1], $v[2], $v[3]]);
        }

        $pdo->prepare('INSERT INTO quizzes (lesson_id, title, pass_score) VALUES (?, ?, 80)')
            ->execute([$lessonId, $l['title'] . ' — Yakuniy Test']);
        add_v2_questions($pdo, (int) $pdo->lastInsertId(), $l['quiz']);
    }
}

function travel_course_lessons(): array
{
    return [
        [
            'title' => 'Birinçi kun: salom va rahmat',
            'title_en' => 'Day one: hello & thank you',
            'icon' => 'message-square',
            'duration' => 5,
            'objective' => 'Salomlaşiş, minnatdorçilik bildiriş, keçirim söraş va «tuşunmadim» deyiş.',
            'summary' => 'Sayohatning birinçi kunida kerak böladigan 6 ta sehrli ibora. Six magic phrases for your first day in Uzbekistan.',
            'reading_uz' => "Assalomu alaykum!\nMen sayyohman.\nKechirasiz, tuşunmadim.\nIltimos, sekinroq gapiring.\nKatta rahmat! Xayr!",
            'reading_en' => "Hello!\nI am a tourist.\nSorry, I didn't understand.\nPlease speak more slowly.\nThank you very much! Goodbye!",
            'culture_title' => 'Qöl köksida',
            'culture_note' => 'O‘zbekistonda salomlashganda o‘ng qo‘lni ko‘krakka qo‘yish — samimiy hurmat belgisi. Erkaklar odatda qo‘l berib ko‘rishadi; ayol bilan salomlashganda, u qo‘l uzatmasa, qo‘lni ko‘krakka qo‘yib bosh egish kifoya. Tip: a hand on the heart is the safest greeting.',
            'vocab' => [
                ['Assalomu alaykum', 'Hello (formal, respectful)', 'As-sa-LO-mu a-LAY-kum', 'Assalomu alaykum, aka!'],
                ['Rahmat', 'Thank you', 'Rakh-MAT', 'Katta rahmat!'],
                ['Kechirasiz', 'Excuse me / Sorry', 'Ke-chi-RA-siz', 'Keçirasiz, bu qayer?'],
                ['Tushunmadim', 'I didn’t understand', 'Too-shun-MA-dim', 'Keçirasiz, tuşunmadim.'],
                ['Iltimos', 'Please', 'Il-ti-MOS', 'Iltimos, sekinroq.'],
                ['Xayr', 'Goodbye', 'Khayr', 'Xayr, körişgunça!'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => '«Please» özbekça qanday?', 'prompt_en' => 'How do you say "please"?', 'options' => ['Rahmat', 'Iltimos', 'Xayr', 'Salom'], 'correct' => 1, 'explanation' => '«Iltimos» — «Please».'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Tushunmadim', 'options' => ['I am a tourist', 'I didn’t understand', 'Thank you', 'Goodbye'], 'correct' => 1, 'explanation' => '«Tuşunmadim» — «I didn’t understand».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'I am a tourist.', 'answer_text' => 'Men sayyohman', 'options' => ['rahmat', 'siz'], 'explanation' => '«Men sayyohman» — «I am a tourist».'],
                ['type' => 'choice', 'prompt' => 'Birovni töxtatib savol bermoqçisiz. Nima deysiz?', 'prompt_en' => 'You want to stop someone to ask a question. What do you say?', 'options' => ['Xayr', 'Kechirasiz', 'Mazali', 'Qimmat'], 'correct' => 1, 'explanation' => '«Keçirasiz» — «Excuse me».'],
                ['type' => 'fill', 'prompt' => '«Thank you» sözini özbekça yozing', 'prompt_en' => 'Write "thank you" in Uzbek', 'answer_text' => 'rahmat', 'explanation' => '«Rahmat» — «Thank you».'],
            ],
        ],
        [
            'title' => 'Bozorda: neça pul?',
            'title_en' => 'At the bazaar: how much?',
            'icon' => 'coins',
            'duration' => 6,
            'objective' => 'Narx söraş, «qimmat» deyiş va muloyim savdolaşiş.',
            'summary' => 'Çorsu va Siyob bozorlarida savdolaşiş — öyin! Bargaining at the bazaar is part of the fun.',
            'reading_uz' => "Assalomu alaykum! Bu neça pul?\nYigirma ming söm.\nVoy, qimmat! Arzonroq böladimi?\nMayli, ön beş ming.\nYaxshi, olaman. Rahmat!",
            'reading_en' => "Hello! How much is this?\nTwenty thousand sum.\nOh, that's expensive! Can it be cheaper?\nOkay, fifteen thousand.\nGood, I'll take it. Thank you!",
            'culture_title' => 'Savdolaşiş — san’at',
            'culture_note' => 'Özbek bozorlarida narx köpinça «kelişiladi». Tabassum bilan «Arzonroq böladimi?» deb söraş odobsizlik emas, aksinça sotuvçi buni yaxşi köradi. Supermarketlarda esa narx qat’iy. Tip: smile, bargain, and say «rahmat» either way.',
            'vocab' => [
                ['Neça pul?', 'How much?', 'NE-cha pul', 'Bu neça pul?'],
                ['Qimmat', 'Expensive', 'Qim-MAT', 'Voy, qimmat!'],
                ['Arzon', 'Cheap', 'Ar-ZON', 'Arzonroq böladimi?'],
                ['Ming', 'Thousand', 'Ming', 'Ön ming söm.'],
                ['Söm', 'Sum (Uzbek currency)', 'Sohm', 'Yigirma ming söm.'],
                ['Olaman', 'I’ll take it / I’ll buy', 'O-la-MAN', 'Yaxşi, olaman!'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Narxni qanday söraysiz?', 'prompt_en' => 'How do you ask the price?', 'options' => ['Qayerda?', 'Neça pul?', 'Kim?', 'Qachon?'], 'correct' => 1, 'explanation' => '«Neça pul?» — «How much?».'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Qimmat', 'options' => ['Cheap', 'Tasty', 'Expensive', 'Big'], 'correct' => 2, 'explanation' => '«Qimmat» — «Expensive».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'How much is this?', 'answer_text' => 'Bu neça pul', 'options' => ['qimmat', 'olaman'], 'explanation' => '«Bu necha pul?» — «How much is this?».'],
                ['type' => 'choice', 'prompt' => '«Ming» neçaga teng?', 'prompt_en' => 'What number is «ming»?', 'options' => ['10', '100', '1 000', '1 000 000'], 'correct' => 2, 'explanation' => '«Ming» — 1 000.'],
                ['type' => 'fill', 'prompt' => '«Cheap» sözini özbekça yozing', 'prompt_en' => 'Write "cheap" in Uzbek', 'answer_text' => 'arzon', 'explanation' => '«Arzon» — «Cheap».'],
            ],
        ],
        [
            'title' => 'Taksida: öngga, çapga, töxtang',
            'title_en' => 'In a taxi: right, left, stop',
            'icon' => 'map-pin',
            'duration' => 5,
            'objective' => 'Haydovçiga manzil va yönalişni ayta oliş.',
            'summary' => 'Yandex Go yoki oddiy taksi — baribir yöl körsatiş kerak. Directions every traveller needs.',
            'reading_uz' => "Registonga boring, iltimos.\nTo‘g‘riga yuring.\nKeyin çapga buriling.\nShu yerda töxtang.\nRahmat, aka!",
            'reading_en' => "To the Registan, please.\nGo straight.\nThen turn left.\nStop here.\nThank you, brother!",
            'culture_title' => '«Aka» va «opa»',
            'culture_note' => 'Özbekistonda notaniş erkakka «aka» (aka-uka, older brother), ayolga «opa» (older sister) deb murojaat qilinadi. Haydovçiga «Rahmat, aka!» desangiz, darhol döst bölib qolasiz. Tip: «aka» and «opa» are polite, warm ways to address strangers.',
            'vocab' => [
                ['Öngga', 'To the right', 'Ohn-GA', 'Öngga buriling.'],
                ['Chapga', 'To the left', 'Chap-GA', 'Çapga buriling.'],
                ['Töğriga', 'Straight ahead', 'Tohgh-ri-GA', 'Töğriga yuring.'],
                ['Töxtang', 'Stop (please)', 'Tohkh-TANG', 'Şu yerda töxtang.'],
                ['Şu yerda', 'Here', 'Shoo yer-DA', 'Şu yerda töxtang.'],
                ['Aka', 'Brother (polite address to a man)', 'A-KA', 'Rahmat, aka!'],
            ],
            'quiz' => [
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Chapga', 'options' => ['Right', 'Left', 'Straight', 'Stop'], 'correct' => 1, 'explanation' => '«Chapga» — «To the left».'],
                ['type' => 'choice', 'prompt' => 'Haydovçini töxtatiş uçun nima deysiz?', 'prompt_en' => 'How do you ask the driver to stop?', 'options' => ['Yuring', 'Töxtang', 'Boring', 'Keling'], 'correct' => 1, 'explanation' => '«Töxtang» — «Stop».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'Stop here.', 'answer_text' => 'Şu yerda töxtang', 'options' => ['chapga', 'aka'], 'explanation' => '«Şu yerda töxtang» — «Stop here».'],
                ['type' => 'choice', 'prompt' => 'Notaniş erkakka qanday murojaat qilinadi?', 'prompt_en' => 'How do you politely address an unknown man?', 'options' => ['Opa', 'Aka', 'Buvi', 'Uka'], 'correct' => 1, 'explanation' => '«Aka» — erkakka hurmatli murojaat.'],
                ['type' => 'fill', 'prompt' => '«To the right» özbekça qanday? (ö ...)', 'prompt_en' => 'Write "to the right" in Uzbek', 'answer_text' => 'öngga', 'explanation' => '«Öngga» — «To the right».'],
            ],
        ],
        [
            'title' => 'Çoyxonada: oş va çoy',
            'title_en' => 'At the teahouse: plov & tea',
            'icon' => 'heart',
            'duration' => 6,
            'objective' => 'Taom buyurtma qiliş, suv yoki çoy söraş va hisobni söraş.',
            'summary' => 'Çoyxona — özbek hayotining yuragi. Order like a local and ask for the bill.',
            'reading_uz' => "Menyu bormi?\nBitta oş va ikkita somsa bering.\nBir çoynak kök çoy, iltimos.\nJuda mazali ekan!\nHisobni keltiring, iltimos.",
            'reading_en' => "Is there a menu?\nOne plov and two samsas, please.\nA pot of green tea, please.\nIt's really delicious!\nThe bill, please.",
            'culture_title' => 'Çoy uç marta qaytariladi',
            'culture_note' => 'Çoyxonada çoy damlangandan keyin piyolaga quyib, yana çoynakka uç marta qaytariladi — şunda çoy yaxşi damlanadi. Bu odatni körsangiz, hayron qolmang! Tip: in many places the service charge (10–15%) is already in the bill.',
            'vocab' => [
                ['Menyu', 'Menu', 'Men-YU', 'Menyu bormi?'],
                ['Bering', 'Give (me), please', 'Be-RING', 'Bitta oş bering.'],
                ['Suv', 'Water', 'Soov', 'Bir şişa suv, iltimos.'],
                ['Choynak', 'Teapot', 'Choy-NAK', 'Bir çoynak çoy.'],
                ['Mazali', 'Delicious', 'Ma-za-LEE', 'Juda mazali!'],
                ['Hisob', 'The bill', 'Hi-SOB', 'Hisobni keltiring.'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Hisobni qanday söraysiz?', 'prompt_en' => 'How do you ask for the bill?', 'options' => ['Menyu bormi?', 'Hisobni keltiring', 'Suv bering', 'Juda mazali'], 'correct' => 1, 'explanation' => '«Hisobni keltiring» — «Bring the bill».'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Suv', 'options' => ['Tea', 'Bread', 'Water', 'Milk'], 'correct' => 2, 'explanation' => '«Suv» — «Water».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'One plov, please.', 'answer_text' => 'Bitta oş bering', 'options' => ['suv', 'hisob'], 'explanation' => '«Bitta oş bering» — «One plov, please».'],
                ['type' => 'choice', 'prompt' => 'Taom juda yoqdi. Nima deysiz?', 'prompt_en' => 'You loved the food. What do you say?', 'options' => ['Qimmat', 'Juda mazali!', 'Töxtang', 'Tushunmadim'], 'correct' => 1, 'explanation' => '«Juda mazali!» — «Really delicious!».'],
                ['type' => 'fill', 'prompt' => '«Water» sözini özbekça yozing', 'prompt_en' => 'Write "water" in Uzbek', 'answer_text' => 'suv', 'explanation' => '«Suv» — «Water».'],
            ],
        ],
        [
            'title' => 'Mehmonxona va yordam',
            'title_en' => 'Hotel & asking for help',
            'icon' => 'shield-check',
            'duration' => 5,
            'objective' => 'Mehmonxonada xona söraş, yöl söraş va kerak bölsa yordam çaqiriş.',
            'summary' => 'Xona, kalit, hojatxona qayerda, yordam bering — tinç sayohat uçun muhim sözlar.',
            'reading_uz' => "Böş xona bormi?\nMen ikki keça qolaman.\nKechirasiz, hojatxona qayerda?\nMenga yordam bering, iltimos.\nShifokor kerak!",
            'reading_en' => "Is there a free room?\nI'll stay two nights.\nExcuse me, where is the toilet?\nPlease help me.\nI need a doctor!",
            'culture_title' => 'Favqulodda raqamlar',
            'culture_note' => 'Özbekistonda: 101 — öt öçiruvçilar, 102 — politsiya, 103 — tez yordam, 112 — yagona favqulodda xizmat. Emergency numbers: 112 works from any phone. Odamlar odatda yordam berişga juda tayyor — «Yordam bering!» deyişdan uyalmang.',
            'vocab' => [
                ['Xona', 'Room', 'Kho-NA', 'Böş xona bormi?'],
                ['Kalit', 'Key', 'Ka-LIT', 'Kalitni bering.'],
                ['Qayerda?', 'Where is…?', 'Qa-yer-DA', 'Metro qayerda?'],
                ['Hojatxona', 'Toilet / restroom', 'Ho-jat-kho-NA', 'Hojatxona qayerda?'],
                ['Yordam bering', 'Help me, please', 'Yor-DAM be-RING', 'Iltimos, yordam bering!'],
                ['Shifokor', 'Doctor', 'Shi-fo-KOR', 'Şifokor kerak.'],
            ],
            'quiz' => [
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Yordam bering', 'options' => ['Give me the key', 'Help me', 'Where is it?', 'Good night'], 'correct' => 1, 'explanation' => '«Yordam bering» — «Help me».'],
                ['type' => 'choice', 'prompt' => '«Where?» özbekça qanday?', 'prompt_en' => 'How do you say "where?"', 'options' => ['Qachon?', 'Kim?', 'Qayerda?', 'Necha?'], 'correct' => 2, 'explanation' => '«Qayerda?» — «Where?».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'Where is the toilet?', 'answer_text' => 'Hojatxona qayerda', 'options' => ['xona', 'kalit'], 'explanation' => '«Hojatxona qayerda?»'],
                ['type' => 'choice', 'prompt' => 'Yagona favqulodda xizmat raqami qaysi?', 'prompt_en' => 'Which is the single emergency number?', 'options' => ['911', '112', '999', '100'], 'correct' => 1, 'explanation' => 'Özbekistonda yagona raqam — 112.'],
                ['type' => 'fill', 'prompt' => '«Room» sözini özbekça yozing', 'prompt_en' => 'Write "room" in Uzbek', 'answer_text' => 'xona', 'explanation' => '«Xona» — «Room».'],
            ],
        ],
        [
            'title' => 'Raqamlar, pul va vaqt',
            'title_en' => 'Numbers, money & time',
            'icon' => 'hash',
            'duration' => 6,
            'objective' => 'Katta raqamlarni (yuz, ming) tuşuniş va soatni söraş.',
            'summary' => 'Sömda narxlar katta — 50 000, 120 000. Learn to hear big numbers and ask the time.',
            'reading_uz' => "Soat neça böldi?\nSoat ön bir.\nPoyezd soat uçda jönaydi.\nChipta ellik ming söm.\nMana, yuz ming.",
            'reading_en' => "What time is it?\nIt's eleven o'clock.\nThe train leaves at three.\nThe ticket is fifty thousand sum.\nHere you are, one hundred thousand.",
            'culture_title' => 'Afrosiyob poyezdi',
            'culture_note' => 'Toshkentdan Samarqandga «Afrosiyob» tezyurar poyezdi bilan atigi 2 soatda yetib borasiz. Chiptani oldindan oling — ayniqsa bahor va kuzda tez tugaydi. Tip: prices in sum have many zeros; «ming» (thousand) is the word you will hear most.',
            'vocab' => [
                ['Yuz', 'Hundred', 'Yooz', 'Yuz ming söm.'],
                ['Ellik', 'Fifty', 'El-LIK', 'Ellik ming söm.'],
                ['Soat neça?', 'What time is it?', 'So-AT ne-CHA', 'Keçirasiz, soat neça?'],
                ['Chipta', 'Ticket', 'Chip-TA', 'Bitta çipta bering.'],
                ['Poyezd', 'Train', 'Po-YEZD', 'Poyezd qaçon jönaydi?'],
                ['Mana', 'Here you are', 'Ma-NA', 'Mana, pul.'],
            ],
            'quiz' => [
                ['type' => 'listen', 'prompt' => 'Tinglang va raqamni toping', 'prompt_en' => 'Listen and pick the number', 'audio_text' => 'Ellik ming', 'options' => ['5 000', '15 000', '50 000', '500 000'], 'correct' => 2, 'explanation' => '«Ellik ming» — 50 000.'],
                ['type' => 'choice', 'prompt' => 'Vaqtni qanday söraysiz?', 'prompt_en' => 'How do you ask the time?', 'options' => ['Neça pul?', 'Soat neça?', 'Qayerda?', 'Kim?'], 'correct' => 1, 'explanation' => '«Soat necha?» — «What time is it?».'],
                ['type' => 'choice', 'prompt' => '«Yuz ming» neçaga teng?', 'prompt_en' => 'What is «yuz ming»?', 'options' => ['1 000', '10 000', '100 000', '1 000 000'], 'correct' => 2, 'explanation' => '«Yuz» — 100, «ming» — 1 000, demak 100 000.'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'One ticket, please.', 'answer_text' => 'Bitta çipta bering', 'options' => ['poyezd', 'mana'], 'explanation' => '«Bitta çipta bering».'],
                ['type' => 'fill', 'prompt' => '«Ticket» sözini özbekça yozing', 'prompt_en' => 'Write "ticket" in Uzbek', 'answer_text' => 'chipta', 'explanation' => '«Çipta» — «Ticket».'],
            ],
        ],
    ];
}
