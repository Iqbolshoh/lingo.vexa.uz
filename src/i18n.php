<?php

declare(strict_types=1);

/**
 * UI translation: Uzbek is the source language, English strings live in
 * src/lang/en.php keyed by the exact Uzbek text. Missing keys fall back to
 * Uzbek, so a forgotten string never breaks a page.
 *
 * Locale: ?lang=uz|en|ru (remembered in a cookie) → cookie → Accept-Language.
 * Russian (src/lang/ru.php) translates the interface only: lesson content keeps the Uzbek
 * view with its translation line, which holds Russian in the Russian-speakers course.
 */

const LOCALES = ['uz' => 'O‘zbekcha', 'en' => 'English', 'ru' => 'Русский'];

/**
 * Normalizes Uzbek text to the standard Latin alphabet (o‘, g‘, sh, ch).
 * Safety net for text that was stored or written in the abandoned "new"
 * alphabet (o‘, g‘, sh, ch): every rendered page and bot message passes through it.
 */
function to_std_latin(string $text): string
{
    if ($text === '' || !preg_match('/[\x{00D6}\x{00F6}\x{011E}\x{011F}\x{015E}\x{015F}\x{00C7}\x{00E7}]/u', $text)) {
        return $text;
    }
    $text = str_replace(["\u{00D6}", "\u{00F6}", "\u{011E}", "\u{011F}"], ["O\u{2018}", "o\u{2018}", "G\u{2018}", "g\u{2018}"], $text);
    // Sh/Ch before another capital letter belong to an ALL-CAPS word.
    $text = preg_replace('/[\x{015E}](?=\p{Lu})/u', 'SH', $text);
    $text = preg_replace('/[\x{00C7}](?=\p{Lu})/u', 'CH', $text);
    return str_replace(["\u{015E}", "\u{015F}", "\u{00C7}", "\u{00E7}"], ['Sh', 'sh', 'Ch', 'ch'], $text);
}

function to_std_latin_html(string $html): string
{
    if ($html === '') {
        return '';
    }
    // Protect raw blocks like <script> and <style>
    $rawBlocks = [];
    $html = preg_replace_callback('/<(script|style)[^>]*>.*?<\/\\1>/si', function ($m) use (&$rawBlocks) {
        $idx = count($rawBlocks);
        $rawBlocks[$idx] = $m[0];
        return "___RAW_BLOCK_{$idx}___";
    }, $html);

    $parts = preg_split('/(<[^>]+>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
    for ($i = 0; $i < count($parts); $i++) {
        if ($i % 2 === 0) {
            $parts[$i] = to_std_latin($parts[$i]);
        } else {
            $parts[$i] = preg_replace_callback('/(placeholder|title|aria-label|alt)=(["\x27])(.*?)\2/su', function ($attr) {
                return $attr[1] . '=' . $attr[2] . to_std_latin($attr[3]) . $attr[2];
            }, $parts[$i]);
        }
    }
    $html = implode('', $parts);

    if (!empty($rawBlocks)) {
        $html = preg_replace_callback('/___RAW_BLOCK_(\d+)___/', function ($m) use ($rawBlocks) {
            return $rawBlocks[(int) $m[1]] ?? '';
        }, $html);
    }
    return $html;
}

function locale(?string $set = null): string
{
    static $locale = null;
    if ($set !== null) {
        $locale = $set;
    }
    return $locale ?? 'uz';
}

function resolve_locale(): void
{
    $requested = $_GET['lang'] ?? null;
    if (is_string($requested) && isset(LOCALES[$requested])) {
        setcookie('lang', $requested, [
            'expires' => time() + 86400 * 365,
            'path' => '/',
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        // Drop ?lang from the URL so links and reloads stay clean.
        $params = $_GET;
        unset($params['lang']);
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        header('Location: ' . $path . ($params ? '?' . http_build_query($params) : ''));
        exit;
    }
    $cookie = $_COOKIE['lang'] ?? null;
    if (is_string($cookie) && isset(LOCALES[$cookie])) {
        locale($cookie);
        return;
    }
    $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''));
    $first = substr($accept, 0, 2);
    locale($accept !== '' && !in_array($first, ['uz', 'ru', 'tg', 'kk', 'ky'], true) && str_contains($accept, 'en') ? 'en' : 'uz');
}

function is_en(): bool
{
    return locale() === 'en';
}

function is_ru(): bool
{
    return locale() === 'ru';
}

/** Translate a UI string; :name placeholders are filled with escaped values. */
function t(string $uz, array $params = [], bool $escape = true): string
{
    static $dicts = [];
    $text = $uz;
    $lang = locale();
    if ($lang === 'en' || $lang === 'ru') {
        $dicts[$lang] ??= $lang === 'en'
            ? (require __DIR__ . '/lang/en.php') + (require __DIR__ . '/lang/en_extra.php')
            : (is_file(__DIR__ . '/lang/ru.php') ? require __DIR__ . '/lang/ru.php' : []);
        $dict = $dicts[$lang];
        $text = $dict[$uz] ?? $dict[to_std_latin($uz)] ?? to_std_latin($uz);
    } else {
        $text = to_std_latin($text);
    }
    foreach ($params as $k => $v) {
        $text = str_replace(':' . $k, $escape ? e((string) $v) : (string) $v, $text);
    }
    return $text;
}

/** Localized DB field: in English use "{field}_en" when it is filled. */
function loc(array $row, string $field): string
{
    if (is_en() && !empty($row[$field . '_en'])) {
        return (string) $row[$field . '_en'];
    }
    return to_std_latin((string) ($row[$field] ?? ''));
}

/** The same URL with ?lang= switched, for the language toggle. */
function lang_url(string $lang): string
{
    $params = $_GET;
    $params['lang'] = $lang;
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    return $path . '?' . http_build_query($params);
}

/** Strings used by public/assets/*.js; sent as window.I18N in English and Russian mode. */
const JS_STRINGS = [
    'Parolni ko‘rsatish', 'Parolni yashirish', 'Inglizcha:', 'Ruscha:', 'Ruscha ma’nosini tanlang',
    'Tarjimani yashirish', 'Tarjimani ko‘rsatish', '+:n tanga hisobingizga qo‘shildi! Jami: :total.',
    'Zo‘r takrorlash! Tangalar bu dars uchun avval berilgan.', 'Ba’zi savollarga javob berilmagan. Baribir yakunlaysizmi?',
    'Tekshirish', 'Tinglang', 'Nima deyildi?', 'Tinglash', 'Tarjima qiling', '«:word» — bu nima?', 'Inglizcha ma’nosini tanlang',
    'O‘zbekcha toping', 'O‘zbekcha qanday bo‘ladi?', 'Yozing', 'O‘zbekcha yozing', 'Javob…', 'Barakalla!', 'Yaxshi harakat!',
    ':score / :total to‘g‘ri', 'Endi yakuniy testga tayyorsiz!', 'Lug‘atni yana bir ko‘rib, qayta urinib ko‘ring.', 'Yana mashq qilish',
    'Barakalla! To‘g‘ri.', 'To‘g‘ri javob:', 'Davom etish', 'Mashq uchun kamida 2 ta so‘z kerak.',
];

function js_translations(): array
{
    if (locale() === 'uz') {
        return [];
    }
    $out = [];
    foreach (JS_STRINGS as $s) {
        $out[$s] = t($s, [], false);
    }
    return $out;
}
