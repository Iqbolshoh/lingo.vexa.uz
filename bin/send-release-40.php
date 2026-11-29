<?php

declare(strict_types=1);

// Release post for stage 40 (2026-11-29, admin action journal) to the dev group's Releases topic.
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
    40 => [
        'commit' => 'b40884e', 'date' => '2026-11-29', 'time' => '17:55:10', 'url' => 'https://lingo.vexa.uz/admin/journal',
        'title' => 'ADMIN PANEL: HARAKATLAR JURNALI',
        'card' => '40. Harakatlar jurnali', 'overview' => 'Kim, qachon va nimani o‘zgartirgani endi admin panelda bir joyda ko‘rinadi.',
        'items' => [
            ['JURNAL', 'Kurs, dars, lug‘at, savol, o‘quvchi va sozlamalar', 'Har bir o‘zgarish va CSV yuklab olish yoziladi.'],
            ['FILTR', 'Admin, harakat turi va sana bo‘yicha saralash', 'Toshkent vaqti, sahifada 50 ta yozuv.'],
            ['XAVFSIZLIK', 'Parol va maxfiy kalitlar hech qachon yozilmaydi', 'Demo-hakam IP manzillarni ko‘rmaydi.'],
        ],
        'bullets' => [
            '<b>Harakatlar jurnali:</b> admin paneldagi yangi bo‘lim (/admin/journal) — kim, qachon va nimani o‘zgartirgani bir joyda.',
            '<b>Nima yoziladi:</b> kurs, dars, lug‘at, test savoli, o‘quvchi, ariza, jonli dars va sozlamalardagi har bir o‘zgarish hamda CSV yuklab olishlar.',
            '<b>Qulaylik:</b> admin, harakat turi va sana bo‘yicha filtr; har bir yozuvdan o‘zgargan sahifaga bir bosishda o‘tish.',
            '<b>Xavfsizlik:</b> parollar va maxfiy kalitlar jurnalga yozilmaydi, demo-hakam hisobi IP manzillarni ko‘rmaydi.',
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
