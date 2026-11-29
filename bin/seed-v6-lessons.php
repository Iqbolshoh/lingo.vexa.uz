<?php

declare(strict_types=1);

/**
 * Methodology plan (2026-11-29): the travel and diaspora tracks get 10 topics each.
 * Adds the new lessons from src/content_v6_*.php (idempotent by course + title), puts every
 * lesson of the two courses in the plan's order, and keeps open whatever lesson a learner
 * could already open, so a lesson inserted before it never locks it.
 *
 * Run as the site user: sudo -u students php bin/seed-v6-lessons.php
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/learning.php';
require_once __DIR__ . '/../src/content_v2.php';
require_once __DIR__ . '/../src/content_v6_travel.php';
require_once __DIR__ . '/../src/content_v6_diaspora.php';

$pdo = db();

/** Course id => plan order; ints are existing lesson ids, strings are titles of new lessons. */
$plan = [
    3 => [
        ['new', 'Salomlashish va tanishish'], 12, 17, 13, 14, 15, 16,
        ['new', 'Ko‘chada yo‘l so‘rash'], ['new', 'Samarqand, Buxoro va Xiva'], ['new', 'Yakuniy amaliy vaziyat'],
    ],
    1 => [
        1, 2, ['new', 'Uyimiz va kundalik hayot'], 3, 4, 5,
        ['new', 'Mening kunim'], ['new', 'Dasturxon atrofida'], ['new', 'Milliy bayramlar va an’analar'], ['new', 'Mening oilam va ildizlarim'],
    ],
];
$newLessons = [3 => travel_v6_lessons(), 1 => diaspora_v6_lessons()];

// 1. What each learner can open right now (before the order changes).
$keepOpen = [];
$students = $pdo->query("SELECT id FROM users WHERE role = 'student'")->fetchAll(PDO::FETCH_COLUMN);
foreach ($students as $userId) {
    foreach (array_keys($plan) as $courseId) {
        $lessons = annotate_course_lessons(course_lessons($courseId, false), user_progress_map((int) $userId));
        foreach ($lessons as $l) {
            if ($l['user_status'] === 'available') {
                $keepOpen[] = [(int) $userId, (int) $l['id']];
            }
        }
    }
}

$pdo->beginTransaction();

// 2. Insert the new lessons.
$added = 0;
$idByTitle = [];
foreach ($newLessons as $courseId => $lessons) {
    foreach ($lessons as $l) {
        $find = $pdo->prepare('SELECT id FROM lessons WHERE course_id = ? AND title = ?');
        $find->execute([$courseId, $l['title']]);
        $lessonId = (int) ($find->fetchColumn() ?: 0);
        if ($lessonId === 0) {
            $seq = (int) $pdo->query('SELECT COALESCE(MAX(sequence_number), 0) + 1 FROM lessons')->fetchColumn();
            $pdo->prepare('
                INSERT INTO lessons (sequence_number, course_id, position, title, title_en, objective, duration_min, summary,
                                     passing_score, status, icon, reading_uz, reading_en, culture_title, culture_note)
                VALUES (?, ?, 999, ?, ?, ?, ?, ?, 80, \'published\', ?, ?, ?, ?, ?)
            ')->execute([
                $seq, $courseId, $l['title'], $l['title_en'], $l['objective'], $l['duration'], $l['summary'],
                $l['icon'], $l['reading_uz'], $l['reading_en'], $l['culture_title'], $l['culture_note'],
            ]);
            $lessonId = (int) $pdo->lastInsertId();
            $vocab = $pdo->prepare("INSERT INTO vocabulary (lesson_id, word_uz, word_en, pronunciation, icon, example) VALUES (?, ?, ?, ?, '', ?)");
            foreach ($l['vocab'] as $v) {
                $vocab->execute([$lessonId, $v[0], $v[1], $v[2], $v[3]]);
            }
            $pdo->prepare('INSERT INTO quizzes (lesson_id, title, pass_score) VALUES (?, ?, 80)')
                ->execute([$lessonId, $l['title'] . ' — Yakuniy Test']);
            add_v2_questions($pdo, (int) $pdo->lastInsertId(), $l['quiz']);
            $added++;
        }
        $idByTitle[$courseId][$l['title']] = $lessonId;
    }
}

// 3. Plan order.
$setPos = $pdo->prepare('UPDATE lessons SET position = ? WHERE id = ? AND course_id = ?');
foreach ($plan as $courseId => $order) {
    foreach ($order as $i => $item) {
        $id = is_array($item) ? ($idByTitle[$courseId][$item[1]] ?? 0) : $item;
        if (!$id) {
            throw new RuntimeException("Missing lesson in plan: course {$courseId}, item {$i}");
        }
        $setPos->execute([$i + 1, $id, $courseId]);
    }
}

// 4. Keep previously open lessons open.
$open = $pdo->prepare("
    INSERT INTO lesson_progress (user_id, lesson_id, status, manual_override) VALUES (?, ?, 'available', 1)
    ON DUPLICATE KEY UPDATE manual_override = 1
");
foreach ($keepOpen as [$userId, $lessonId]) {
    $open->execute([$userId, $lessonId]);
}

$pdo->commit();

foreach (['courses:*', 'course:*', 'lesson:*', 'lessons:*', 'home:*', 'flashcards:*'] as $pattern) {
    cache_delete_pattern($pattern);
}

echo "added {$added} lessons, kept " . count($keepOpen) . " open lessons\n";
foreach (array_keys($plan) as $courseId) {
    $rows = $pdo->prepare('SELECT position, id, title FROM lessons WHERE course_id = ? ORDER BY position');
    $rows->execute([$courseId]);
    foreach ($rows->fetchAll() as $r) {
        echo "  course {$courseId} #{$r['position']} [{$r['id']}] {$r['title']}\n";
    }
}
