<?php

declare(strict_types=1);

/**
 * Schema v2 content: course catalogue metadata, reading texts and culture notes
 * for the starter course, Englify-style exercises (listen / build / fill) and the
 * "Ikki madaniyat ko‘prigi" culture course (food, holidays, cities, manners).
 *
 * Idempotent: every insert is guarded, so re-running never duplicates rows.
 */
function seed_v2_content(PDO $pdo): void
{
    if ((int) $pdo->query('SELECT count(*) FROM courses')->fetchColumn() === 0) {
        require_once __DIR__ . '/content.php';
        seed_initial_data($pdo);
    }

    $pdo->exec("
        UPDATE courses SET
            title = 'O‘zbek tili: Ilk qadamlar',
            subtitle = 'Salomlashish, oila, raqamlar, ranglar va mevalar',
            category = 'language',
            icon = 'book-open',
            theme = 'lapis',
            sort_order = 1,
            level = 'A0–A1',
            description = 'AQShda ulg‘ayayotgan bolalar uchun interaktiv, o‘yinli boshlang‘ich o‘zbek tili kursi. Har dars: mikro-sahna, lug‘at, o‘qish, o‘yin va test.'
        WHERE id = 1
    ");

    $starter = [
        1 => [
            'icon' => 'message-square',
            'reading_uz' => "Salom! Mening ismim Ali.\nMen Nyu-Yorkda yaşayman.\nBu mening döstim Laylo.\nLaylo: «Assalomu alaykum, ustoz!»\nUstoz: «Va alaykum assalom! Xuş kelibsiz!»",
            'reading_en' => "Hello! My name is Ali.\nI live in New York.\nThis is my friend Laylo.\nLaylo: \"Peace be upon you, teacher!\"\nTeacher: \"And peace upon you! Welcome!\"",
            'culture_title' => 'Qöl köksida salom',
            'culture_note' => 'Özbekistonda kattalar bilan salomlaşganda öng qöl kökrakka qöyiladi va biroz egiladi. Bu — hurmat belgisi. Amerikada esa köpinça qöl siqib yoki «High five» qilib salomlaşiladi.',
            'extra' => [
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Rahmat', 'options' => ['Thank you', 'Hello', 'Goodbye', 'Welcome'], 'correct' => 0, 'explanation' => '«Rahmat» — «Thank you».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'My name is Ali.', 'answer_text' => 'Mening ismim Ali', 'options' => ['Salom', 'sizning', 'Xayr'], 'explanation' => '«Mening ismim Ali» — «My name is Ali».'],
            ],
        ],
        2 => [
            'icon' => 'users',
            'reading_uz' => "Bu mening oilam.\nDadam şifokor, oyim öqituvçi.\nMening akam va singlim bor.\nYakshanba kuni buvimnikiga boramiz.\nBuvim bizga çoy quyib beradi.",
            'reading_en' => "This is my family.\nMy dad is a doctor, my mom is a teacher.\nI have an older brother and a younger sister.\nOn Sunday we go to grandma's house.\nGrandma pours tea for us.",
            'culture_title' => 'Katta oila — katta baxt',
            'culture_note' => 'Özbek oilalarida bobo-buvilar köpinça nevaralari bilan birga yoki juda yaqin yaşaydi. Har bir yakşanba — butun oila bir dasturxon atrofida yiğiladigan kun.',
            'extra' => [
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Buvi', 'options' => ['Grandfather', 'Grandmother', 'Sister', 'Mother'], 'correct' => 1, 'explanation' => '«Buvi» — «Grandmother».'],
                ['type' => 'fill', 'prompt' => 'Böş joyni töldiring: «Mening ___ şifokor» (dad)', 'prompt_en' => 'Fill in the blank: "My ___ is a doctor" (dad)', 'answer_text' => 'dadam', 'explanation' => '«Dadam» — «my dad». Javob: «Mening dadam şifokor».'],
            ],
        ],
        3 => [
            'icon' => 'hash',
            'reading_uz' => "Bozorda uçta olma oldim.\nAkamga ikkita, singlimga bitta berdim.\nMen yetti yoşdaman.\nSinfimizda ön bitta bola bor.",
            'reading_en' => "I bought three apples at the bazaar.\nI gave two to my brother and one to my sister.\nI am seven years old.\nThere are eleven kids in our class.",
            'culture_title' => 'Bozorda sanaş',
            'culture_note' => 'Özbek bozorlarida sotuvçilar mevani köpinça donalab emas, kilogrammlab sotadi va xaridorga «bonus» qilib bitta olma qöşib beradi. Buni «barakasi» deyişadi.',
            'extra' => [
                ['type' => 'listen', 'prompt' => 'Tinglang va raqamni toping', 'prompt_en' => 'Listen and pick the number', 'audio_text' => 'Sakkiz', 'options' => ['6', '8', '3', '10'], 'correct' => 1, 'explanation' => '«Sakkiz» — 8.'],
                ['type' => 'fill', 'prompt' => 'Raqamni söz bilan yozing: 5', 'prompt_en' => 'Write the number as a word: 5', 'answer_text' => 'besh', 'explanation' => '5 — «beş».'],
            ],
        ],
        4 => [
            'icon' => 'palette',
            'reading_uz' => "Mening şarim qizil.\nOsmon kök, maysa yaşil.\nQuyosh sariq va issiq.\nMushugim oq, kuçugim qora.",
            'reading_en' => "My balloon is red.\nThe sky is blue, the grass is green.\nThe sun is yellow and warm.\nMy cat is white, my puppy is black.",
            'culture_title' => 'Kök gumbazlar',
            'culture_note' => 'Samarqanddagi Registon va Göri Amir maqbarasining gumbazlari kök-feruza rangda. Ustalar bu rangni osmon va tinçlik ramzi deb bilgan.',
            'extra' => [
                ['type' => 'listen', 'prompt' => 'Tinglang va rangni toping', 'prompt_en' => 'Listen and pick the colour', 'audio_text' => 'Yashil', 'options' => ['Red', 'Yellow', 'Green', 'Black'], 'correct' => 2, 'explanation' => '«Yaşil» — «Green».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'The sky is blue.', 'answer_text' => 'Osmon kök', 'options' => ['qizil', 'maysa', 'sariq'], 'explanation' => '«Osmon kök» — «The sky is blue».'],
            ],
        ],
        5 => [
            'icon' => 'apple',
            'reading_uz' => "Yozda Özbekistonda qovun va tarvuz juda şirin böladi.\nBuvim boğdan uzum va anor uzadi.\nMen olmani yaxşi köraman.\nOyim sabzi va pomidordan salat qiladi.",
            'reading_en' => "In summer, melons and watermelons in Uzbekistan are very sweet.\nGrandma picks grapes and pomegranates from the garden.\nI love apples.\nMom makes a salad from carrots and tomatoes.",
            'culture_title' => 'Qovunlar vatani',
            'culture_note' => 'Özbekistonda qovunning 150 dan ortiq navi bor! Mirzaçöl qovuni şu qadar şirinki, qadimda uni Bağdod xalifalariga sovğa qilib yuborişgan.',
            'extra' => [
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Anor', 'options' => ['Pomegranate', 'Grapes', 'Apple', 'Carrot'], 'correct' => 0, 'explanation' => '«Anor» — «Pomegranate».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'I love apples.', 'answer_text' => 'Men olmani yaxşi köraman', 'options' => ['uzum', 'sen', 'qovun'], 'explanation' => '«Men olmani yaxşi köraman» — «I love apples».'],
            ],
        ],
    ];

    $updLesson = $pdo->prepare('
        UPDATE lessons SET icon = ?, reading_uz = ?, reading_en = ?, culture_title = ?, culture_note = ?
        WHERE id = ? AND (reading_uz IS NULL OR reading_uz = \'\')
    ');
    foreach ($starter as $lessonId => $data) {
        $updLesson->execute([$data['icon'], $data['reading_uz'], $data['reading_en'], $data['culture_title'], $data['culture_note'], $lessonId]);
        $quizId = (int) $pdo->query("SELECT id FROM quizzes WHERE lesson_id = {$lessonId}")->fetchColumn();
        if ($quizId > 0) {
            add_v2_questions($pdo, $quizId, $data['extra']);
        }
    }

    $badge = $pdo->prepare('INSERT OR IGNORE INTO badges (code, title, description, icon) VALUES (?, ?, ?, ?)');
    foreach ([
        ['culture_explorer', 'Madaniyat sayyohi', '«Ikki madaniyat köprigi» kursidan birinçi darsni özlaştirdingiz!', 'map-pin'],
        ['streak_3', 'Uç kunlik olov', '3 kun ketma-ket dars qildingiz!', 'flame'],
        ['xp_500', '500 XP yulduzi', '500 tajriba oçkosi (XP) töpladingiz!', 'star'],
        ['perfect_score', 'Mukammal natija', 'Testdan 100% oldingiz!', 'target'],
    ] as $b) {
        $badge->execute($b);
    }
    $pdo->exec("UPDATE badges SET description = 'Birinchi kursning barcha darslarini a’lo tugatdingiz!' WHERE code = 'lingo_master'");

    // The v1 seed scheduled the demo session at "now + 3 days" with seconds; move it to Saturday 11:00 ET.
    $sat = (new DateTimeImmutable('next saturday 11:00', new DateTimeZone('America/New_York')))->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    $pdo->prepare("UPDATE live_sessions SET starts_at = ?, timezone = 'America/New_York' WHERE id = 1 AND strftime('%S', starts_at) <> '00'")->execute([$sat]);

    // Culture course
    $exists = (int) $pdo->query("SELECT count(*) FROM courses WHERE title = 'Ikki madaniyat ko‘prigi'")->fetchColumn();
    if ($exists > 0) {
        return;
    }

    $pdo->prepare("
        INSERT INTO courses (title, subtitle, level, age_range, description, status, category, icon, theme, sort_order, created_at)
        VALUES (?, ?, 'A1', '7–11 yosh', ?, 'published', 'culture', 'registon', 'gold', 2, datetime('now'))
    ")->execute([
        'Ikki madaniyat köprigi',
        'Oş, non, Navröz, qadimiy şaharlar va odob',
        'Özbekiston va Amerika madaniyatini soliştirib örganamiz: milliy taomlar, bayramlar, mehmondöstlik, qadimiy şaharlar va kiyimlar. Bola öz ildizini qiziqib, faxrlanib örganadi.',
    ]);
    $courseId = (int) $pdo->lastInsertId();

    foreach (culture_course_lessons() as $position => $l) {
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

function add_v2_questions(PDO $pdo, int $quizId, array $questions): void
{
    $order = (int) $pdo->query("SELECT COALESCE(MAX(order_num), 0) FROM questions WHERE quiz_id = {$quizId}")->fetchColumn();
    $exists = $pdo->prepare('SELECT count(*) FROM questions WHERE quiz_id = ? AND prompt_en = ?');
    $insert = $pdo->prepare('
        INSERT INTO questions (quiz_id, type, prompt, prompt_en, options_json, correct_index, answer_text, audio_text, explanation, order_num)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ');
    foreach ($questions as $q) {
        $exists->execute([$quizId, $q['prompt_en']]);
        if ((int) $exists->fetchColumn() > 0) {
            continue;
        }
        $insert->execute([
            $quizId,
            $q['type'] ?? 'choice',
            $q['prompt'],
            $q['prompt_en'],
            json_encode($q['options'] ?? [], JSON_UNESCAPED_UNICODE),
            (int) ($q['correct'] ?? 0),
            $q['answer_text'] ?? null,
            $q['audio_text'] ?? null,
            $q['explanation'] ?? null,
            ++$order,
        ]);
    }
}

function culture_course_lessons(): array
{
    return [
        [
            'title' => 'Oş — dasturxon şohi',
            'title_en' => 'Plov — the king of the table',
            'icon' => 'heart',
            'duration' => 6,
            'objective' => 'Bola oşning tarkibiy qismlarini özbekça ayta oladi va oş qaçon pişirilişini biladi.',
            'summary' => 'Özbek oşi qanday tayyorlanişi, kim pişirişi va nega u har bir bayramning yulduzi ekanini bilib olamiz.',
            'reading_uz' => "Juma kuni dadam katta qozonda oş damlaydi.\nOshga guruç, sabzi, göşt va piyoz solinadi.\nSabzi sariq va qizil böladi.\nOshni katta lagan bilan dasturxonga qöyamiz.\nHamma birga ötirib, oş yeymiz. Mazza!",
            'reading_en' => "On Friday my dad cooks plov in a big cauldron.\nRice, carrots, meat and onions go into the plov.\nThe carrots are yellow and red.\nWe put the plov on the table on a big platter.\nEveryone sits together and eats plov. Yummy!",
            'culture_title' => 'Oş — YUNESKO merosi',
            'culture_note' => '2016-yilda özbek oşi YUNESKOning nomoddiy madaniy merosi röyxatiga kiritilgan. Amerikada Thanksgiving kuni kurka pişirilgani kabi, Özbekistonda töy va bayramlarda albatta oş damlanadi.',
            'vocab' => [
                ['Osh', 'Plov (rice dish)', 'Ohsh', 'Bugun tuşlikka oş!'],
                ['Guruch', 'Rice', 'Goo-rooch', 'Guruç oq va mayda.'],
                ['Sabzi', 'Carrot', 'Sab-zee', 'Sariq sabzi juda şirin.'],
                ['Göşt', 'Meat', 'Gohsht', 'Oşga göşt solinadi.'],
                ['Qozon', 'Cauldron (big pot)', 'Qo-zon', 'Qozon juda katta!'],
                ['Dasturxon', 'Tablecloth / laid table', 'Das-toor-khon', 'Dasturxonga marhamat!'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Oş qaysi idişda pişiriladi?', 'prompt_en' => 'What is plov cooked in?', 'options' => ['Choynak', 'Qozon', 'Piyola', 'Lagan'], 'correct' => 1, 'explanation' => 'Oş katta «qozon»da damlanadi.'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Guruch', 'options' => ['Meat', 'Onion', 'Rice', 'Bread'], 'correct' => 2, 'explanation' => '«Guruç» — «Rice».'],
                ['type' => 'choice', 'prompt' => '«Carrot» özbekça qanday?', 'prompt_en' => 'How do you say "carrot" in Uzbek?', 'options' => ['Sabzi', 'Piyoz', 'Olma', 'Anor'], 'correct' => 0, 'explanation' => '«Sabzi» — «Carrot».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'Dad cooks plov.', 'answer_text' => 'Dadam oş damlaydi', 'options' => ['non', 'oyim', 'choy'], 'explanation' => '«Dadam oş damlaydi» — «Dad cooks plov».'],
                ['type' => 'fill', 'prompt' => 'Böş joyni töldiring: «Oşga guruç, sabzi va ___ solinadi» (meat)', 'prompt_en' => 'Fill in: "Rice, carrots and ___ go into plov" (meat)', 'answer_text' => 'göşt', 'explanation' => '«Göşt» — «Meat».'],
                ['type' => 'choice', 'prompt' => 'Özbek oşi 2016-yilda qaysi röyxatga kirgan?', 'prompt_en' => 'Which list did Uzbek plov join in 2016?', 'options' => ['Olimpiada', 'YUNESKO merosi', 'Ginnes rekordlari', 'Oskar'], 'correct' => 1, 'explanation' => 'Oş — YUNESKOning nomoddiy madaniy merosi.'],
            ],
        ],
        [
            'title' => 'Non, somsa va çoy',
            'title_en' => 'Bread, samsa and tea',
            'icon' => 'coins',
            'duration' => 5,
            'objective' => 'Bola non, somsa, çoy va piyola sözlarini biladi va nonga hurmat odobini tuşunadi.',
            'summary' => 'Tandir noni, issiq somsa va kök çoy — özbek dasturxonining uç dösti. Nonga nega hurmat qilinişini bilib olamiz.',
            'reading_uz' => "Ertalab bobom tandirdan issiq non olib keladi.\nNon dumaloq va juda mazali.\nBuvim piyolaga kök çoy quyadi.\nTushlikda somsa yeymiz.\nNonni heç qaçon teskari qöymaymiz.",
            'reading_en' => "In the morning grandpa brings hot bread from the tandoor.\nThe bread is round and very tasty.\nGrandma pours green tea into a small bowl.\nAt lunch we eat samsa.\nWe never put bread upside down.",
            'culture_title' => 'Non — muqaddas',
            'culture_note' => 'Özbek oilasida non heç qaçon yerga taşlanmaydi va teskari qöyilmaydi. Mehmon kelganda birinçi bölib non sindiriladi. Amerikada sendviç noni dökondan olinadi, Özbekistonda esa non issiq tandirdan çiqadi!',
            'vocab' => [
                ['Non', 'Bread', 'Non', 'Issiq non keltiring!'],
                ['Tandir', 'Clay oven (tandoor)', 'Tan-deer', 'Tandirda non pişadi.'],
                ['Somsa', 'Samsa (meat pastry)', 'Som-sah', 'Somsa juda issiq!'],
                ['Choy', 'Tea', 'Choy', 'Kök çoy içing.'],
                ['Piyola', 'Tea bowl', 'Pee-yo-lah', 'Piyolaga çoy quying.'],
                ['Mazali', 'Tasty', 'Ma-za-lee', 'Bu non juda mazali!'],
            ],
            'quiz' => [
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Choy', 'options' => ['Milk', 'Tea', 'Water', 'Juice'], 'correct' => 1, 'explanation' => '«Çoy» — «Tea».'],
                ['type' => 'choice', 'prompt' => 'Non qayerda pişiriladi?', 'prompt_en' => 'Where is Uzbek bread baked?', 'options' => ['Tandirda', 'Muzlatgichda', 'Qozonda', 'Piyolada'], 'correct' => 0, 'explanation' => 'Özbek noni «tandir»da pişiriladi.'],
                ['type' => 'choice', 'prompt' => 'Nonni qanday qöyiş kerak emas?', 'prompt_en' => 'How should bread never be placed?', 'options' => ['Dasturxonga', 'Teskari', 'Likopchaga', 'Savatga'], 'correct' => 1, 'explanation' => 'Nonni teskari qöyiş odobsizlik hisoblanadi.'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'The bread is very tasty.', 'answer_text' => 'Non juda mazali', 'options' => ['choy', 'issiq', 'somsa'], 'explanation' => '«Non juda mazali» — «The bread is very tasty».'],
                ['type' => 'fill', 'prompt' => 'Çoy qaysi idişga quyiladi? (tea bowl)', 'prompt_en' => 'Tea is poured into a ___ (tea bowl)', 'answer_text' => 'piyola', 'explanation' => '«Piyola» — kiçkina çoy idişi.'],
            ],
        ],
        [
            'title' => 'Navröz — bahor bayrami',
            'title_en' => 'Navruz — the spring festival',
            'icon' => 'sparkles',
            'duration' => 6,
            'objective' => 'Bola Navröz qaçon nişonlanişini, sumalak va bahor sözlarini biladi, uni Amerika bayramlari bilan soliştiradi.',
            'summary' => '21-mart — kun va tun tenglaşgan kun. Sumalak, kök somsa va bahor öyinlari bilan Navrözni kutib olamiz.',
            'reading_uz' => "Navröz — bahor bayrami.\nU 21-martda nişonlanadi.\nOnalar tun böyi sumalak pişiradi.\nBolalar bayram kiyimini kiyib, qöşiq aytadi.\nHamma bir-biriga «Navröz muborak!» deydi.",
            'reading_en' => "Navruz is the spring festival.\nIt is celebrated on March 21.\nMothers cook sumalak all night long.\nChildren wear festive clothes and sing songs.\nEveryone says \"Happy Navruz!\" to each other.",
            'culture_title' => 'Navröz va Thanksgiving',
            'culture_note' => 'Amerikada Thanksgiving kuni oila yiğilib, şukrona aytadi. Navrözda ham şunday: butun mahalla birga sumalak pişiradi, qozon atrofida tilak tilaydi. Ikkala bayramning ma’nosi bir — birlik va minnatdorlik.',
            'vocab' => [
                ['Bahor', 'Spring', 'Ba-hor', 'Bahor keldi!'],
                ['Bayram', 'Holiday / festival', 'Bay-ram', 'Bugun bayram!'],
                ['Sumalak', 'Sumalak (sweet wheat dish)', 'Soo-ma-lak', 'Sumalak şirin böladi.'],
                ['Muborak', 'Blessed / Happy (greeting)', 'Moo-bo-rak', 'Navröz muborak!'],
                ['Gul', 'Flower', 'Gool', 'Bahorda gullar oçiladi.'],
                ['Qöşiq', 'Song', 'Qoh-shiq', 'Keling, qöşiq aytamiz!'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Navröz qaysi kuni nişonlanadi?', 'prompt_en' => 'When is Navruz celebrated?', 'options' => ['1-yanvar', '21-mart', '4-iyul', '25-dekabr'], 'correct' => 1, 'explanation' => 'Navröz — 21-mart, kun va tun tenglaşgan kun.'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Bahor', 'options' => ['Winter', 'Summer', 'Spring', 'Autumn'], 'correct' => 2, 'explanation' => '«Bahor» — «Spring».'],
                ['type' => 'build', 'prompt' => 'Bayram tabrigini tuzing', 'prompt_en' => 'Happy Navruz!', 'answer_text' => 'Navröz muborak', 'options' => ['bahor', 'rahmat'], 'explanation' => '«Navröz muborak!» — eng maşhur bayram tabrigi.'],
                ['type' => 'choice', 'prompt' => 'Navrözda tun böyi qaysi taom pişiriladi?', 'prompt_en' => 'Which dish is cooked all night at Navruz?', 'options' => ['Pitsa', 'Sumalak', 'Burger', 'Tort'], 'correct' => 1, 'explanation' => 'Sumalak — Navrözning asosiy taomi.'],
                ['type' => 'fill', 'prompt' => '«Flower» sözini özbekça yozing', 'prompt_en' => 'Write "flower" in Uzbek', 'answer_text' => 'gul', 'explanation' => '«Gul» — «Flower».'],
            ],
        ],
        [
            'title' => 'Mehmondöstlik va odob',
            'title_en' => 'Hospitality & good manners',
            'icon' => 'heart',
            'duration' => 5,
            'objective' => 'Bola mehmonni kutib oliş iboralarini va kattalarga hurmat odobini biladi.',
            'summary' => '«Mehmon — otangdek uluğ». Mehmonni qanday kutib oliş, çoy qanday quyilişi va kattalarga qanday murojaat qilişni örganamiz.',
            'reading_uz' => "Bizga mehmon keldi.\nMen eşikni oçib: «Xuş kelibsiz!» dedim.\nOyim: «Marhamat, törga öting!» dedi.\nMen mehmonga çoy uzatdim.\nMehmon: «Rahmat, qizim!» dedi.",
            'reading_en' => "Guests came to us.\nI opened the door and said: \"Welcome!\"\nMom said: \"Please, take the seat of honour!\"\nI handed tea to the guest.\nThe guest said: \"Thank you, my girl!\"",
            'culture_title' => 'Çoy oz quyiladi',
            'culture_note' => 'Özbekistonda mehmonga piyola töla emas, ozgina çoy quyiladi — bu «yana keling, köproq ötiring» degan hurmat belgisi. Amerikada esa stakan töldirib beriladi. Ikkala odat ham mehmonga ğamxörlik!',
            'vocab' => [
                ['Mehmon', 'Guest', 'Meh-mon', 'Bizga mehmon keldi.'],
                ['Xuş kelibsiz', 'Welcome', 'Khush ke-lib-siz', 'Xuş kelibsiz, aziz mehmon!'],
                ['Marhamat', 'Please / Here you go', 'Mar-ha-mat', 'Marhamat, ötiring.'],
                ['Kechirasiz', 'Excuse me / Sorry', 'Ke-chi-ra-siz', 'Keçirasiz, keç qoldim.'],
                ['Hurmat', 'Respect', 'Hoor-mat', 'Kattalarga hurmat qiling.'],
                ['Uzatmoq', 'To hand over', 'Oo-zat-moq', 'Çoyni ikki qöllab uzating.'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Mehmon kelganda nima deymiz?', 'prompt_en' => 'What do we say when a guest arrives?', 'options' => ['Xayr', 'Xuş kelibsiz', 'Kechirasiz', 'Uxlang'], 'correct' => 1, 'explanation' => '«Xuş kelibsiz» — «Welcome».'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Kechirasiz', 'options' => ['Excuse me', 'Thank you', 'Welcome', 'Goodbye'], 'correct' => 0, 'explanation' => '«Keçirasiz» — «Excuse me / Sorry».'],
                ['type' => 'choice', 'prompt' => 'Nega mehmonga çoy oz quyiladi?', 'prompt_en' => 'Why is a guest\'s tea bowl filled only a little?', 'options' => ['Çoy tugab qolgan', 'Hurmat belgisi — yana quyib beriladi', 'Çoy aççiq', 'Piyola kiçkina'], 'correct' => 1, 'explanation' => 'Oz quyiş — «köproq ötiring» degan hurmat.'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'Welcome, dear guest!', 'answer_text' => 'Xuş kelibsiz aziz mehmon', 'options' => ['xayr', 'choy'], 'explanation' => '«Xuş kelibsiz, aziz mehmon!»'],
                ['type' => 'fill', 'prompt' => '«Guest» sözini özbekça yozing', 'prompt_en' => 'Write "guest" in Uzbek', 'answer_text' => 'mehmon', 'explanation' => '«Mehmon» — «Guest».'],
            ],
        ],
        [
            'title' => 'Samarqand, Buxoro, Xiva',
            'title_en' => 'Samarkand, Bukhara, Khiva',
            'icon' => 'registon',
            'duration' => 6,
            'objective' => 'Bola Özbekistonning uç qadimiy şahrini va ularning maşhur joylarini taniydi.',
            'summary' => 'Buyuk Ipak yölidagi ertaknamo şaharlar: Registon maydoni, Minorai Kalon va Içan qal’a böylab sayohat.',
            'reading_uz' => "Özbekistonda qadimiy şaharlar köp.\nSamarqandda Registon maydoni bor.\nBuxoroda baland minora bor.\nXiva — devor içidagi ertak şahar.\nPoytaxtimiz — Toşkent.",
            'reading_en' => "There are many ancient cities in Uzbekistan.\nIn Samarkand there is Registan Square.\nIn Bukhara there is a tall minaret.\nKhiva is a fairy-tale city inside walls.\nOur capital is Tashkent.",
            'culture_title' => 'Buyuk Ipak yöli',
            'culture_note' => 'Ming yillar oldin karvonlar Xitoydan Yevropaga ipak, ziravor va qoğoz olib ötgan. Bu yöl Samarqand, Buxoro va Xiva orqali ötgan. Shuning uçun bu şaharlar «Şarq gavhari» deb ataladi.',
            'vocab' => [
                ['Shahar', 'City', 'Sha-har', 'Samarqand — gözal şahar.'],
                ['Qadimiy', 'Ancient', 'Qa-dee-miy', 'Buxoro qadimiy şahar.'],
                ['Maydon', 'Square (plaza)', 'May-don', 'Registon maydoni katta.'],
                ['Minora', 'Minaret / tower', 'Mee-no-ra', 'Minora juda baland!'],
                ['Poytaxt', 'Capital city', 'Poy-takht', 'Poytaxt — Toşkent.'],
                ['Sayohat', 'Trip / journey', 'Sa-yo-hat', 'Xivaga sayohat qilamiz.'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Registon maydoni qaysi şaharda?', 'prompt_en' => 'Which city is Registan Square in?', 'options' => ['Toşkent', 'Samarqand', 'Xiva', 'Nyu-York'], 'correct' => 1, 'explanation' => 'Registon — Samarqandda.'],
                ['type' => 'choice', 'prompt' => 'Özbekistonning poytaxti qaysi?', 'prompt_en' => 'What is the capital of Uzbekistan?', 'options' => ['Buxoro', 'Xiva', 'Toşkent', 'Samarqand'], 'correct' => 2, 'explanation' => 'Poytaxt — Toşkent.'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Qadimiy', 'options' => ['Modern', 'Ancient', 'Small', 'Beautiful'], 'correct' => 1, 'explanation' => '«Qadimiy» — «Ancient».'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'Bukhara is an ancient city.', 'answer_text' => 'Buxoro qadimiy şahar', 'options' => ['maydon', 'baland'], 'explanation' => '«Buxoro qadimiy şahar».'],
                ['type' => 'fill', 'prompt' => '«City» sözini özbekça yozing', 'prompt_en' => 'Write "city" in Uzbek', 'answer_text' => 'shahar', 'explanation' => '«Şahar» — «City».'],
            ],
        ],
        [
            'title' => 'Döppi, atlas va milliy öyinlar',
            'title_en' => 'Doppi, atlas and folk games',
            'icon' => 'palette',
            'duration' => 5,
            'objective' => 'Bola milliy kiyim nomlarini va özbek bolalari öynaydigan öyinlarni biladi.',
            'summary' => 'Çust döppisi, rang-barang atlas, issiq çopon va «Oq terakmi, kök terak» öyini — bayramona sayohat.',
            'reading_uz' => "Bobom boşiga döppi kiyadi.\nOpam atlas köylak kiygan.\nQishda çopon juda issiq.\nHovlida «Oq terakmi, kök terak» öynaymiz.\nBu öyin juda qiziqarli!",
            'reading_en' => "Grandpa wears a doppi on his head.\nMy sister is wearing an atlas dress.\nIn winter a chapan is very warm.\nIn the yard we play \"White poplar, blue poplar\".\nThis game is very fun!",
            'culture_title' => 'Döppidagi qalampir',
            'culture_note' => 'Çust döppisidagi oq naqş — qalampir şakli. U yomon közdan asraydi deb işonilgan. Amerikada beysbol kepkasi qanday maşhur bölsa, Özbekistonda döppi ham şunday maşhur!',
            'vocab' => [
                ['Döppi', 'Doppi (embroidered cap)', 'Dohp-pee', 'Bobomning döppisi çiroyli.'],
                ['Atlas', 'Atlas (bright silk)', 'At-las', 'Atlas köylak rang-barang.'],
                ['Chopon', 'Çapan (quilted robe)', 'Cho-pon', 'Çopon issiq.'],
                ['Köylak', 'Dress / shirt', 'Kohy-lak', 'Yangi köylak kiydim.'],
                ['Öyin', 'Game', 'Oh-yin', 'Keling, öyin öynaymiz!'],
                ['Chiroyli', 'Beautiful', 'Chee-roy-lee', 'Juda çiroyli!'],
            ],
            'quiz' => [
                ['type' => 'choice', 'prompt' => 'Boşga kiyiladigan milliy kiyim qaysi?', 'prompt_en' => 'Which national item is worn on the head?', 'options' => ['Chopon', 'Döppi', 'Atlas', 'Köylak'], 'correct' => 1, 'explanation' => '«Döppi» — boşga kiyiladi.'],
                ['type' => 'listen', 'prompt' => 'Tinglang va ma’nosini toping', 'prompt_en' => 'Listen and choose the meaning', 'audio_text' => 'Öyin', 'options' => ['Song', 'Game', 'Dress', 'House'], 'correct' => 1, 'explanation' => '«Öyin» — «Game».'],
                ['type' => 'choice', 'prompt' => 'Qişda qaysi kiyim issiq saqlaydi?', 'prompt_en' => 'Which clothing keeps you warm in winter?', 'options' => ['Chopon', 'Döppi', 'Piyola', 'Gul'], 'correct' => 0, 'explanation' => '«Çopon» — paxtali issiq tön.'],
                ['type' => 'build', 'prompt' => 'Gapni özbekça tuzing', 'prompt_en' => 'The game is very fun.', 'answer_text' => 'Öyin juda qiziqarli', 'options' => ['chopon', 'issiq'], 'explanation' => '«Öyin juda qiziqarli».'],
                ['type' => 'fill', 'prompt' => '«Beautiful» sözini özbekça yozing', 'prompt_en' => 'Write "beautiful" in Uzbek', 'answer_text' => 'chiroyli', 'explanation' => '«Çiroyli» — «Beautiful».'],
            ],
        ],
    ];
}
