<link rel="stylesheet" href="/assets/pages-public.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-public.css') ?>">
<div class="legal-page pp-legal">
    <div class="container">
        <section class="pg-hero pp-legal-hero">
            <span class="hero-chip"><?= icon('shield-check', '', 14) ?> <?= t('XAVFSIZLIK VA MAXFIYLIK') ?></span>
            <h1><?= t('Maxfiylik va bolalar xavfsizligi siyosati (COPPA)') ?></h1>
            <p class="pp-legal-meta"><?= icon('calendar', '', 15) ?> <?= t('Oxirgi yangilaniş: 21-noyabr 2026 | Versiya 1.1') ?></p>
        </section>
        <div class="legal-card">
            <div class="legal-content">
                <h3><?= t('1. Umumiy qoidalar') ?></h3>
                <p><?= t('LingoUz — özbek tilini örganmoqçi bölgan hamma uçun platforma: bolalar, kattalar va sayyohlar. Biz foydalanuvçilar, ayniqsa bolalarning onlayn xavfsizligini birinçi öringa qöyamiz va AQŞning <strong>COPPA (Children’s Online Privacy Protection Act)</strong> talablariga rioya qilamiz.') ?></p>

                <h3><?= t('2. Biz qanday ma’lumotlarni yiğamiz?') ?></h3>
                <ul>
                    <li><?= t('<strong>Hisob uçun:</strong> ism yoki taxallus, email, yoş toifasi (aniq tuğilgan sana söralmaydi), vaqt zonasi va dars natijalari.') ?></li>
                    <li><?= t('<strong>Tanişuv javoblari:</strong> örganiş maqsadi, qiziqişlar va kunlik maqsad — faqat darslarni moslaştiriş uçun.') ?></li>
                    <li><?= t('<strong>Nimalarni yiğmaymiz:</strong> töliq familiya, yaşaş manzili, maktab yoki bolaning şaxsiy telefon raqami talab qilinmaydi.') ?></li>
                </ul>

                <h3><?= t('3. Bolalar va ota-onalar roziligi') ?></h3>
                <p><?= t('13 yoşgaça bölgan bolaning profili faqat ota-onasi yoki qonuniy vasiysi roziligi bilan oçiladi. Ota-ona istalgan vaqtda profilni körişi, tahrirlaşi yoki töliq öçirişni söraşi mumkin.') ?></p>

                <h3><?= t('4. Jonli Zoom darslari xavfsizligi') ?></h3>
                <p><?= t('Jonli darslarda har doim mentor nazorati bor. Xonaga faqat röyxatdan ötgan qatnaşçilar «Kutiş xonasi» orqali kiritiladi. Bolalar va kattalar guruhlari alohida. Darslar qatnaşçilarning roziligisiz yozib olinmaydi va tarqatilmaydi.') ?></p>

                <h3><?= t('5. Aloqa') ?></h3>
                <p><?= t('Maxfiylik böyiça savollar yoki ma’lumotlarni öçiriş talabi uçun yozing:') ?> <a class="pp-mail" href="mailto:privacy@vexa.uz">privacy@vexa.uz</a></p>
            </div>

            <div class="pp-legal-actions">
                <a href="/" class="btn btn-primary"><?= icon('arrow-left', '', 16) ?> <?= t('Boş sahifaga qaytiş') ?></a>
            </div>
        </div>
    </div>
</div>
