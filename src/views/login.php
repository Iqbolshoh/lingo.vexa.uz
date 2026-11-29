<link rel="stylesheet" href="/assets/pages-public.css?v=<?= filemtime(__DIR__ . '/../../public/assets/pages-public.css') ?>">
<div class="auth-page pp-auth">
    <div class="container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="pp-auth-mascot"><?= mascot('welcome', 96) ?></div>
                <h1><?= t('Tizimga Kirish') ?></h1>
                <p><?= t('LingoUz ta’lim paneliga xush kelibsiz!') ?></p>
            </div>

            <?php if (!empty($currentUser)): ?>
                <div class="current-session-box pp-session-box">
                    <div class="pp-session-text"><?= icon('user', '', 16) ?> <?= t('Siz hozir :name sifatida tizimdasiz.', ['name' => $currentUser['display_name']]) ?></div>
                    <div class="pp-session-actions">
                        <a href="<?= in_array($currentUser['role'], ['admin', 'viewer'], true) ? '/admin' : '/dashboard' ?>" class="btn btn-primary btn-sm">
                            <?= icon('layers', '', 14) ?> <?= t('Panelga o‘tish') ?>
                        </a>
                        <form action="/logout" method="POST" class="inline-form">
                            <?= lingo_csrf_field() ?>
                            <button type="submit" class="btn btn-danger btn-sm"><?= icon('log-out', '', 14) ?> <?= t('Tizimdan chiqish') ?></button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (empty($currentUser)): ?><?= google_button(t('Google orqali kirish')) ?><?php endif; ?>

            <form action="/login" method="POST" class="auth-form" id="loginForm">
                <?= lingo_csrf_field() ?>

                <div class="form-group">
                    <label for="email"><?= t('Elektron pochta yoki Login') ?></label>
                    <input type="text" id="email" name="email" required autocomplete="username" placeholder="<?= t('demo@lingo.uz yoki demo') ?>">
                </div>

                <div class="form-group">
                    <label for="password"><?= t('Parol') ?></label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="<?= t('Parolni kiriting') ?>">
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    <?= t('Kirish') ?> <?= icon('arrow-right', '', 18) ?>
                </button>
            </form>

            <div class="auth-footer">
                <span><?= t('Hali hisobingiz yo‘qmi?') ?></span>
                <a href="/register"><?= t('Ro‘yxatdan o‘tish') ?></a>
            </div>
        </div>
    </div>
</div>
