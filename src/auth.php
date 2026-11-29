<?php
/**
 * Persistent sign-in ("remember me", always on, like algor.uz) and Google sign-in / sign-up.
 *
 * Remember tokens: the cookie holds "selector:validator"; the table keeps the selector and a
 * SHA-256 of the validator, so a leaked table cannot be replayed as cookies. Logout deletes
 * the device's token; a password change or a Google takeover deletes all of the user's tokens.
 */

const REMEMBER_COOKIE = 'lingouz_remember';
const REMEMBER_DAYS = 365;

function remember_cookie_set(string $value, int $expires): void
{
    if (headers_sent()) {
        return;
    }
    setcookie(REMEMBER_COOKIE, $value, [
        'expires' => $expires,
        'path' => '/',
        'secure' => request_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function request_is_https(): bool
{
    return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

/** Issues a new remember token for this device. */
function remember_issue(int $userId): void
{
    $selector = bin2hex(random_bytes(12));
    $validator = bin2hex(random_bytes(32));
    $expires = time() + 86400 * REMEMBER_DAYS;
    try {
        db()->prepare('INSERT INTO remember_tokens (user_id, selector, validator_hash, user_agent, expires_at, created_at, last_used_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())')
            ->execute([$userId, $selector, hash('sha256', $validator), mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255), date('Y-m-d H:i:s', $expires)]);
    } catch (\Throwable $e) {
        error_log('remember_issue: ' . $e->getMessage());
        return;
    }
    remember_cookie_set($selector . ':' . $validator, $expires);
}

/** Signs the visitor in from the remember cookie when the session has no user. */
function remember_restore(): void
{
    if (!empty($_SESSION['user_id'])) {
        return;
    }
    $raw = (string) ($_COOKIE[REMEMBER_COOKIE] ?? '');
    if (!preg_match('/^([a-f0-9]{24}):([a-f0-9]{64})$/', $raw, $m)) {
        return;
    }
    try {
        $stmt = db()->prepare('SELECT id, user_id, validator_hash, expires_at, last_used_at FROM remember_tokens WHERE selector = ?');
        $stmt->execute([$m[1]]);
        $row = $stmt->fetch();
    } catch (\Throwable $e) {
        return;
    }
    if (!$row || strtotime((string) $row['expires_at']) < time() || !hash_equals((string) $row['validator_hash'], hash('sha256', $m[2]))) {
        if ($row && strtotime((string) $row['expires_at']) < time()) {
            db()->prepare('DELETE FROM remember_tokens WHERE id = ?')->execute([$row['id']]);
        }
        remember_cookie_set('', time() - 3600);
        return;
    }
    $user = db()->prepare('SELECT id FROM users WHERE id = ?');
    $user->execute([$row['user_id']]);
    if (!$user->fetch()) {
        return;
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $row['user_id'];
    // Slide the expiry at most once a day so an active device never has to sign in again.
    if (strtotime((string) $row['last_used_at']) < time() - 86400) {
        $expires = time() + 86400 * REMEMBER_DAYS;
        db()->prepare('UPDATE remember_tokens SET last_used_at = NOW(), expires_at = ? WHERE id = ?')
            ->execute([date('Y-m-d H:i:s', $expires), $row['id']]);
        remember_cookie_set($raw, $expires);
    }
}

/** Forgets this device (logout). */
function remember_forget_current(): void
{
    $raw = (string) ($_COOKIE[REMEMBER_COOKIE] ?? '');
    if (preg_match('/^([a-f0-9]{24}):/', $raw, $m)) {
        try {
            db()->prepare('DELETE FROM remember_tokens WHERE selector = ?')->execute([$m[1]]);
        } catch (\Throwable $e) {}
    }
    remember_cookie_set('', time() - 3600);
}

/** Signs out every device of the user (password change, account takeover). */
function remember_forget_all(int $userId): void
{
    try {
        db()->prepare('DELETE FROM remember_tokens WHERE user_id = ?')->execute([$userId]);
    } catch (\Throwable $e) {}
}

// ---------------- Google ----------------

function google_client_id(): string
{
    return (string) app_env('GOOGLE_CLIENT_ID', '');
}

function google_configured(): bool
{
    return google_client_id() !== '' && (string) app_env('GOOGLE_CLIENT_SECRET', '') !== '';
}

function google_redirect_uri(): string
{
    $host = (string) ($_SERVER['HTTP_HOST'] ?? 'lingo.vexa.uz');
    return (request_is_https() ? 'https' : 'http') . '://' . $host . '/auth/google/callback';
}

/** Only same-site relative paths may be used as the after-login target. */
function safe_intended(?string $path): ?string
{
    $path = (string) $path;
    return ($path !== '' && str_starts_with($path, '/') && !str_starts_with($path, '//') && !str_contains($path, "\\")) ? $path : null;
}

function page_auth_google(): void
{
    if (!google_configured()) {
        flash('error', t('Google orqali kirish hozircha sozlanmagan. Email va parol bilan kiring.'));
        app_redirect('/login');
    }
    if (auth_check()) {
        app_redirect('/dashboard');
    }
    $state = bin2hex(random_bytes(20));
    $_SESSION['google_oauth_state'] = $state;
    if ($intended = safe_intended($_GET['next'] ?? null)) {
        $_SESSION['auth_intended'] = $intended;
    }
    app_redirect('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
        'client_id' => google_client_id(),
        'redirect_uri' => google_redirect_uri(),
        'response_type' => 'code',
        'scope' => 'openid email profile',
        'state' => $state,
        'prompt' => 'select_account',
    ]));
}

/** POST/GET to Google over IPv4 (IPv6 handshakes stall on this server). */
function google_http(string $url, ?array $form = null, ?string $bearer = null): ?array
{
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CONNECTTIMEOUT => 6,
        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
    ];
    if ($form !== null) {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = http_build_query($form);
    }
    if ($bearer !== null) {
        $opts[CURLOPT_HTTPHEADER] = ['Authorization: Bearer ' . $bearer];
    }
    curl_setopt_array($ch, $opts);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if (!is_string($body) || $status !== 200) {
        error_log('google_http ' . parse_url($url, PHP_URL_PATH) . ' status ' . $status);
        return null;
    }
    $data = json_decode($body, true);
    return is_array($data) ? $data : null;
}

function page_auth_google_callback(): void
{
    $expected = (string) ($_SESSION['google_oauth_state'] ?? '');
    unset($_SESSION['google_oauth_state']);
    if (auth_check()) {
        // A stale tab: never switch accounts here.
        app_redirect('/dashboard');
    }
    if (isset($_GET['error']) || empty($_GET['code'])) {
        flash('error', t('Google orqali kirish bekor qilindi.'));
        app_redirect('/login');
    }
    if ($expected === '' || !hash_equals($expected, (string) ($_GET['state'] ?? ''))) {
        flash('error', t('Google orqali kirib bo‘lmadi. Qaytadan urinib ko‘ring.'));
        app_redirect('/login');
    }

    $token = google_http('https://oauth2.googleapis.com/token', [
        'code' => (string) $_GET['code'],
        'client_id' => google_client_id(),
        'client_secret' => (string) app_env('GOOGLE_CLIENT_SECRET', ''),
        'redirect_uri' => google_redirect_uri(),
        'grant_type' => 'authorization_code',
    ]);
    $info = !empty($token['access_token'])
        ? google_http('https://openidconnect.googleapis.com/v1/userinfo', null, (string) $token['access_token'])
        : null;
    $googleId = (string) ($info['sub'] ?? '');
    $email = mb_strtolower(trim((string) ($info['email'] ?? '')));
    if ($googleId === '' || $email === '' || empty($info['email_verified'])) {
        flash('error', t('Google orqali kirib bo‘lmadi. Qaytadan urinib ko‘ring.'));
        app_redirect('/login');
    }
    $name = mb_substr(trim((string) preg_replace('/\s+/', ' ', (string) ($info['name'] ?? ''))), 0, 80);
    $avatar = mb_substr((string) ($info['picture'] ?? ''), 0, 500);

    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE google_id = ?');
    $stmt->execute([$googleId]);
    $user = $stmt->fetch() ?: null;
    $isNew = false;

    if (!$user) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE LOWER(email) = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch() ?: null;
        if ($user) {
            // The same person signing in another way: link Google to the existing account. If the
            // address was never confirmed, someone else may have typed it: the address's owner, proven
            // by Google, takes the account over and the old password and devices stop working.
            $takeover = empty($user['email_verified_at']) && $user['role'] !== 'admin';
            $pdo->prepare('UPDATE users SET google_id = ?, avatar_url = COALESCE(NULLIF(avatar_url, \'\'), ?), email_verified_at = COALESCE(email_verified_at, NOW())' . ($takeover ? ", password_hash = ''" : '') . ' WHERE id = ?')
                ->execute([$googleId, $avatar, $user['id']]);
            if ($takeover) {
                remember_forget_all((int) $user['id']);
            }
        } else {
            $pdo->prepare('
                INSERT INTO users (role, display_name, email, password_hash, google_id, avatar_url, email_verified_at, age_band, language_level, timezone)
                VALUES (\'student\', ?, ?, \'\', ?, ?, NOW(), ?, ?, ?)
            ')->execute([$name !== '' ? $name : strtok($email, '@'), $email, $googleId, $avatar, '18+', 'A0', 'Asia/Tashkent']);
            $user = ['id' => (int) $pdo->lastInsertId(), 'role' => 'student', 'display_name' => $name, 'email' => $email];
            $isNew = true;
            try {
                telegram_notify_new_user(['id' => $user['id'], 'display_name' => $name . ' (Google)', 'email' => $email, 'age_band' => '18+', 'language_level' => 'A0']);
            } catch (\Throwable $e) {}
        }
    } elseif (empty($user['avatar_url']) && $avatar !== '') {
        $pdo->prepare('UPDATE users SET avatar_url = ? WHERE id = ?')->execute([$avatar, $user['id']]);
    }

    login_user($user);
    $intended = safe_intended($_SESSION['auth_intended'] ?? null);
    unset($_SESSION['auth_intended']);
    if ($isNew) {
        flash('success', t('Xush kelibsiz! Keling, avval bir-birimizni yaxshiroq tanib olaylik.'));
        app_redirect('/onboarding');
    }
    flash('success', t('Xush kelibsiz, :name!', ['name' => (string) ($user['display_name'] ?? '')], false));
    app_redirect($intended ?? (($user['role'] ?? '') === 'admin' ? '/admin' : '/dashboard'));
}

/** The "Continue with Google" button (official multicolour G mark). */
function google_button(string $label): string
{
    if (!google_configured()) {
        return '';
    }
    $next = safe_intended($_GET['next'] ?? null);
    $href = '/auth/google' . ($next ? '?next=' . rawurlencode($next) : '');
    return '<a href="' . e($href) . '" class="btn btn-google btn-lg btn-block">'
        . '<svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/></svg>'
        . '<span>' . e($label) . '</span></a>'
        . '<div class="auth-divider"><span>' . e(t('yoki')) . '</span></div>';
}
