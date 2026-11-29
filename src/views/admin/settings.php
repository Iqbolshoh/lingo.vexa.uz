<link rel="stylesheet" href="/assets/pages-admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/pages-admin.css') ?>">
<div class="container adm adm-x">
    <?php require __DIR__ . '/_side.php'; ?>
    <main class="adm-main">
        <div class="adm-head"><div><div class="crumbs"><a href="/admin">Admin</a> / Sozlamalar</div><h1>Sozlamalar</h1></div></div>
        <div class="grid-2" style="align-items:start">
            <form method="POST" action="/admin/settings/password" class="card">
                <?= lingo_csrf_field() ?>
                <h3 class="card-title"><?= icon('lock', '', 20) ?> Parolni almashtirish</h3>
                <div class="adm-form" style="grid-template-columns:1fr">
                    <div class="field"><label>Joriy parol</label><input type="password" name="current_password" required autocomplete="current-password"></div>
                    <div class="field"><label>Yangi parol</label><input type="password" name="new_password" required minlength="8" autocomplete="new-password"><div class="hint">Kamida 8 belgi. Demo parolni (admin123) albatta almashtiring.</div></div>
                </div>
                <div class="form-foot"><button class="btn btn-primary">Saqlash</button></div>
            </form>
            <div class="stack-sm">
                <div class="tbl-wrap adm-list">
                    <table class="tbl tbl-narrow">
                        <thead><tr><th class="col-index">#</th><th>Administrator</th><th>Qo‘shilgan</th></tr></thead>
                        <tbody>
                        <?php foreach ($admins as $i => $a): ?>
                            <tr><td class="col-index"><?= $i + 1 ?></td><td><span class="t-title"><?= e($a['display_name']) ?></span><?= (int) $a['id'] === (int) $me['id'] ? ' <span class="tag tag-emerald">siz</span>' : '' ?><div class="t-sub"><?= e(admin_email($a['email'])) ?></div></td><td class="t-sub"><?= e(substr((string) $a['created_at'], 0, 10)) ?></td></tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <form method="POST" action="/admin/settings/admins" class="card">
                    <?= lingo_csrf_field() ?>
                    <h3 class="card-title"><?= icon('shield-check', '', 20) ?> Yangi administrator / ustoz</h3>
                    <div class="adm-form" style="grid-template-columns:1fr">
                        <div class="field"><label>Ism</label><input type="text" name="display_name" required maxlength="80"></div>
                        <div class="field"><label>Email</label><input type="email" name="email" required maxlength="160"></div>
                        <div class="field"><label>Parol</label><input type="password" name="password" required minlength="8" autocomplete="new-password"></div>
                    </div>
                    <div class="form-foot"><button class="btn btn-primary"><?= icon('check-circle', '', 16) ?> Qo‘shish</button></div>
                </form>
            </div>
        </div>

        <div class="tg-wrap">
            <div class="card tg-card">
                <div class="tg-head">
                    <div>
                        <h3 class="card-title tg-title">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69a.2.2 0 00-.05-.18c-.06-.05-.14-.03-.21-.02-.09.02-1.49.95-4.22 2.79-.4.27-.76.41-1.08.4-.36-.01-1.04-.2-1.55-.37-.63-.2-1.12-.31-1.08-.66.02-.18.27-.36.75-.55 2.92-1.27 4.86-2.11 5.83-2.51 2.78-1.16 3.35-1.36 3.73-1.36.08 0 .27.02.39.12.1.08.13.19.14.27-.01.06.01.24 0 .38z" fill="#0284c7"/></svg>
                            Telegram Bot Sozlamalari (Kunlik so‘z & Streak eslatmasi)
                        </h3>
                        <div class="hint tg-lead">O‘quvchilarga har kuni 1 ta yangi so‘z, mini-viktorina va streak eslatmalarini yuboruvchi rasmiy bot.</div>
                    </div>
                    <div class="tg-tags">
                        <span class="tag tag-emerald">Ulangan o‘quvchilar: <b><?= (int) ($tgLinkedCount ?? 0) ?></b> ta</span>
                        <span class="tag tag-gold">Yuborilgan xabarlar: <b><?= (int) ($tgLogsCount ?? 0) ?></b> ta</span>
                    </div>
                </div>

                <form method="POST" action="/admin/settings/telegram" class="adm-form">
                    <?= lingo_csrf_field() ?>
                    <div class="field">
                        <label>Bot Token (BotFather bergan token)</label>
                        <input type="text" name="telegram_bot_token" value="<?= e($tgToken ?? '') ?>" placeholder="123456789:ABCdefGhIJKlmNoPQRsTUVwxyZ" autocomplete="off">
                        <div class="hint">Tokenni kiritib "Saqlash" tugmasini bosing. Bo‘sh bo‘lsa .env dagi qiymat olinadi.</div>
                    </div>
                    <div class="field">
                        <label>Bot Username</label>
                        <input type="text" name="telegram_bot_username" value="<?= e($tgUsername ?? 'vexa_lingo_bot') ?>" placeholder="vexa_lingo_bot" autocomplete="off">
                        <div class="hint">Foydalanuvchilar bir bosishda ulanishi uchun bot username'i (masalan: vexa_lingo_bot).</div>
                    </div>
                    <div class="field full">
                        <label>Dasturchilar guruhi Chat ID (Dev & Updates Group)</label>
                        <input type="text" name="telegram_dev_chat_id" value="<?= e($tgDevChatId ?? '-1003979299740') ?>" placeholder="-1003979299740" autocomplete="off">
                        <div class="hint">Dastur yangilanishlari, yangi ro‘yxatdan o‘tganlar va arizalar avtomatik yuboriladigan guruh ID si.</div>
                    </div>
                    <div class="field full">
                        <label>Webhook URL (Telegramdan xabarlarni qabul qilish manzili)</label>
                        <input type="text" readonly value="https://lingo.vexa.uz/api/telegram/webhook" class="tg-mono">
                    </div>
                    <div class="full form-foot tg-save">
                        <button type="submit" class="btn btn-primary"><?= icon('check-circle', '', 16) ?> Sozlamalarni saqlash</button>
                    </div>
                </form>

                <div class="tg-tools">
                    <form method="POST" action="/admin/settings/telegram/webhook" class="inline-form">
                        <?= lingo_csrf_field() ?>
                        <button type="submit" class="btn btn-ghost btn-sm" title="Telegram API ga ushbu sayt webhook manzilini ro‘yxatdan o‘tkazadi">
                            <?= icon('zap', 'ui-ico', 16) ?> Webhookni o‘rnatish (Set Webhook)
                        </button>
                    </form>
                    <form method="POST" action="/admin/settings/telegram/broadcast" class="inline-form" onsubmit="return confirm('Barcha ulangan obunachilarga hozir kunlik so‘z va test yuborilsinmi?')">
                        <?= lingo_csrf_field() ?>
                        <button type="submit" class="btn btn-ghost btn-sm" title="Barcha ulangan foydalanuvchilarga sinov xabarini yuboradi">
                            <?= icon('send', 'ui-ico', 16) ?> Kunlik xabarni sinab ko‘rish (Test Broadcast)
                        </button>
                    </form>
                    <form method="POST" action="/admin/settings/telegram/dev-notify" class="inline-form">
                        <?= lingo_csrf_field() ?>
                        <input type="hidden" name="message" value="🔔 LingoUz test sinovi: Dasturchilar guruhi bilan aloqa to‘liq o‘rnatildi va faol!">
                        <button type="submit" class="btn btn-ghost btn-sm tg-accent" title="Dasturchilar guruhiga test xabarini yuboradi">
                            <?= icon('message-square', 'ui-ico', 16) ?> Guruhga test yuborish
                        </button>
                    </form>
                    <div class="hint tg-cron">Eslatma: Kunlik avtomatik yuborish uchun cron: <code>php /var/www/startups/lingo/artisan lingo:telegram-daily</code></div>
                </div>

                <div class="tg-post">
                    <h4>
                        <?= icon('megaphone', 'ui-ico', 16) ?> Dasturchilar guruhiga yangilanish / e’lon yuborish
                    </h4>
                    <form method="POST" action="/admin/settings/telegram/dev-post" class="tg-post-form">
                        <?= lingo_csrf_field() ?>
                        <input type="text" name="title" placeholder="Yangilanish mavzusi (masalan: Yangi viktorina va ovoz effektlari)" required>
                        <textarea name="notes" rows="3" placeholder="O‘zgarishlar va yangiliklar (har bir qator 1 ta punkt bo‘ladi)"></textarea>
                        <div>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <?= icon('send', 'ui-ico', 16) ?> Guruhga e’lon sifatida yuborish
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>
