<?php

declare(strict_types=1);

// LingoUz - Application Bootstrap
require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/mascot.php';
require_once __DIR__ . '/i18n.php';

class LingoPDO extends PDO
{
    private bool $isMysql;

    public function __construct(string $dsn, ?string $username = null, ?string $password = null, ?array $options = null)
    {
        parent::__construct($dsn, $username, $password, $options);
        $this->isMysql = str_starts_with($dsn, 'mysql:');
    }

    public function isMysql(): bool
    {
        return $this->isMysql;
    }

    public function rewriteSql(string $sql): string
    {
        if (!$this->isMysql) {
            return $sql;
        }

        if (preg_match('/^\s*PRAGMA\b/i', $sql)) {
            return 'SELECT 1';
        }

        // 1. INSERT OR IGNORE INTO -> INSERT IGNORE INTO
        $sql = preg_replace('/INSERT\s+OR\s+IGNORE\s+INTO/i', 'INSERT IGNORE INTO', $sql);

        // 2. INSERT OR REPLACE INTO -> REPLACE INTO
        $sql = preg_replace('/INSERT\s+OR\s+REPLACE\s+INTO/i', 'REPLACE INTO', $sql);

        // 3. datetime('now', '-X days/hours') -> DATE_SUB(NOW(), INTERVAL X DAY/HOUR)
        $sql = preg_replace_callback("/datetime\s*\(\s*['\"]now['\"]\s*,\s*['\"]([+-])(\d+)\s*(days?|hours?)['\"]\s*\)/i", function($m) {
            $op = ($m[1] === '-') ? 'DATE_SUB' : 'DATE_ADD';
            $unit = strtoupper(rtrim($m[3], 's'));
            return "{$op}(NOW(), INTERVAL {$m[2]} {$unit})";
        }, $sql);

        // 4. date('now', '-X days/hours') -> DATE_SUB(CURDATE(), INTERVAL X DAY/HOUR)
        $sql = preg_replace_callback("/date\s*\(\s*['\"]now['\"]\s*,\s*['\"]([+-])(\d+)\s*(days?|hours?)['\"]\s*\)/i", function($m) {
            $op = ($m[1] === '-') ? 'DATE_SUB' : 'DATE_ADD';
            $unit = strtoupper(rtrim($m[3], 's'));
            return "{$op}(CURDATE(), INTERVAL {$m[2]} {$unit})";
        }, $sql);

        // 5. datetime('now') -> NOW()
        $sql = preg_replace("/datetime\s*\(\s*['\"]now['\"]\s*\)/i", 'NOW()', $sql);

        // 6. date('now') -> CURDATE()
        $sql = preg_replace("/date\s*\(\s*['\"]now['\"]\s*\)/i", 'CURDATE()', $sql);

        // 7. strftime('%H', created_at, '+5 hours') -> DATE_FORMAT(DATE_ADD(created_at, INTERVAL 5 HOUR), '%H')
        $sql = preg_replace("/strftime\s*\(\s*['\"]%H['\"]\s*,\s*created_at\s*,\s*['\"]\+5\s*hours?['\"]\s*\)/i", "DATE_FORMAT(DATE_ADD(created_at, INTERVAL 5 HOUR), '%H')", $sql);

        // 8. strftime('%S', ...) -> DATE_FORMAT(..., '%S')
        $sql = preg_replace_callback("/strftime\s*\(\s*['\"]%S['\"]\s*,\s*([^)]+)\s*\)/i", function($m) {
            return "DATE_FORMAT(" . trim($m[1]) . ", '%S')";
        }, $sql);

        // 9. FROM (SELECT ... HAVING count(*) >= 2) -> FROM (SELECT ... HAVING count(*) >= 2) sub
        if (preg_match('/(\bFROM\s*\([^()]+\))(\s*(?:WHERE|ORDER|LIMIT|;|\$))/is', $sql)) {
            $sql = preg_replace('/(\bFROM\s*\([^()]+\))(\s*(?:WHERE|ORDER|LIMIT|;|\$))/is', '$1 sub $2', $sql);
        }

        // 10. startup_meta WHERE key =
        $sql = preg_replace('/(\bWHERE\s+)key(\s*=)/i', '$1`key`$2', $sql);

        // 11. RANDOM() -> RAND()
        $sql = preg_replace('/\bRANDOM\(\)/i', 'RAND()', $sql);

        // 12. ON CONFLICT(...) DO UPDATE SET -> ON DUPLICATE KEY UPDATE
        if (preg_match('/ON\s+CONFLICT\s*\([^)]*\)\s*DO\s*UPDATE\s*SET\s*(.+)$/is', $sql, $matches)) {
            $clause = $matches[1];
            $clause = preg_replace('/excluded\.(\w+)/i', 'VALUES($1)', $clause);
            $clause = preg_replace('/MAX\s*\(\s*best_score\s*,\s*VALUES\(best_score\)\s*\)/i', 'GREATEST(COALESCE(best_score, 0), VALUES(best_score))', $clause);
            $sql = preg_replace('/ON\s+CONFLICT\s*\([^)]*\)\s*DO\s*UPDATE\s*SET\s*(.+)$/is', 'ON DUPLICATE KEY UPDATE ' . $clause, $sql);
        }

        return $sql;
    }

    public function query(string $query, ?int $fetchMode = null, mixed ...$fetchModeArgs): PDOStatement|false
    {
        $sql = $this->rewriteSql($query);
        return parent::query($sql, ...($fetchMode !== null ? [$fetchMode, ...$fetchModeArgs] : []));
    }

    public function prepare(string $query, array $options = []): PDOStatement|false
    {
        $sql = $this->rewriteSql($query);
        return parent::prepare($sql, $options);
    }

    public function exec(string $statement): int|false
    {
        $sql = $this->rewriteSql($statement);
        return parent::exec($sql);
    }
}

const LINGO_ASSET_VERSION = 1795961526;

/** Reads a .env value (Laravel env() when booted, otherwise the raw .env file). */
function app_env(string $key, mixed $default = null): mixed
{
    if (function_exists('env') && env($key) !== null) {
        return env($key);
    }
    static $file = null;
    if ($file === null) {
        $file = [];
        $path = __DIR__ . '/../.env';
        foreach (is_readable($path) ? (file($path, FILE_IGNORE_NEW_LINES) ?: []) : [] as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
            [$k, $v] = explode('=', $line, 2);
            $file[trim($k)] = trim($v, " \t\n\r\0\x0B\"'");
        }
    }
    return $file[$key] ?? $default;
}

function redis_client(): ?Redis
{
    static $redis = null;
    static $failed = false;
    if ($failed) {
        return null;
    }
    if ($redis !== null) {
        return $redis;
    }
    if (!class_exists('Redis')) {
        $failed = true;
        return null;
    }
    try {
        $r = new Redis();
        $ok = $r->pconnect('127.0.0.1', 6379, 1.0);
        if (!$ok) {
            $failed = true;
            return null;
        }
        $user = (string) app_env('REDIS_USERNAME', '');
        $pass = (string) app_env('REDIS_PASSWORD', '');
        if ($pass !== '') {
            $r->auth($user !== '' ? [$user, $pass] : $pass);
        }
        $r->setOption(Redis::OPT_PREFIX, 'lingo:app:');
        $r->setOption(Redis::OPT_SERIALIZER, Redis::SERIALIZER_PHP);
        $redis = $r;
        return $redis;
    } catch (\Throwable $e) {
        $failed = true;
        return null;
    }
}

function cache_get(string $key, mixed $default = null): mixed
{
    $r = redis_client();
    if (!$r) {
        return $default;
    }
    try {
        $val = $r->get($key);
        return ($val !== false) ? $val : $default;
    } catch (\Throwable $e) {
        return $default;
    }
}

function cache_set(string $key, mixed $value, int $ttl = 300): bool
{
    $r = redis_client();
    if (!$r) {
        return false;
    }
    try {
        return (bool) $r->setex($key, $ttl, $value);
    } catch (\Throwable $e) {
        return false;
    }
}

function cache_remember(string $key, int $ttl, callable $callback): mixed
{
    $cached = cache_get($key);
    if ($cached !== null) {
        return $cached;
    }
    $value = $callback();
    cache_set($key, $value, $ttl);
    return $value;
}

function cache_forget(string $key): bool
{
    $r = redis_client();
    if (!$r) {
        return false;
    }
    try {
        return (bool) $r->del($key);
    } catch (\Throwable $e) {
        return false;
    }
}

function cache_delete_pattern(string $pattern): void
{
    $r = redis_client();
    if (!$r) {
        return;
    }
    try {
        $prefix = 'lingo:app:';
        $fullPattern = str_starts_with($pattern, $prefix) ? $pattern : $prefix . $pattern;
        $iterator = NULL;
        while ($keys = $r->scan($iterator, $fullPattern, 50)) {
            foreach ($keys as $k) {
                $rawKey = str_starts_with($k, $prefix) ? substr($k, strlen($prefix)) : $k;
                $r->del($rawKey);
            }
        }
    } catch (\Throwable $e) {}
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $envFile = __DIR__ . '/../.env';
        $env = [];
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#')) continue;
                if (str_contains($line, '=')) {
                    [$k, $v] = explode('=', $line, 2);
                    $k = trim($k);
                    $v = trim($v, " \t\n\r\0\x0B\"'");
                    $env[$k] = $v;
                }
            }
        }

        $connection = function_exists('env') && env('DB_CONNECTION') ? env('DB_CONNECTION') : ($env['DB_CONNECTION'] ?? 'mysql');

        if ($connection === 'mysql') {
            $host = function_exists('env') && env('DB_HOST') ? env('DB_HOST') : ($env['DB_HOST'] ?? '127.0.0.1');
            $port = function_exists('env') && env('DB_PORT') ? env('DB_PORT') : ($env['DB_PORT'] ?? '3306');
            $database = function_exists('env') && env('DB_DATABASE') ? env('DB_DATABASE') : ($env['DB_DATABASE'] ?? 'lingo_vexa_db');
            $username = function_exists('env') && env('DB_USERNAME') ? env('DB_USERNAME') : ($env['DB_USERNAME'] ?? 'lingo_vexa_user');
            $password = function_exists('env') && env('DB_PASSWORD') !== null ? (string) env('DB_PASSWORD') : ($env['DB_PASSWORD'] ?? '');

            $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
            $pdo = new LingoPDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 5,
            ]);
        } else {
            $dbPath = function_exists('env') && env('DB_DATABASE') ? env('DB_DATABASE') : ($env['DB_DATABASE'] ?? __DIR__ . '/../database/database.sqlite');
            $dbDir = dirname($dbPath);
            if (!is_dir($dbDir)) {
                mkdir($dbDir, 0775, true);
            }
            $pdo = new LingoPDO('sqlite:' . $dbPath, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 5,
            ]);
            $pdo->exec('PRAGMA foreign_keys = ON');
            $pdo->exec('PRAGMA journal_mode = WAL');
            $pdo->exec('PRAGMA synchronous = NORMAL');
        }

        // Only run migrate() if not previously migrated (checked via lockfile)
        $lockFile = __DIR__ . '/../storage/framework/schema_v5.ok';
        if (!file_exists($lockFile)) {
            require_once __DIR__ . '/schema.php';
            migrate($pdo);
            @file_put_contents($lockFile, date('c'));
        }
    }
    return $pdo;
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        // Own directory: Laravel's file-session GC sweeps storage/framework/sessions and deleted
        // these files after SESSION_LIFETIME (120 min), signing everyone out.
        $sessionDir = __DIR__ . '/../storage/framework/lingo-sessions';
        if (!is_dir($sessionDir)) {
            @mkdir($sessionDir, 0775, true);
        }
        session_save_path($sessionDir);
        // Keep session files as long as the 30-day cookie; the PHP default (1440 s)
        // garbage-collects them after 24 idle minutes and logs everyone out.
        ini_set('session.gc_maxlifetime', (string) (86400 * 30));
        session_set_cookie_params([
            'lifetime' => 86400 * 30,
            'path' => '/',
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_name('lingouz_session');
        session_start();
        require_once __DIR__ . '/auth.php';
        remember_restore();
    }
}

/**
 * CSRF token kept in Lingo's own PHP session. Laravel's csrf_token()/csrf_field() cannot be used:
 * handlers exit before Laravel's StartSession saves its session, so its token changes every request.
 */
function lingo_csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function lingo_csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(lingo_csrf_token()) . '">';
}

/** Forms send "_csrf", fetch() sends X-CSRF-Token from the csrf-token meta tag. */
function csrf_valid(): bool
{
    $token = (string) ($_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    $expected = (string) ($_SESSION['_csrf_token'] ?? '');
    return $token !== '' && $expected !== '' && hash_equals($expected, $token);
}

/** Central CSRF check for POST routes: JSON callers get 419, a stale form goes back with a message. */
function require_csrf_or_bounce(): void
{
    if (csrf_valid()) {
        return;
    }
    $wantsJson = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'json')
        || !empty($_SERVER['HTTP_X_CSRF_TOKEN'])
        || str_contains((string) ($_SERVER['CONTENT_TYPE'] ?? ''), 'json');
    if ($wantsJson) {
        json_response(['ok' => false, 'error' => 'csrf'], 419);
    }
    flash('error', t('Sahifa eskirib qolgan edi. Iltimos, qaytadan urinib ko‘ring.'));
    $back = (string) parse_url((string) ($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_PATH);
    app_redirect($back !== '' && str_starts_with($back, '/') && !str_starts_with($back, '//') ? $back : '/');
}

function verify_csrf(): void
{
    require_csrf_or_bounce();
}

function flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function get_flash(string $key): ?string
{
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function has_flash(string $key): bool
{
    return isset($_SESSION['flash'][$key]);
}

function auth_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $cachedUser = null;
    if ($cachedUser === null) {
        $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $cachedUser = $stmt->fetch() ?: null;
    }
    return $cachedUser;
}

function auth_check(): bool
{
    return auth_user() !== null;
}

function is_admin(): bool
{
    $u = auth_user();
    return $u && ($u['role'] === 'admin');
}

/** Read-only demo admin (shown to the jury): sees the admin panel, changes nothing, gets no personal data. */
function is_viewer(): bool
{
    $u = auth_user();
    return $u && ($u['role'] === 'viewer');
}

function is_staff(): bool
{
    return is_admin() || is_viewer();
}

/** E-mail as shown in the admin panel: masked for the demo viewer. */
function admin_email(?string $email): string
{
    $email = (string) $email;
    if (!is_viewer() || !str_contains($email, '@')) {
        return $email;
    }
    [$local, $domain] = explode('@', $email, 2);
    return mb_substr($local, 0, 2) . '***@' . $domain;
}

/** Signs in and remembers this device for a year, so the user is not asked to sign in again. */
function login_user(array $user): void
{
    $_SESSION['user_id'] = $user['id'];
    session_regenerate_id(true);
    require_once __DIR__ . '/auth.php';
    remember_issue((int) $user['id']);
}

function logout_user(): void
{
    require_once __DIR__ . '/auth.php';
    remember_forget_current();
    unset($_SESSION['user_id']);
    session_regenerate_id(true);
}

function app_redirect(string $url): never
{
    while (ob_get_level() > 0) {
        @ob_end_clean();
    }
    if (!headers_sent()) {
        header('Location: ' . $url, true, 302);
    } else {
        echo '<script>window.location.replace(' . json_encode($url) . ');</script>';
    }
    exit;
}

if (!function_exists('redirect')) {
    function redirect(string $url): void
    {
        app_redirect($url);
    }
}

if (!function_exists('e')) {
    function e(?string $str): string
    {
        return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
    }
}

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function current_path(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($uri, PHP_URL_PATH) ?: '/';
    return rtrim($path, '/') ?: '/';
}

function is_nav_active(string|array $routes): bool
{
    $current = current_path();
    foreach ((array) $routes as $r) {
        $clean = rtrim($r, '/') ?: '/';
        if ($clean === '/') {
            if ($current === '/') {
                return true;
            }
        } else {
            if ($current === $clean || str_starts_with($current, $clean . '/')) {
                return true;
            }
        }
    }
    return false;
}

function render(string $view, array $data = []): void
{
    extract($data);
    $viewPath = __DIR__ . '/views/' . $view . '.php';
    if (!file_exists($viewPath)) {
        throw new RuntimeException("View [$view] not found at: $viewPath");
    }

    ob_start();
    require $viewPath;
    $content = ob_get_clean();

    $layoutPath = __DIR__ . '/views/layout.php';
    if (file_exists($layoutPath)) {
        ob_start();
        require $layoutPath;
        $html = ob_get_clean();
        if (locale() === 'uz') {
            $html = to_std_latin_html($html);
        }
        echo $html;
    } else {
        if (locale() === 'uz') {
            $content = to_std_latin_html($content);
        }
        echo $content;
    }
    exit;
}

require_once __DIR__ . '/learning.php';
require_once __DIR__ . '/onboarding.php';
require_once __DIR__ . '/telegram.php';
require_once __DIR__ . '/stories.php';
require_once __DIR__ . '/og.php';
