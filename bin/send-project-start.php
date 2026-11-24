<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/telegram.php';

$chatId = telegram_dev_chat_id();
$topicId = telegram_dev_topic_id('releases'); // 18
$photoPath = __DIR__ . '/../public/og/real-change-1.png';

$caption = implode("\n", [
    "🚀 <b>LOYIHAGA ASOS SOLINISHI — 1-BOSQICH (ENG BIRINCHI QADAM)</b>",
    "",
    "📅 <b>Sana:</b> 2026-11-18",
    "⏰ <b>Boshlangan vaqti:</b> 15:54:53 – 16:05:53",
    "🌐 <b>Loyiha:</b> <a href=\"https://lingo.vexa.uz\">lingo.vexa.uz</a> (LingoUz)",
    "",
    "📝 <b>Batafsil ma’lumot:</b>",
    "• <b>Loyiha repozitoriysi ochildi:</b> Webhooklar, muhit sozlamalari (.env) va server strukturasiga asos solindi.",
    "• <b>To‘liq MVP ishga tushirildi:</b> Ilk 5 ta interaktiv dars, 80% o‘tish balli bilan bilimlarni qulflash mexanizmi va talaffuz audiolari yaratildi.",
    "• <b>Boshqaruv panellari:</b> O‘quvchi shaxsiy kabineti (Dashboard), ota-onalar ro‘yxatdan o‘tishi va ma’murlar uchun Admin panel ishga tushirildi.",
    "",
    "<i>Loyihaning tamal toshi qo‘yilgan paytdan boshlab barcha o‘zgarishlarni ketma-ket ko‘rib chiqamiz.</i>",
]);

$buttons = [
    'inline_keyboard' => [
        [
            ['text' => '🌐 Saytda ko‘rish', 'url' => 'https://lingo.vexa.uz'],
        ]
    ]
];

$res = telegram_send_photo($chatId, $photoPath, $caption, $buttons, 'HTML', 'uz', $topicId);

echo "Natija: " . (!empty($res['ok']) ? "Muvaffaqiyatli yuborildi (message_id: " . ($res['result']['message_id'] ?? 'n/a') . ")" : "Xatolik: " . json_encode($res)) . "\n";
