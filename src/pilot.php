<?php

declare(strict_types=1);

/**
 * Pilot programme (project document section 9): pilot groups with recorded consent,
 * a one-question lesson feedback, a "Premium" interest button (no payment, counts
 * willingness to pay) and the admin pilot report built from them.
 */

const PILOT_GROUPS = [
    'travel' => 'Turist / xalqaro talaba',
    'ru' => 'Rus tilidagi boshlang‘ichlar',
    'diaspora' => 'Diaspora oilasi farzandlari',
];

const PREMIUM_PLANS = [
    'premium' => ['Premium', '49 000 so‘m / oy', 'To‘liq kurslar, audio, progress va takrorlash'],
    'family' => ['Family', '99 000 so‘m / oy', 'Bir obuna — oiladagi bir nechta o‘quvchi'],
];

// ---------------------------------------------------------------- learner side

function lesson_feedback_for(int $userId, int $lessonId): ?array
{
    $stmt = db()->prepare('SELECT * FROM lesson_feedback WHERE user_id = ? AND lesson_id = ?');
    $stmt->execute([$userId, $lessonId]);
    return $stmt->fetch() ?: null;
}

function action_lesson_feedback(int $lessonId): void
{
    $user = require_login();
    if (!find_lesson($lessonId)) {
        not_found(t('Dars topilmadi'));
        return;
    }
    $rating = (int) ($_POST['rating'] ?? 0);
    if ($rating < 1 || $rating > 5) {
        flash('error', t('Iltimos, 1 dan 5 gacha yulduzcha tanlang.'));
        app_redirect("/lessons/{$lessonId}/result");
    }
    $comment = mb_substr(trim((string) ($_POST['comment'] ?? '')), 0, 500);
    db()->prepare('
        INSERT INTO lesson_feedback (user_id, lesson_id, rating, comment, created_at) VALUES (?, ?, ?, ?, NOW())
        ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment), created_at = NOW()
    ')->execute([$user['id'], $lessonId, $rating, $comment !== '' ? $comment : null]);
    flash('success', t('Rahmat! Fikringiz darslarni yaxshilashga yordam beradi.'));
    app_redirect("/lessons/{$lessonId}/result");
}

function premium_interest_plans(int $userId): array
{
    $stmt = db()->prepare('SELECT DISTINCT plan FROM premium_interest WHERE user_id = ?');
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function action_premium_interest(): void
{
    $user = require_login();
    $plan = (string) ($_POST['plan'] ?? '');
    if (!isset(PREMIUM_PLANS[$plan])) {
        app_redirect('/dashboard');
    }
    if (!in_array($plan, premium_interest_plans((int) $user['id']), true)) {
        db()->prepare('INSERT INTO premium_interest (user_id, plan, source, created_at) VALUES (?, ?, ?, NOW())')
            ->execute([$user['id'], $plan, mb_substr((string) ($_POST['source'] ?? 'dashboard'), 0, 40)]);
    }
    flash('success', t('Rahmat! :plan ishga tushganda sizga birinchi bo‘lib xabar beramiz.', ['plan' => PREMIUM_PLANS[$plan][0]], false));
    app_redirect('/dashboard#premium');
}

// ---------------------------------------------------------------- admin side

function action_admin_student_pilot(int $userId): void
{
    require_admin();
    cache_delete_pattern('admin:*');   // the pilot report and its counts
    $group = (string) ($_POST['pilot_group'] ?? '');
    $group = isset(PILOT_GROUPS[$group]) ? $group : null;
    $consentBy = in_array($_POST['consent_by'] ?? '', ['self', 'parent'], true) ? $_POST['consent_by'] : null;
    $pdo = db();
    $stmt = $pdo->prepare('SELECT consent_at FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $hadConsent = (string) ($stmt->fetchColumn() ?: '');
    $pdo->prepare('UPDATE users SET pilot_group = ?, consent_by = ?, consent_at = ? WHERE id = ?')->execute([
        $group,
        $consentBy,
        $consentBy ? ($hadConsent !== '' ? $hadConsent : date('Y-m-d H:i:s')) : null,
        $userId,
    ]);
    admin_log('student.pilot', 'student', $userId, 'Pilot ma’lumotlari saqlandi: ' . admin_log_name(admin_log_lookup('SELECT display_name FROM users WHERE id = ?', $userId)));
    flash('success', 'Pilot ma’lumotlari saqlandi.');
    app_redirect("/admin/students/{$userId}");
}

/** Metrics for one set of learners. */
function pilot_metrics(array $users, array $agg): array
{
    $now = time();
    $m = [
        'n' => count($users), 'consent' => 0, 'started' => 0, 'finished' => 0, 'reached80' => 0,
        'lessons_started' => 0, 'lessons_completed' => 0, 'wau' => 0,
        'w1_base' => 0, 'w1' => 0, 'w4_base' => 0, 'w4' => 0,
        'pre' => [], 'post' => [], 'delta' => [], 'ratings' => [], 'premium' => 0,
    ];
    foreach ($users as $u) {
        $id = (int) $u['id'];
        $a = $agg[$id] ?? [];
        $m['consent'] += $u['consent_at'] ? 1 : 0;
        $m['started'] += !empty($a['attempted']) ? 1 : 0;
        $m['finished'] += !empty($a['completed']) ? 1 : 0;
        $m['reached80'] += (($a['best'] ?? 0) >= 80) ? 1 : 0;
        $m['lessons_started'] += (int) ($a['attempted'] ?? 0);
        $m['lessons_completed'] += (int) ($a['completed'] ?? 0);
        $days = $a['days'] ?? [];
        $created = strtotime((string) $u['created_at']) ?: $now;
        $m['wau'] += count(array_filter($days, fn ($d) => strtotime($d) >= $now - 7 * 86400)) > 0 ? 1 : 0;
        $since = fn (int $from, int $to) => count(array_filter($days, function ($d) use ($created, $from, $to) {
            $off = (int) floor((strtotime($d) - strtotime(date('Y-m-d', $created))) / 86400);
            return $off >= $from && $off <= $to;
        })) > 0;
        if ($created <= $now - 7 * 86400) {
            $m['w1_base']++;
            $m['w1'] += $since(7, 13) ? 1 : 0;
        }
        if ($created <= $now - 28 * 86400) {
            $m['w4_base']++;
            $m['w4'] += $since(28, 34) ? 1 : 0;
        }
        foreach ($a['tests'] ?? [] as $courseTests) {
            if (isset($courseTests['pre'])) {
                $m['pre'][] = $courseTests['pre'];
            }
            if (isset($courseTests['post'])) {
                $m['post'][] = $courseTests['post'];
            }
            if (isset($courseTests['pre'], $courseTests['post'])) {
                $m['delta'][] = $courseTests['post'] - $courseTests['pre'];
            }
        }
        foreach ($a['ratings'] ?? [] as $r) {
            $m['ratings'][] = $r;
        }
        $m['premium'] += !empty($a['premium']) ? 1 : 0;
    }
    $avg = fn (array $xs) => $xs ? round(array_sum($xs) / count($xs), 1) : null;
    $m['pre_avg'] = $avg($m['pre']);
    $m['post_avg'] = $avg($m['post']);
    $m['delta_avg'] = $avg($m['delta']);
    $m['delta_n'] = count($m['delta']);
    $m['rating_avg'] = $avg($m['ratings']);
    $m['rating_n'] = count($m['ratings']);
    return $m;
}

function page_admin_pilot(): void
{
    require_admin();
    $requested = $_GET['scope'] ?? '';
    $scope = in_array($requested, ['pilot', 'all'], true) ? $requested
        : (cache_remember('admin:pilot:count', 60, fn () => (int) db()->query("SELECT count(*) FROM users WHERE role = 'student' AND pilot_group IS NOT NULL")->fetchColumn()) > 0 ? 'pilot' : 'all');
    // Heavy admin numbers come from Redis for 60 s (owner 11-30: DB + cache); edits that change them clear it.
    render_admin('pilot', 'pilot', cache_remember('admin:pilot:' . $scope, 60, fn () => page_admin_pilot_data($scope)));
}

function page_admin_pilot_data(string $scope): array
{
    $pdo = db();
    $pilotCount = (int) $pdo->query("SELECT count(*) FROM users WHERE role = 'student' AND pilot_group IS NOT NULL")->fetchColumn();
    $key = $scope === 'pilot' ? 'pilot_group' : 'track';
    $users = $pdo->query("SELECT id, display_name, created_at, consent_at, consent_by, pilot_group, track FROM users WHERE role = 'student'" . ($scope === 'pilot' ? ' AND pilot_group IS NOT NULL' : ''))->fetchAll();

    // Per-user aggregates in a handful of queries.
    $agg = [];
    foreach ($pdo->query('SELECT user_id, count(DISTINCT lesson_id) AS n, max(percent) AS best FROM quiz_attempts GROUP BY user_id') as $r) {
        $agg[(int) $r['user_id']]['attempted'] = (int) $r['n'];
        $agg[(int) $r['user_id']]['best'] = (int) $r['best'];
    }
    foreach ($pdo->query("SELECT user_id, count(*) AS n FROM lesson_progress WHERE status = 'completed' GROUP BY user_id") as $r) {
        $agg[(int) $r['user_id']]['completed'] = (int) $r['n'];
    }
    foreach ($pdo->query('SELECT user_id, day FROM activity_days') as $r) {
        $agg[(int) $r['user_id']]['days'][] = (string) $r['day'];
    }
    foreach ($pdo->query('SELECT user_id, course_id, kind, score FROM course_tests ORDER BY id') as $r) {
        $agg[(int) $r['user_id']]['tests'][(int) $r['course_id']][$r['kind']] = (int) $r['score'];
    }
    foreach ($pdo->query('SELECT user_id, rating FROM lesson_feedback') as $r) {
        $agg[(int) $r['user_id']]['ratings'][] = (int) $r['rating'];
    }
    foreach ($pdo->query('SELECT DISTINCT user_id FROM premium_interest WHERE user_id IS NOT NULL') as $r) {
        $agg[(int) $r['user_id']]['premium'] = true;
    }

    $labels = $scope === 'pilot' ? PILOT_GROUPS : array_map(fn ($t) => $t[0], ONB_TRACKS);
    $segments = [];
    foreach ($labels as $k => $label) {
        $segments[$k] = ['label' => $label] + pilot_metrics(array_values(array_filter($users, fn ($u) => ($u[$key] ?? '') === $k)), $agg);
    }
    if ($scope === 'all') {
        $segments[''] = ['label' => 'Yo‘nalish tanlanmagan'] + pilot_metrics(array_values(array_filter($users, fn ($u) => !isset($labels[$u['track'] ?? '']))), $agg);
    }
    $total = ['label' => 'Jami'] + pilot_metrics($users, $agg);

    $comments = $pdo->query("
        SELECT f.rating, f.comment, f.created_at, l.title AS lesson_title, u.display_name
        FROM lesson_feedback f JOIN lessons l ON l.id = f.lesson_id JOIN users u ON u.id = f.user_id
        WHERE f.comment IS NOT NULL ORDER BY f.id DESC LIMIT 12
    ")->fetchAll();
    $premium = $pdo->query('SELECT plan, count(DISTINCT user_id) AS n FROM premium_interest GROUP BY plan')->fetchAll(PDO::FETCH_KEY_PAIR);

        return [
        'title' => 'Admin — Pilot hisoboti',
        'scope' => $scope,
        'pilotCount' => $pilotCount,
        'segments' => $segments,
        'total' => $total,
        'comments' => $comments,
        'premium' => $premium,
    ];
}
