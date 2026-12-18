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

const LOCALES = ['uz' => 'Özbekça', 'en' => 'English', 'ru' => 'Русский'];

/**
 * New Latin back to the standard alphabet (ö -> o‘, ş -> sh ...): stored text is standard, so
 * dictionary keys, typed answers and bot buttons are matched through it.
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

/**
 * The site's Uzbek is STORED in the standard Latin alphabet (o‘, g‘, sh, ch) and SHOWN in the new
 * Latin alphabet (ö, ğ, ş, ç) on Uzbek and Russian pages and in the bot's Uzbek copy, like algor.uz
 * (owner 2026-11-29). The conversion runs at output time only (render(), the bot, OG cards and
 * window.toNewLatin in app.js), so stored text, form values and data-speak stay standard.
 */

/** Uzbek words that also exist in the English dictionary: Uzbek text still converts them. */
const NEW_LATIN_UZBEK_WORDS = ['mash', 'bosh', 'chap', 'chi', 'chin', 'chang', 'chop', 'och', 'sham', 'shim', 'shod', 'tosh', 'tush'];

/** Whether a word containing "sh"/"ch" is English (src/lang/english_guard.php) and must stay. */
function is_english_word(string $word): bool
{
    static $guard = null;
    $guard ??= require __DIR__ . '/lang/english_guard.php';
    $w = mb_strtolower(str_replace(["\u{2019}", "\u{2018}"], "'", $word), 'UTF-8');
    $w = preg_replace("/'s$/u", '', $w);
    if (in_array($w, NEW_LATIN_UZBEK_WORDS, true)) {
        return false;
    }
    if (isset($guard[$w])) {
        return true;
    }
    // Inflected forms: teachers, watched, shopping.
    foreach (['ing', 'ed', 'es', 'er', 'ers', 'est', 'ly', 's', 'd'] as $suffix) {
        if (strlen($w) > strlen($suffix) + 2 && str_ends_with($w, $suffix)) {
            $base = substr($w, 0, -strlen($suffix));
            if (isset($guard[$base]) || isset($guard[$base . 'e'])
                || (preg_match('/([a-z])\1$/', $base) && isset($guard[substr($base, 0, -1)]))) {
                return true;
            }
        }
    }
    return false;
}

/** One word in the new Latin alphabet; English words and brand names (LingoUz, ChatGPT) stay. */
function to_new_latin_word(string $word): string
{
    $apos = "['\x{2018}\x{2019}\x{02BB}\x{02BC}`\x{201B}]";
    if (!preg_match("/[oOgG]{$apos}|[sScC][hH]/u", $word) || preg_match('/\p{Ll}\p{Lu}/u', $word)) {
        return $word;
    }
    $hasShCh = preg_match('/[sScC][hH]/u', $word) === 1;
    if ($hasShCh && is_english_word($word)) {
        return $word;
    }
    // English contractions with an apostrophe: o'clock, who'll, dog's.
    if (preg_match("/^o['\x{2019}](clock|er)$|^[a-z]+[og]['\x{2019}](s|ll|re|ve|t)$/iu", $word)) {
        return $word;
    }
    $word = preg_replace(["/O{$apos}/u", "/o{$apos}/u", "/G{$apos}/u", "/g{$apos}/u"], ['Ö', 'ö', 'Ğ', 'ğ'], $word);
    if ($hasShCh) {
        // An ALL-CAPS word stays capitals: SHAHAR -> ŞAHAR, Shahar -> Şahar.
        $word = preg_replace(['/CH(?=\p{Lu}|$)/u', '/SH(?=\p{Lu}|$)/u'], ['Ç', 'Ş'], $word);
        $word = str_replace(['Ch', 'ch', 'Sh', 'sh'], ['Ç', 'ç', 'Ş', 'ş'], $word);
    }
    return $word;
}

/**
 * Uzbek text (plain or an HTML fragment) in the new Latin alphabet. Protected, as on algor.uz:
 * HTML tags and entities, inline code, :placeholders, URLs, domains, e-mails and @mentions.
 */
function to_new_latin(string $text): string
{
    if ($text === '' || !preg_match("/[oOgG]['\x{2018}\x{2019}\x{02BB}\x{02BC}`\x{201B}]|[sScC][hH]/u", $text)) {
        return $text;
    }
    $protected = [];
    $keep = function (array $m) use (&$protected): string {
        $key = "\u{E002}" . count($protected) . "\u{E003}";
        $protected[$key] = $m[0];
        return $key;
    };
    foreach ([
        '/`[^`\n]+`/u',
        '/<[^>]+>/u',
        '/&#?[a-zA-Z0-9]+;/u',
        '/(?<![\p{L}\p{N}]):[a-zA-Z_][a-zA-Z0-9_]*/u',
        '~https?://[^\s<"\'\)]+|www\.[^\s<"\'\)]+|[a-zA-Z0-9_.+\-]+@[a-zA-Z0-9_.\-]+\.[a-zA-Z]{2,}|@[a-zA-Z0-9_.\-]+~u',
        '~\b[a-z0-9\-]+(?:\.[a-z0-9\-]+)*\.(?:uz|com|org|net|io|me|ru|dev|app)\b(?:/[^\s<"\'\)]*)?~u',
    ] as $pattern) {
        $text = preg_replace_callback($pattern, $keep, $text);
    }
    $text = preg_replace_callback("/[\p{L}'\x{2018}\x{2019}\x{02BB}\x{02BC}`\x{201B}]+/u", fn (array $m) => to_new_latin_word($m[0]), $text);
    // Twice: a later pattern (a URL) can hold the key of an earlier one.
    return $protected ? strtr(strtr($text, $protected), $protected) : $text;
}

/**
 * A whole page in the new Latin alphabet: text nodes and the user-facing attributes (placeholder,
 * title, aria-label, alt). Scripts, styles, SVG, code, textareas and every other attribute (value,
 * data-*, href) stay as stored, so forms post back the stored spelling and speech reads standard Latin.
 */
function to_new_latin_html(string $html): string
{
    if ($html === '') {
        return '';
    }
    $raw = [];
    $html = preg_replace_callback('/<(script|style|svg|pre|code|textarea)\b[^>]*>.*?<\/\1>/si', function (array $m) use (&$raw): string {
        $key = "\u{E004}" . count($raw) . "\u{E005}";
        $raw[$key] = $m[0];
        return $key;
    }, $html);
    $parts = preg_split('/(<[^>]+>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
    foreach ($parts as $i => $part) {
        $parts[$i] = $i % 2 === 0
            ? to_new_latin($part)
            : preg_replace_callback('/(?<=\s)(placeholder|title|aria-label|alt)=(["\'])(.*?)\2/su',
                fn (array $a) => $a[1] . '=' . $a[2] . to_new_latin($a[3]) . $a[2], $part);
    }
    $html = implode('', $parts);
    return $raw ? strtr($html, $raw) : $html;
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
        $text = $dict[$uz] ?? $uz;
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
    return (string) ($row[$field] ?? '');   // stored in the new alphabet (owner 12-18)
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
    'Parolni körsatiş', 'Parolni yaşiriş', 'Inglizça:', 'Rusça:', 'Rusça ma’nosini tanlang',
    'Tarjimani yaşiriş', 'Tarjimani körsatiş', '+:n tanga hisobingizga qöşildi! Jami: :total.',
    'Zör takrorlaş! Tangalar bu dars uçun avval berilgan.', 'Ba’zi savollarga javob berilmagan. Baribir yakunlaysizmi?',
    'Tekşiriş', 'Tinglang', 'Nima deyildi?', 'Tinglaş', 'Tarjima qiling', '«:word» — bu nima?', 'Inglizça ma’nosini tanlang',
    'Özbekça toping', 'Özbekça qanday böladi?', 'Yozing', 'Özbekça yozing', 'Javob…', 'Barakalla!', 'Yaxşi harakat!',
    ':score / :total töğri', 'Endi yakuniy testga tayyorsiz!', 'Luğatni yana bir körib, qayta urinib köring.', 'Yana maşq qiliş',
    'Barakalla! Töğri.', 'Töğri javob:', 'Davom etiş', 'Maşq uçun kamida 2 ta söz kerak.',
    'Mikrofon',
    'Mikrofonni bosing va gapiring',
    'Brauzeringiz ovoz tanişni qöllab-quvvatlamaydi. Yozib topşirişingiz mumkin:',
    'Sözni yozing…',
    'Tinglanmoqda... Marhamat, gapiring!',
    'Eşitildi:',
    'moslik',
    'Ajoyib!',
    'Qayta urinib köring',
    'Javobingiz qabul qilindi!',
    'Qayta aytiş uçun mikrofonni yana bosing',
    'Ovoz eşitilmadi. Mikrofonni bosib qayta gapiring.',
    'Xatolik yuz berdi. Qayta urinib köring.',
    'Tinglaş',
    'Talaffuz qiling',
    '«:word» — baland ovozda ayting',
    'Töğri talaffuzni eşitiş',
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
