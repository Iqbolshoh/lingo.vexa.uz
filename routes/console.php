<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('lingo:telegram-daily', function () {
    require_once base_path('src/bootstrap.php');
    require_once base_path('src/telegram.php');
    $this->info("Telegram kunlik xabarnomalarini yuboriş boşlandi...");
    $res = telegram_send_daily_broadcast();
    $this->info("Tugallandi! Jami obunaçilar: {$res['total']}, Muvaffaqiyatli: {$res['sent']}, Xato: {$res['failed']}");
})->purpose('Telegram orqali öquvçilarga kunlik yangi söz, test va streak eslatmasini yuboriş');

Artisan::command('lingo:notify-dev {message}', function (string $message) {
    require_once base_path('src/bootstrap.php');
    require_once base_path('src/telegram.php');
    $this->info("Dasturçilar guruhiga xabar yuborilmoqda: {$message}");
    $ok = telegram_notify_dev($message);
    if ($ok) {
        $this->info("Muvaffaqiyatli yuborildi!");
    } else {
        $this->error("Xabar yuborişda xatolik yuz berdi.");
    }
})->purpose('Dasturçilar guruhiga (-1003979299740) tezkor xabar yuboriş');

Artisan::command('lingo:notify-release {title} {--ver=v1.2.0}', function (string $title) {
    require_once base_path('src/bootstrap.php');
    require_once base_path('src/telegram.php');
    $ver = (string) $this->option('ver');
    $this->info("Dasturçilar guruhiga yangilaniş e'loni yuborilmoqda: {$title} ({$ver})");
    $ok = telegram_notify_release(
        $title,
        $ver,
        [
            'Telegram bot: Doimiy menyu va til tugmalari yangilandi',
            'Dasturçilar guruhi (-1003979299740) integratsiyasi faollaştirildi',
            'Ovoz va animatsiyalar butun platforma böylab integratsiya qilindi',
            'Yangi öquvçilar va arizalar böyiça avtomatik bildirişnomalar',
        ]
    );
    if ($ok) {
        $this->info("Yangilaniş muvaffaqiyatli e'lon qilindi!");
    } else {
        $this->error("Xatolik yuz berdi.");
    }
})->purpose('Dasturçilar guruhiga dastur yangilanişi va reliz e\'lonini yuboriş');

Artisan::command('lingo:dev-summary {period=evening}', function (string $period) {
    require_once base_path('src/bootstrap.php');
    require_once base_path('src/telegram.php');
    $this->info("Platforma böyiça kunlik hisobot yuborilmoqda ({$period})...");
    $ok = telegram_notify_dev_daily_summary($period);
    if ($ok) {
        $this->info("Kunlik hisobot guruhga yetkazildi!");
    } else {
        $this->error("Hisobot yuborişda xatolik.");
    }
})->purpose('Dasturçilar guruhiga kunlik platforma hisoboti (morning/evening) yuboriş');
