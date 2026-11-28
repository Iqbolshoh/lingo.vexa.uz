<link rel="stylesheet" href="/assets/pages-public.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-public.css') ?>">
<div class="legal-page pp-legal">
    <div class="container">
        <section class="pg-hero pp-legal-hero">
            <span class="hero-chip"><?= icon('shield-check', '', 14) ?> <?= t('XAVFSIZLIK VA MAXFIYLIK') ?></span>
            <h1><?= t('Maxfiylik va bolalar xavfsizligi siyosati (COPPA)') ?></h1>
            <p class="pp-legal-meta"><?= icon('calendar', '', 15) ?> <?= t('Oxirgi yangilanish: 21-noyabr 2026 | Versiya 1.1') ?></p>
        </section>
        <div class="legal-card">
            <div class="legal-content">
                <h3><?= t('1. Umumiy qoidalar') ?></h3>
                <p><?= t('LingoUz — o‘zbek tilini o‘rganmoqchi bo‘lgan hamma uchun platforma: bolalar, kattalar va sayyohlar. Biz foydalanuvchilar, ayniqsa bolalarning onlayn xavfsizligini birinchi o‘ringa qo‘yamiz va AQShning <strong>COPPA (Children’s Online Privacy Protection Act)</strong> talablariga rioya qilamiz.') ?></p>

                <h3><?= t('2. Biz qanday ma’lumotlarni yig‘amiz?') ?></h3>
                <ul>
                    <li><?= t('<strong>Hisob uchun:</strong> ism yoki taxallus, email, yosh toifasi (aniq tug‘ilgan sana so‘ralmaydi), vaqt zonasi va dars natijalari.') ?></li>
                    <li><?= t('<strong>Tanishuv javoblari:</strong> o‘rganish maqsadi, qiziqishlar va kunlik maqsad — faqat darslarni moslashtirish uchun.') ?></li>
                    <li><?= t('<strong>Nimalarni yig‘maymiz:</strong> to‘liq familiya, yashash manzili, maktab yoki bolaning shaxsiy telefon raqami talab qilinmaydi.') ?></li>
                </ul>

                <h3><?= t('3. Bolalar va ota-onalar roziligi') ?></h3>
                <p><?= t('13 yoshgacha bo‘lgan bolaning profili faqat ota-onasi yoki qonuniy vasiysi roziligi bilan ochiladi. Ota-ona istalgan vaqtda profilni ko‘rishi, tahrirlashi yoki to‘liq o‘chirishni so‘rashi mumkin.') ?></p>

                <h3><?= t('4. Jonli Zoom darslari xavfsizligi') ?></h3>
                <p><?= t('Jonli darslarda har doim mentor nazorati bor. Xonaga faqat ro‘yxatdan o‘tgan qatnashchilar «Kutish xonasi» orqali kiritiladi. Bolalar va kattalar guruhlari alohida. Darslar qatnashchilarning roziligisiz yozib olinmaydi va tarqatilmaydi.') ?></p>

                <h3><?= t('5. Aloqa') ?></h3>
                <p><?= t('Maxfiylik bo‘yicha savollar yoki ma’lumotlarni o‘chirish talabi uchun yozing:') ?> <a class="pp-mail" href="mailto:privacy@vexa.uz">privacy@vexa.uz</a></p>
            </div>

            <div class="pp-legal-actions">
                <a href="/" class="btn btn-primary"><?= icon('arrow-left', '', 16) ?> <?= t('Bosh sahifaga qaytish') ?></a>
            </div>
        </div>
    </div>
</div>
