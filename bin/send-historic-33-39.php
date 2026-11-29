<?php

declare(strict_types=1);

// Release posts for stages 33-39 (2026-11-24 .. 11-29) to the dev group's Releases topic.
// Dry run builds the cards only; pass --send to post.

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/telegram.php';

function generateCommitCard(
    string $commitHash,
    string $timeStr,
    string $commitTitle,
    string $stepBadge,
    string $overview,
    array $highlights,
    string $outputPath
): void {
    $width = 1200;
    $height = 675;

    $img = imagecreatetruecolor($width, $height);
    imagealphablending($img, true);
    imagesavealpha($img, true);

    // Color definitions
    $bgDark = imagecolorallocate($img, 11, 15, 25);      // #0b0f19 very deep slate
    $headerBg = imagecolorallocate($img, 17, 24, 39);    // #111827
    $cardBg = imagecolorallocate($img, 24, 33, 53);      // #182135
    $cardBorder = imagecolorallocate($img, 45, 60, 90);  // #2d3c5a
    $primary = imagecolorallocate($img, 16, 185, 129);   // #10b981 emerald
    $cyan = imagecolorallocate($img, 6, 182, 212);       // #06b6d4 cyan
    $amber = imagecolorallocate($img, 245, 158, 11);     // #f59e0b amber
    $white = imagecolorallocate($img, 255, 255, 255);
    $grayText = imagecolorallocate($img, 203, 213, 225); // #cbd5e1
    $grayMuted = imagecolorallocate($img, 148, 163, 184);// #94a3b8
    $terminalBg = imagecolorallocate($img, 15, 23, 42);  // #0f172a

    // Base background
    imagefilledrectangle($img, 0, 0, $width, $height, $bgDark);

    // Glowing top bar (emerald gradient)
    for ($i = 0; $i < 6; $i++) {
        $c = imagecolorallocate($img, 16, (int)(185 - $i * 12), (int)(129 + $i * 12));
        imageline($img, 0, $i, $width, $i, $c);
    }

    $fontBold = '/usr/share/fonts/opentype/inter/Inter-Bold.otf';
    $fontSemi = '/usr/share/fonts/opentype/inter/Inter-SemiBold.otf';
    $fontReg = '/usr/share/fonts/opentype/inter/Inter-Regular.otf';

    // Step Badge (e.g. "1-O'ZGARISH / 21 TA")
    imagefilledrectangle($img, 60, 42, 280, 76, imagecolorallocate($img, 5, 150, 105));
    imagettftext($img, 12, 0, 80, 64, $white, $fontBold, $stepBadge);

    // Timestamp & Hash Badge
    imagefilledrectangle($img, 295, 42, 660, 76, imagecolorallocate($img, 30, 41, 59));
    imagettftext($img, 12, 0, 310, 64, $amber, $fontBold, $timeStr);
    imagettftext($img, 12, 0, 510, 64, $cyan, $fontBold, 'commit: ' . $commitHash);

    // Title
    imagettftext($img, 24, 0, 60, 126, $white, $fontBold, $commitTitle);

    // Overview subtitle
    imagettftext($img, 14, 0, 60, 164, $grayText, $fontSemi, $overview);

    // Big central card (Visual representation)
    $cardX1 = 60;
    $cardY1 = 195;
    $cardX2 = 1140;
    $cardY2 = 615;

    imagefilledrectangle($img, $cardX1, $cardY1, $cardX2, $cardY2, $cardBg);
    imagerectangle($img, $cardX1, $cardY1, $cardX2, $cardY2, $cardBorder);

    // Terminal mock top bar inside card
    imagefilledrectangle($img, $cardX1, $cardY1, $cardX2, $cardY1 + 42, $terminalBg);
    imagerectangle($img, $cardX1, $cardY1, $cardX2, $cardY1 + 42, $cardBorder);
    
    // Window dots
    imagefilledellipse($img, $cardX1 + 25, $cardY1 + 21, 12, 12, imagecolorallocate($img, 239, 68, 68));
    imagefilledellipse($img, $cardX1 + 45, $cardY1 + 21, 12, 12, imagecolorallocate($img, 245, 158, 11));
    imagefilledellipse($img, $cardX1 + 65, $cardY1 + 21, 12, 12, imagecolorallocate($img, 16, 185, 129));

    imagettftext($img, 11, 0, $cardX1 + 95, $cardY1 + 26, $grayMuted, $fontSemi, 'lingo.vexa.uz • Arxitektura & Komponent Tafsilotlari');

    // List of highlights
    $itemY = $cardY1 + 80;
    foreach ($highlights as $hl) {
        // Bullet tag
        imagefilledrectangle($img, $cardX1 + 30, $itemY - 18, $cardX1 + 170, $itemY + 8, imagecolorallocate($img, 15, 23, 42));
        imagerectangle($img, $cardX1 + 30, $itemY - 18, $cardX1 + 170, $itemY + 8, $primary);
        imagettftext($img, 11, 0, $cardX1 + 42, $itemY - 2, $primary, $fontBold, $hl['label']);

        // Description
        imagettftext($img, 13, 0, $cardX1 + 190, $itemY - 2, $white, $fontSemi, $hl['text']);
        imagettftext($img, 10, 0, $cardX1 + 190, $itemY + 20, $grayMuted, $fontReg, $hl['sub']);

        $itemY += 66;
    }

    imagepng($img, $outputPath, 9);
    imagedestroy($img);
}


$stages = [
    33 => [
        'commit' => '2d08d6a', 'date' => '2026-11-24', 'time' => '17:43:08', 'url' => 'https://lingo.vexa.uz',
        'title' => 'TEZLIK VA BARQARORLIK: REDIS KESH, YENGIL CSS, MYSQL VA QUIZ TUZATISHLARI',
        'card' => '33. Tezlik va barqarorlik', 'overview' => 'Sahifalar tezroq ochiladi, mobil animatsiyalar silliq, baza va test xatolari yopildi.',
        'items' => [
            ['REDIS KESH', 'Tez-tez o‘qiladigan ma’lumotlar Redis keshiga olindi', 'Bazaga so‘rovlar kamaydi, shriftlar yuklanishi optimallashdi.'],
            ['YENGIL CSS', 'Og‘ir backdrop-filter effektlari olib tashlandi', 'Mobil to‘rlar tuzatildi, maskot animatsiyalari tinchlantirildi.'],
            ['MYSQL', 'ON DUPLICATE KEY so‘rovidagi xato tuzatildi', 'Redis kalitlari SCAN orqali xavfsiz o‘chiriladi.'],
            ['QUIZ', 'Javob tekshiruvidagi harf farqi muammosi hal qilindi', 'Onboarding aylanib qolishi va mehmon kartochkalari tuzatildi.'],
        ],
        'bullets' => [
            '<b>Redis kesh:</b> tez-tez o‘qiladigan ma’lumotlar keshga olindi, so‘rovlar va shrift yuklanishi optimallashtirildi.',
            '<b>Yengil interfeys:</b> og‘ir backdrop-filter effektlari olib tashlandi, mobil to‘rlar va maskot animatsiyalari silliqlashdi.',
            '<b>Baza:</b> MySQL ON DUPLICATE KEY xatosi tuzatildi, Redis kalitlari SCAN orqali xavfsiz o‘chiriladi.',
            '<b>Test va onboarding:</b> javob tekshiruvidagi harf farqi, onboarding aylanishi va mehmon kartochkalari tuzatildi, joylashtirish testi natijasi ko‘rsatiladi.',
        ],
    ],
    34 => [
        'commit' => '0c06cbb', 'date' => '2026-11-29', 'time' => '14:36:30', 'url' => 'https://lingo.vexa.uz/login',
        'title' => 'KIRISH TIZIMI: GOOGLE ORQALI KIRISH, UZOQ SESSIYA VA PAROLNI KO‘RSATISH',
        'card' => '34. Kirish tizimi', 'overview' => 'Google orqali bir bosishda kirish, tizimdan o‘z-o‘zidan chiqib ketish muammosi hal qilindi.',
        'items' => [
            ['GOOGLE', 'Google orqali kirish va ro‘yxatdan o‘tish qo‘shildi', 'Parol yozmasdan bir bosishda hisob ochiladi.'],
            ['ESLAB QOLISH', '«Meni eslab qol» endi bir yil amal qiladi', 'Sessiya fayllari 30 kunlik cookie muddatigacha saqlanadi.'],
            ['PAROL', 'Har bir parol maydonida ko‘rsatish/yashirish tugmasi', 'Admin paneldagi parol maydonlari ham shu tugmani oldi.'],
        ],
        'bullets' => [
            '<b>Google orqali kirish:</b> bir bosishda kirish va ro‘yxatdan o‘tish qo‘shildi.',
            '<b>Uzoq sessiya:</b> «Meni eslab qol» bir yil amal qiladi, foydalanuvchilar tizimdan o‘z-o‘zidan chiqib ketmaydi.',
            '<b>Parol maydonlari:</b> saytda va admin panelda har bir parol maydoniga ko‘rsatish/yashirish tugmasi qo‘shildi.',
        ],
    ],
    35 => [
        'commit' => '9744205', 'date' => '2026-11-28', 'time' => '12:25:01', 'url' => 'https://lingo.vexa.uz/leaderboard',
        'title' => 'DIZAYN: LUCIDE IKONLAR, YANGI REYTING JADVALI VA BUTUN SAYT BO‘YICHA YANGILANISH',
        'card' => '35. Dizayn yangilanishi', 'overview' => 'Emoji o‘rniga toza SVG ikonlar, yangi reyting sahifasi va barcha sahifalar uchun yagona uslub.',
        'items' => [
            ['IKONLAR', 'Veb interfeysdagi emojilar Lucide SVG ikonlarga almashtirildi', 'Kartochkalar tugmasidagi ko‘rinmay qolgan matn tuzatildi.'],
            ['REYTING', 'Reyting jadvali qayta chizildi: shohsupa va o‘rin kartasi', 'Kartochka uslubidagi jadval, telefon uchun alohida ko‘rinish.'],
            ['SAHIFALAR', 'Ochiq, o‘quv, o‘quvchi va admin sahifalari yangilandi', 'Har guruh sahifa o‘z uslublar fayliga ega.'],
            ['HEADER', 'Sarlavha noutbuk ekranlariga sig‘diriladi', 'Kartochkalar sahifasi qayta dizayn qilindi.'],
        ],
        'bullets' => [
            '<b>Ikonlar:</b> veb interfeysdagi emojilar Lucide SVG ikonlarga almashtirildi.',
            '<b>Reyting jadvali:</b> shohsupa, o‘rin kartasi va telefon uchun qulay kartochka uslubidagi jadval.',
            '<b>Butun sayt:</b> ochiq, o‘quv, o‘quvchi va admin sahifalari yagona uslubga keltirildi, header noutbuk ekranlariga moslashdi.',
        ],
    ],
    36 => [
        'commit' => '9319d00', 'date' => '2026-11-29', 'time' => '14:14:54', 'url' => 'https://lingo.vexa.uz',
        'title' => 'XAVFSIZLIK: HAR BIR SO‘ROVDA CSRF VA TELEGRAM WEBHOOK MAXFIY KALITI',
        'card' => '36. Xavfsizlik', 'overview' => 'Formalar va bot manzili begona so‘rovlardan himoyalandi.',
        'items' => [
            ['CSRF', 'Har bir POST so‘rovda CSRF token tekshiriladi', 'Begona saytdan yuborilgan formalar rad etiladi.'],
            ['WEBHOOK', 'Telegram webhook maxfiy kalitsiz chaqiruvlarni qabul qilmaydi', 'Bot manziliga soxta so‘rov yuborib bo‘lmaydi.'],
            ['SOZLAMALAR', 'Redis ma’lumotlari .env fayliga ko‘chirildi', 'Maxfiy ma’lumotlar koddan chiqarildi.'],
        ],
        'bullets' => [
            '<b>CSRF:</b> saytdagi har bir POST so‘rovda token tekshiriladi.',
            '<b>Telegram webhook:</b> maxfiy kalit sarlavhasisiz kelgan chaqiruvlar rad etiladi.',
            '<b>Maxfiy sozlamalar:</b> Redis ma’lumotlari koddan .env fayliga ko‘chirildi.',
        ],
    ],
    37 => [
        'commit' => 'd717ac8', 'date' => '2026-11-29', 'time' => '14:27:05', 'url' => 'https://lingo.vexa.uz/courses',
        'title' => 'O‘QUV YO‘NALISHLARI: SAYOHAT, DIASPORA, RUS TILIDA SO‘ZLASHUVCHILAR VA MADANIYAT',
        'card' => '37. O‘quv yo‘nalishlari', 'overview' => 'O‘quvchi o‘z maqsadiga mos yo‘nalishni tanlaydi, har birida to‘liq dars to‘plami.',
        'items' => [
            ['YO‘NALISH', 'O‘quvchi o‘quv yo‘nalishini tanlaydi', 'Sayohat, diaspora, rus tilida so‘zlashuvchilar, madaniyat.'],
            ['KONTENT', 'Sayohat va diaspora yo‘nalishlari 10 tadan mavzuga yetdi', 'Yangi darslar uchun kerakli ikonlar qo‘shildi.'],
            ['RUS TILI', 'Rus tilida so‘zlashuvchilar uchun 10 darslik kurs', 'So‘z ma’nolari rus tilida ko‘rsatiladi.'],
        ],
        'bullets' => [
            '<b>Yo‘nalish tanlash:</b> o‘quvchi sayohat, diaspora, rus tilida so‘zlashuvchilar yoki madaniyat yo‘nalishini tanlaydi.',
            '<b>Kontent:</b> sayohat va diaspora yo‘nalishlari 10 tadan mavzuga yetkazildi.',
            '<b>Rus tilida so‘zlashuvchilar kursi:</b> 10 dars, so‘z ma’nolari rus tilida beriladi.',
        ],
    ],
    38 => [
        'commit' => '88cdd80', 'date' => '2026-11-29', 'time' => '14:16:19', 'url' => 'https://lingo.vexa.uz',
        'title' => 'PILOT: KIRISH VA YAKUNIY TEST, PILOT GURUHLAR, DARS BAHOSI VA HAKAMLAR UCHUN DEMO-ROL',
        'card' => '38. Pilot dasturi', 'overview' => 'O‘quvchilar natijasini kurs boshida va oxirida o‘lchash va pilot hisobotini yig‘ish.',
        'items' => [
            ['TESTLAR', 'Har bir kurs uchun kirish va yakuniy test', 'O‘quvchining o‘sishi raqamda ko‘rinadi.'],
            ['PILOT', 'Rozilik bilan pilot guruhlar va dars bahosi 1–5', '«Premium tez orada» qiziqish tugmasi, admin hisoboti.'],
            ['DEMO-ROL', 'Hakamlar uchun faqat ko‘rish huquqli demo-rol', 'Admin panelni ko‘radi, hech narsani o‘zgartira olmaydi.'],
        ],
        'bullets' => [
            '<b>Kirish va yakuniy test:</b> har bir kursda o‘quvchining o‘sishi o‘lchanadi.',
            '<b>Pilot guruhlar:</b> rozilik bilan qo‘shish, dars bahosi 1–5, «Premium tez orada» qiziqish tugmasi va /admin/pilot hisoboti.',
            '<b>Hakamlar uchun demo-rol:</b> admin panelni faqat ko‘rish huquqi bilan ochadi.',
        ],
    ],
    39 => [
        'commit' => '98a800e', 'date' => '2026-11-29', 'time' => '15:20:33', 'url' => 'https://lingo.vexa.uz',
        'title' => 'TILLAR: RUS INTERFEYSI, YANGI LOTIN YOZUVI VA PWA YANGILANISHI',
        'card' => '39. Tillar va PWA', 'overview' => 'Sayt uch tilda, o‘zbekcha matnlar yangi lotin yozuvida, yangilanishlar darhol yetib boradi.',
        'items' => [
            ['RUS TILI', 'Rus tilidagi interfeys: UZ / EN / RU almashtirgich', 'Inglizcha tarjimaga 61 ta yetishmagan satr qo‘shildi.'],
            ['YOZUV', 'O‘zbekcha matnlar yangi lotin yozuvida (ö/ğ/ş/ç)', 'algor.uz dagi kabi.'],
            ['PWA', 'Service worker eski app.js/CSS ni bermaydigan bo‘ldi', 'Yangilanish chiqqanda foydalanuvchiga darhol yetadi.'],
        ],
        'bullets' => [
            '<b>Rus interfeysi:</b> sayt endi UZ / EN / RU tillarida, inglizcha tarjimaga 61 ta yetishmagan satr qo‘shildi.',
            '<b>Yangi lotin yozuvi:</b> o‘zbekcha matnlar algor.uz dagi kabi ö/ğ/ş/ç bilan ko‘rsatiladi.',
            '<b>PWA:</b> service worker deploydan keyin eski app.js/CSS fayllarini bermaydi.',
        ],
    ],
];

$send = in_array('--send', $argv, true);
$chatId = telegram_dev_chat_id();
$topicId = telegram_dev_topic_id('releases');

foreach ($stages as $n => $s) {
    $png = __DIR__ . '/../public/og/historic-change-' . $n . '.png';
    $items = array_map(fn ($i) => ['label' => to_new_latin($i[0]), 'text' => to_new_latin($i[1]), 'sub' => to_new_latin($i[2])], $s['items']);
    generateCommitCard($s['commit'], $s['time'] . ' (' . $s['date'] . ')', to_new_latin($s['card']), $n . '-BOSQICH', to_new_latin($s['overview']), $items, $png);

    $caption = implode("\n", array_merge([
        '✨ <b>' . $n . '-BOSQICH: ' . $s['title'] . '</b>',
        '',
        '📅 <b>Sana:</b> ' . $s['date'],
        '⏰ <b>Vaqt:</b> ' . $s['time'],
        '🔗 <b>Commit:</b> <code>' . $s['commit'] . '</code>',
        '🌐 <b>Loyiha:</b> <a href="https://lingo.vexa.uz">lingo.vexa.uz</a> (LingoUz)',
        '',
        '📝 <b>Batafsil ma’lumot:</b>',
    ], array_map(fn ($b) => '• ' . $b, $s['bullets'])));

    if (! $send) {
        echo "[dry] {$n}: " . mb_strlen($caption) . " chars, {$png}\n";
        continue;
    }
    $buttons = ['inline_keyboard' => [[['text' => '🌐 Saytda Ko‘rish', 'url' => $s['url']]]]];
    $res = telegram_send_photo($chatId, $png, $caption, $buttons, 'HTML', 'uz', $topicId);
    if (empty($res['ok'])) {
        echo "{$n}: FAILED " . json_encode($res, JSON_UNESCAPED_UNICODE) . "\n";
        exit(1);
    }
    echo "{$n}: sent (message_id " . ($res['result']['message_id'] ?? '?') . ")\n";
    sleep(3);
}
