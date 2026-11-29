# LingoUZ — admin panel texnik auditi

> Loyiha hujjatining 5-bo‘limi va Ilova B talabiga javob. Har bir modul jonli saytda (https://lingo.vexa.uz/admin) admin sifatida ochib tekshirildi.
> Sana: 2026-11-29. Holat belgilari: **Ishlaydi** · **Qisman** · **Kerak** (ishlab chiqilishi kerak).

## 1. Modullar holati

| Bo‘lim | Imkoniyatlar | Holat | Izoh |
|---|---|---|---|
| Umumiy ko‘rinish (`/admin`) | O‘quvchilar, kurs/dars/so‘z/savol soni, 7 kunlik faollar, testdan o‘tish foizi, 14 kunlik faollik grafigi, har bir dars bo‘yicha o‘zlashtirish, eng qiyin savollar, oxirgi urinishlar | Ishlaydi | — |
| Kurslar (`/admin/courses`) | Kurs yaratish, tahrirlash, o‘chirish, nashr holati, tartib, UZ/EN matnlar | Ishlaydi | — |
| Darslar | Dars yaratish, tahrirlash, o‘chirish, kurs ichida tartiblash, video havola, o‘qish matni, madaniy izoh, o‘tish bali (80%) | Ishlaydi | — |
| Lug‘at va audio | So‘z, tarjima, talaffuz, misol qo‘shish/tahrirlash/o‘chirish | Ishlaydi | Audio brauzer ovozi (Web Speech) orqali yaratiladi; yozib olingan audio fayl yuklash yo‘q — **Kerak** |
| Test va baholash | 4 turdagi savol (tanlash, tinglash, gap tuzish, yozish), tartiblash, tushuntirish, o‘tish mezoni | Ishlaydi | — |
| O‘quvchilar (`/admin/students`) | Ro‘yxat, qidiruv, profil, tahrirlash, parolni tiklash, progressni nollash, darsni qo‘lda ochish, o‘chirish | Ishlaydi | — |
| Baholar jadvali (`/admin/gradebook`) | O‘quvchi × dars matritsasi, CSV eksport | Ishlaydi | — |
| Statistika (`/admin/stats`) | DAU/WAU/MAU, ro‘yxatdan o‘tish dinamikasi, motivlar, yosh/daraja taqsimoti | Ishlaydi | — |
| Pilot hisoboti (`/admin/pilot`) | Pilot guruhi yoki yo‘nalish bo‘yicha: ishtirokchilar, rozilik, dars boshlagan/tugatganlar, 80%+ ulushi, 1-/4-hafta qaytish, pre/post test o‘sishi, dars bahosi, Premium qiziqish | Ishlaydi (2026-11-29) | — |
| Arizalar (`/admin/enrollments`) | Ota-onalar arizalari, holatini o‘zgartirish | Ishlaydi | — |
| Jonli darslar (`/admin/live`) | Jonli dars jadvali yaratish/tahrirlash/o‘chirish | Ishlaydi | — |
| Sozlamalar (`/admin/settings`) | Admin parolini almashtirish, yangi admin qo‘shish, Telegram bot sozlamalari, webhook, test xabar | Ishlaydi | — |
| Eksport | O‘quvchilar CSV, baholar CSV, umumiy eksport | Ishlaydi | — |
| Telegram bot | Ulanish, kunlik so‘z, streak eslatmasi, viktorina, dasturchilar guruhiga hodisalar | Ishlaydi | — |

## 2. Rollar va ruxsatlar

| Rol | Nima qila oladi | Holat |
|---|---|---|
| `admin` | Butun admin panel | Ishlaydi |
| `student` | O‘z darslari, progress, profil, reyting | Ishlaydi |
| `viewer` — demo (faqat ko‘rish) admin | Butun admin panelni ko‘radi; o‘zgartirish, eksport o‘chirilgan; email/telefon/bot tokeni yashirilgan | Ishlaydi (2026-11-29) |
| Ota-ona, o‘qituvchi | Farzand/guruh progressini ko‘rish | **Kerak** (keyingi bosqich) |

## 3. Xavfsizlik

| Tekshiruv | Holat | Izoh |
|---|---|---|
| SQL so‘rovlari | Ishlaydi | Barcha so‘rovlar PDO prepared statement orqali |
| Parollar | Ishlaydi | `password_hash` (bcrypt), parol ko‘rsatish tugmasi |
| Kirishga urinishlar cheklovi | Ishlaydi | Noto‘g‘ri paroldan keyin 15 daqiqalik blok |
| CSRF himoyasi | Ishlaydi | 2026-11-29 da tuzatildi: avval admin formalarining ko‘pida tekshiruv yo‘q edi, endi har bir POST so‘rov tekshiriladi |
| Telegram webhook | Ishlaydi | 2026-11-29 dan maxfiy kalitsiz so‘rov rad etiladi |
| Seans va "eslab qolish" | Ishlaydi | 2026-11-29: 2 soatda tizimdan chiqarib yuborish xatosi tuzatildi; qurilma 1 yil eslab qolinadi, parol almashsa hamma qurilmalar chiqariladi |
| Google orqali kirish | Qisman | Kod tayyor; Google Cloud'da OAuth mijoz kaliti qo‘shilishi kerak |
| HTTPS, HTTP/2 | Ishlaydi | Let’s Encrypt sertifikati |
| Zaxira nusxa | Ishlaydi | Server bo‘yicha kunlik zaxira (Server Pult) + har bir katta o‘zgarishdan oldin qo‘lda dump |
| Admin harakatlari jurnali (audit log) | Ishlaydi | 2026-11-29: `/admin/journal` — har bir admin o‘zgartirishi (kim, nima, qachon, IP) yoziladi; parol va tokenlar yozilmaydi |
| Bolalar ma’lumotlari | Ishlaydi | Pilot ishtirokchisi uchun rozilik turi (o‘zi / ota-ona) va sanasi saqlanadi; 18 yoshdan kichikda ota-ona roziligi yo‘q bo‘lsa ogohlantiriladi |

## 4. Mobil va tezlik

| Tekshiruv | Holat |
|---|---|
| Moslashuvchan dizayn (telefon, planshet, kompyuter) | Ishlaydi |
| PWA — telefonga ilova sifatida o‘rnatish | Ishlaydi |
| Sahifa keshlash (Redis), statik fayllar keshi | Ishlaydi |

## 5. Keyingi ustuvor ishlar (backlog)

1. ~~Admin harakatlari jurnali.~~ Bajarildi 2026-11-29 (`/admin/journal`).
2. Yozib olingan audio fayllarni yuklash.
3. Ota-ona / o‘qituvchi rollari.
4. Premium to‘lovi (Payme/Click) — pilotda narx tasdiqlangach.
