<?php

declare(strict_types=1);

/**
 * Methodology plan track 3: "O‘zbek tili: rus tilida so‘zlashuvchilar uchun" (10 lessons).
 * In this course the "_en" fields (title_en, reading_en, word_en, prompt_en, …) hold RUSSIAN:
 * the course is for Russian speakers, so its translation line is Russian in every locale.
 * Idempotent: the course is found by title, lessons by course + title.
 *
 * Run as the site user: sudo -u students php bin/seed-v7-russian-course.php
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/content_v2.php';
require_once __DIR__ . '/../src/content_v7_russian.php';

$pdo = db();
$c = russian_course();
$pdo->beginTransaction();

$find = $pdo->prepare('SELECT id FROM courses WHERE title = ?');
$find->execute([$c['title']]);
$courseId = (int) ($find->fetchColumn() ?: 0);
if ($courseId === 0) {
    $sort = (int) $pdo->query('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM courses')->fetchColumn();
    $pdo->prepare("
        INSERT INTO courses (title, subtitle, level, age_range, description, status, category, track, icon, theme, sort_order, created_at, title_en, subtitle_en, description_en)
        VALUES (?, ?, 'A0', 'Rus tilida so‘zlashuvchilar', ?, 'published', 'language', 'ru', 'book-open', 'lapis', ?, NOW(), ?, ?, ?)
    ")->execute([$c['title'], $c['subtitle'], $c['description'], $sort, $c['title_en'], $c['subtitle_en'], $c['description_en']]);
    $courseId = (int) $pdo->lastInsertId();
}

$added = 0;
foreach (russian_course_lessons() as $position => $l) {
    $exists = $pdo->prepare('SELECT id FROM lessons WHERE course_id = ? AND title = ?');
    $exists->execute([$courseId, $l['title']]);
    $lessonId = (int) ($exists->fetchColumn() ?: 0);
    if ($lessonId > 0) {
        $pdo->prepare('UPDATE lessons SET position = ? WHERE id = ?')->execute([$position + 1, $lessonId]);
        continue;
    }
    $seq = (int) $pdo->query('SELECT COALESCE(MAX(sequence_number), 0) + 1 FROM lessons')->fetchColumn();
    $pdo->prepare('
        INSERT INTO lessons (sequence_number, course_id, position, title, title_en, objective, objective_en, duration_min, summary, summary_en,
                             passing_score, status, icon, reading_uz, reading_en, culture_title, culture_title_en, culture_note, culture_note_en)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 80, \'published\', ?, ?, ?, ?, ?, ?, ?)
    ')->execute([
        $seq, $courseId, $position + 1, $l['title'], $l['title_en'], $l['objective'], $l['objective'], $l['duration'], $l['summary'], $l['summary'],
        $l['icon'], $l['reading_uz'], $l['reading_en'], $l['culture_title'], $l['culture_title'], $l['culture_note'], $l['culture_note'],
    ]);
    $lessonId = (int) $pdo->lastInsertId();
    $vocab = $pdo->prepare("INSERT INTO vocabulary (lesson_id, word_uz, word_en, pronunciation, icon, example) VALUES (?, ?, ?, ?, '', ?)");
    foreach ($l['vocab'] as $v) {
        $vocab->execute([$lessonId, $v[0], $v[1], $v[2], $v[3]]);
    }
    $pdo->prepare('INSERT INTO quizzes (lesson_id, title, pass_score) VALUES (?, ?, 80)')->execute([$lessonId, $l['title'] . ' — Yakuniy Test']);
    add_v2_questions($pdo, (int) $pdo->lastInsertId(), $l['quiz']);
    $added++;
}
$pdo->commit();

foreach (['courses:*', 'course:*', 'lesson:*', 'lessons:*', 'home:*', 'flashcards:*'] as $pattern) {
    cache_delete_pattern($pattern);
}
echo "course {$courseId}: added {$added} lessons\n";
