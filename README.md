# LingoUZ — Not Just Uzbek

> **Sayt:** [https://lingo.vexa.uz](https://lingo.vexa.uz)
> O‘zbek tilini maqsadga mos, interaktiv va madaniyat bilan bog‘langan tarzda o‘rgatish platformasi.

LingoUZ hammaga bitta umumiy kursni bermaydi: o‘rganuvchi avval o‘z yo‘nalishini tanlaydi, keyin qisqa darslar, audio, mashqlar, test (80% mezon) va progress orqali o‘sadi.

## O‘quv yo‘nalishlari

| Yo‘nalish | Kimlar uchun | Kurs |
|---|---|---|
| Sayohatchilar | O‘zbekistonga kelgan turistlar va xalqaro talabalar | Sayohatchilar uchun o‘zbek tili |
| Diaspora | AQSH va Yevropadagi o‘zbek oilalari farzandlari | O‘zbek tili: ilk qadamlar |
| Rus tilida so‘zlashuvchilar | Ruscha izoh bilan boshlang‘ich o‘rganuvchilar | O‘zbek tili: rus tilida so‘zlashuvchilar uchun |
| Madaniyat | O‘zbek madaniyatiga qiziquvchilar | Ikki madaniyat ko‘prigi |

## Imkoniyatlar

- **Dars sikli:** vaziyat → yangi so‘zlar → tinglash va talaffuz → tushunish → mashq → amaliy dialog → mini-test va takrorlash.
- **Mashq turlari:** tanlash, tinglab tushunish, gap tuzish, yozish; flashcards.
- **Gamifikatsiya:** XP, streak, tangalar, nishonlar, haftalik reyting, kurs diplomi va QR orqali tekshirish.
- **Audio:** so‘z va gaplar brauzerning nutq sintezi (Web Speech API) orqali o‘qiladi; talaffuzni mikrofon orqali tekshirish mashqi.
- **Ertaklar:** 4 ta ovozli xalq ertagi va tushunish savollari.
- **Telegram bot:** @vexa_lingo_bot — kunlik so‘z, streak eslatmasi, viktorina.
- **Kirish:** email va parol yoki Google; qurilma 1 yil eslab qolinadi.
- **Admin panel:** kurslar, darslar, lug‘at, savollar, o‘quvchilar, baholar jadvali, statistika (DAU/WAU/MAU), arizalar, jonli darslar, CSV eksport; himoya uchun faqat ko‘rish huquqli demo hisob. Batafsil: [docs/admin-panel-audit.md](docs/admin-panel-audit.md).
- **PWA:** telefonga ilova sifatida o‘rnatiladi.
- **Interfeys:** o‘zbekcha, inglizcha va ruscha; amaldagi o‘zbek lotin alifbosi (o‘, g‘, sh, ch).

## Texnologiyalar

- PHP 8.5, Laravel 13 (marshrutlash va CLI), ilova mantiqi `src/` ichida.
- MySQL 8.4, Redis (kesh).
- Nginx, HTTPS, alohida php-fpm pool.
- Frontend: CSS, vanilla JavaScript, Web Audio va Web Speech API, Service Worker.

## Loyiha tuzilishi

```text
├── app/, bootstrap/, config/   Laravel qobig‘i
├── routes/web.php             Barcha marshrutlar
├── src/
│   ├── bootstrap.php          DB, seans, CSRF, yordamchi funksiyalar
│   ├── auth.php               Google orqali kirish va "eslab qolish"
│   ├── handlers.php           O‘quvchi sahifalari
│   ├── learning.php           Kurs/dars mantiqi
│   ├── onboarding.php         Yo‘nalish tanlash va daraja testi
│   ├── admin.php, stats.php   Admin panel
│   ├── telegram.php           Telegram bot
│   ├── content*.php           Kurs kontenti
│   ├── lang/                  Inglizcha tarjimalar
│   └── views/                 Sahifa shablonlari
├── database/mysql/            MySQL migratsiyalari (SQL)
├── docs/                      Hujjatlar
└── public/                    Web root, CSS, JS, PWA
```

## Ishga tushirish

```bash
composer install
cp .env.example .env            # DB_*, REDIS_*, GOOGLE_CLIENT_ID/SECRET
php bin/seed-demo.php
php -S localhost:8000 -t public
```

## Mualliflik huquqi

© 2026 LingoUZ. Barcha huquqlar himoyalangan.
