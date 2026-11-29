<?php

declare(strict_types=1);

// Admin action journal: who changed what in the admin panel, and when.
// Rows are written by admin_log() from every admin write action; times are stored in UTC.

const ADMIN_JOURNAL_PER_PAGE = 50;
const ADMIN_JOURNAL_TZ = 'Asia/Tashkent';

/** Action groups (the part before the dot in admin_actions.action): filter label and icon. */
const ADMIN_ACTION_GROUPS = [
    'course' => ['Kurslar', 'book-open'],
    'lesson' => ['Darslar', 'layers'],
    'vocab' => ['Lug‘at', 'hash'],
    'question' => ['Test savollari', 'help-circle'],
    'student' => ['O‘quvchilar', 'user'],
    'enrollment' => ['Arizalar', 'message-square'],
    'live' => ['Jonli darslar', 'video'],
    'settings' => ['Sozlamalar', 'settings'],
    'export' => ['Eksport', 'download'],
];

/**
 * Records one admin write action. Never pass passwords, tokens or other secrets in $summary.
 * A failure here must not break the admin action itself, so it is only logged.
 */
function admin_log(string $action, string $targetType, ?int $targetId, string $summary): void
{
    try {
        $user = auth_user();
        $ip = mb_substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
        db()->prepare('INSERT INTO admin_actions (user_id, action, target_type, target_id, summary, ip, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)')
            ->execute([
                $user ? (int) $user['id'] : null,
                mb_substr($action, 0, 40),
                mb_substr($targetType, 0, 20),
                $targetId ?: null,
                mb_substr(trim($summary), 0, 255),
                $ip !== '' ? $ip : null,
                gmdate('Y-m-d H:i:s'),
            ]);
    } catch (Throwable $e) {
        error_log('admin_log failed for ' . $action . ': ' . $e->getMessage());
    }
}

/** A title quoted for a journal summary, shortened so the summary fits in 255 characters. */
function admin_log_name(?string $text): string
{
    $text = trim(preg_replace('/\s+/u', ' ', (string) $text));
    return '«' . mb_strimwidth($text, 0, 70, '…') . '»';
}

/** Value of one column by id, for summaries of rows that are about to change or disappear. */
function admin_log_lookup(string $sql, int $id): string
{
    $stmt = db()->prepare($sql);
    $stmt->execute([$id]);
    return (string) ($stmt->fetchColumn() ?: '');
}

/** "YYYY-MM-DD" from a query parameter, or '' when it is not a valid date. */
function admin_journal_date(mixed $value): string
{
    $value = is_string($value) ? trim($value) : '';
    $d = DateTimeImmutable::createFromFormat('!Y-m-d', $value, new DateTimeZone(ADMIN_JOURNAL_TZ));
    return $d && $d->format('Y-m-d') === $value ? $value : '';
}

/** Start of a Tashkent calendar day (plus $days) as a UTC timestamp string. */
function admin_journal_day_start_utc(string $day, int $days = 0): string
{
    return (new DateTimeImmutable($day . ' 00:00:00', new DateTimeZone(ADMIN_JOURNAL_TZ)))
        ->modify(($days >= 0 ? '+' : '') . $days . ' days')
        ->setTimezone(new DateTimeZone('UTC'))
        ->format('Y-m-d H:i:s');
}

/** A stored UTC time shown in Tashkent time. */
function admin_journal_time(string $utc): string
{
    try {
        return (new DateTimeImmutable($utc, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone(ADMIN_JOURNAL_TZ))->format('d.m.Y H:i');
    } catch (Throwable) {
        return $utc;
    }
}

/** Links to the targets of the given journal rows that still exist, keyed by row id (one query per target type). */
function admin_journal_links(array $rows): array
{
    $tables = [
        'course' => ['SELECT id FROM courses WHERE id IN (%s)', '/admin/courses/%d'],
        'lesson' => ['SELECT id FROM lessons WHERE id IN (%s)', '/admin/lessons/%d'],
        'student' => ["SELECT id FROM users WHERE role = 'student' AND id IN (%s)", '/admin/students/%d'],
        'enrollment' => ['SELECT id FROM enrollments WHERE id IN (%s)', '/admin/enrollments'],
        'live' => ['SELECT id FROM live_sessions WHERE id IN (%s)', '/admin/live?edit=%d'],
        'admin' => ["SELECT id FROM users WHERE role = 'admin' AND id IN (%s)", '/admin/settings'],
    ];
    $ids = [];
    foreach ($rows as $r) {
        if (isset($tables[$r['target_type']]) && (int) $r['target_id'] > 0) {
            $ids[$r['target_type']][(int) $r['target_id']] = true;
        }
    }
    $alive = [];
    foreach ($ids as $type => $set) {
        $list = implode(',', array_map('intval', array_keys($set)));
        $alive[$type] = array_flip(array_map('intval', db()->query(sprintf($tables[$type][0], $list))->fetchAll(PDO::FETCH_COLUMN)));
    }
    $links = [];
    foreach ($rows as $r) {
        $type = (string) $r['target_type'];
        $id = (int) $r['target_id'];
        if ($type === 'settings') {
            $links[(int) $r['id']] = '/admin/settings';
        } elseif ($id > 0 && isset($alive[$type][$id])) {
            $links[(int) $r['id']] = sprintf($tables[$type][1], $id);
        }
    }
    return $links;
}

function page_admin_journal(): void
{
    require_admin();
    $pdo = db();

    $userId = max(0, (int) ($_GET['user'] ?? 0));
    $group = (string) ($_GET['type'] ?? '');
    $group = isset(ADMIN_ACTION_GROUPS[$group]) ? $group : '';
    $from = admin_journal_date($_GET['from'] ?? '');
    $to = admin_journal_date($_GET['to'] ?? '');
    if ($from !== '' && $to !== '' && $from > $to) {
        [$from, $to] = [$to, $from];
    }

    $where = [];
    $params = [];
    if ($userId > 0) {
        $where[] = 'a.user_id = ?';
        $params[] = $userId;
    }
    if ($group !== '') {
        $where[] = 'a.action LIKE ?';
        $params[] = $group . '.%';
    }
    if ($from !== '') {
        $where[] = 'a.created_at >= ?';
        $params[] = admin_journal_day_start_utc($from);
    }
    if ($to !== '') {
        $where[] = 'a.created_at < ?';
        $params[] = admin_journal_day_start_utc($to, 1);
    }
    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $count = $pdo->prepare("SELECT count(*) FROM admin_actions a {$whereSql}");
    $count->execute($params);
    $total = (int) $count->fetchColumn();
    $pages = max(1, (int) ceil($total / ADMIN_JOURNAL_PER_PAGE));
    $page = min($pages, max(1, (int) ($_GET['page'] ?? 1)));
    $offset = ($page - 1) * ADMIN_JOURNAL_PER_PAGE;

    $stmt = $pdo->prepare("
        SELECT a.*, u.display_name AS admin_name
        FROM admin_actions a LEFT JOIN users u ON u.id = a.user_id
        {$whereSql}
        ORDER BY a.created_at DESC, a.id DESC
        LIMIT " . ADMIN_JOURNAL_PER_PAGE . " OFFSET {$offset}
    ");
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $admins = $pdo->query("
        SELECT id, display_name FROM users
        WHERE role = 'admin' OR id IN (SELECT DISTINCT user_id FROM admin_actions WHERE user_id IS NOT NULL)
        ORDER BY display_name, id
    ")->fetchAll();

    $query = array_filter(['user' => $userId ?: '', 'type' => $group, 'from' => $from, 'to' => $to], fn ($v) => $v !== '');

    render_admin('journal', 'journal', [
        'title' => 'Admin — Harakatlar jurnali',
        'rows' => $rows,
        'links' => admin_journal_links($rows),
        'admins' => $admins,
        'filter' => ['user' => $userId, 'type' => $group, 'from' => $from, 'to' => $to],
        'query' => $query,
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'offset' => $offset,
    ]);
}
