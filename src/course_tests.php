<?php

declare(strict_types=1);

/**
 * Pre-test / post-test per course (pilot measurement, project document section 9).
 * Both tests ask the SAME questions: the first word of every lesson, meaning out of four,
 * with deterministic options, so the post − pre difference measures what the course taught.
 */

const COURSE_TEST_KINDS = ['pre', 'post'];

/** Up to 10 questions, identical for every learner and both test kinds. */
function course_test_questions(int $courseId): array
{
    $lessons = course_lessons($courseId);
    if (!$lessons) {
        return [];
    }
    $pdo = db();
    $ids = array_map(fn ($l) => (int) $l['id'], $lessons);
    $in = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, lesson_id, word_uz, word_en FROM vocabulary WHERE lesson_id IN ({$in}) ORDER BY id");
    $stmt->execute($ids);
    $all = $stmt->fetchAll();
    if (count($all) < 4) {
        return [];
    }
    $firstPerLesson = [];
    foreach ($all as $v) {
        $firstPerLesson[(int) $v['lesson_id']] ??= $v;
    }
    $questions = [];
    foreach ($ids as $lessonId) {
        $v = $firstPerLesson[$lessonId] ?? null;
        if (!$v) {
            continue;
        }
        $others = array_values(array_unique(array_filter(array_column($all, 'word_en'), fn ($w) => $w !== $v['word_en'])));
        usort($others, fn ($a, $b) => crc32($v['id'] . $a) <=> crc32($v['id'] . $b));
        $options = array_merge([$v['word_en']], array_slice($others, 0, 3));
        usort($options, fn ($a, $b) => crc32($a . $v['id']) <=> crc32($b . $v['id']));
        $questions[] = [
            'vocab_id' => (int) $v['id'],
            'word' => $v['word_uz'],
            'options' => $options,
            'answer' => array_search($v['word_en'], $options, true),
        ];
        if (count($questions) === 10) {
            break;
        }
    }
    return $questions;
}

/** Latest result of one kind, or null. */
function course_test_result(int $userId, int $courseId, string $kind): ?array
{
    $stmt = db()->prepare('SELECT * FROM course_tests WHERE user_id = ? AND course_id = ? AND kind = ? ORDER BY id DESC LIMIT 1');
    $stmt->execute([$userId, $courseId, $kind]);
    return $stmt->fetch() ?: null;
}

/** What the course page should offer: the pre-test before the first lesson, the post-test after the last. */
function course_test_offer(array $state, int $userId): array
{
    $courseId = (int) $state['course']['id'];
    $pre = course_test_result($userId, $courseId, 'pre');
    $post = course_test_result($userId, $courseId, 'post');
    $done = $state['total'] > 0 && $state['completed'] === $state['total'];
    $offer = null;
    if (!$pre && $state['completed'] === 0 && !$done) {
        $offer = 'pre';
    } elseif ($done && !$post) {
        $offer = 'post';
    }
    return ['offer' => $offer, 'pre' => $pre, 'post' => $post];
}

function page_course_test(int $courseId, string $kind): void
{
    $user = require_login();
    $course = find_course($courseId);
    if (!$course || !in_array($kind, COURSE_TEST_KINDS, true) || ($course['status'] !== 'published' && !is_admin())) {
        not_found(t('Kurs topilmadi'));
        return;
    }
    $state = course_state($course, (int) $user['id'], is_admin());
    if ($kind === 'post' && $state['completed'] < $state['total'] && !is_admin()) {
        flash('info', t('Yakuniy test kursdagi hamma darslar tugagach ochiladi.'));
        app_redirect('/courses/' . $courseId);
    }
    if (course_test_result((int) $user['id'], $courseId, $kind)) {
        flash('info', t('Bu testni allaqachon topshirgansiz.'));
        app_redirect('/courses/' . $courseId);
    }
    $questions = course_test_questions($courseId);
    if (!$questions) {
        app_redirect('/courses/' . $courseId);
    }
    render('course_test', [
        'title' => ($kind === 'pre' ? t('Kurs boshidagi test') : t('Yakuniy test')) . ' — ' . loc($course, 'title'),
        'course' => $course,
        'kind' => $kind,
        'questions' => $questions,
    ]);
}

function action_course_test(int $courseId, string $kind): void
{
    $user = require_login();
    $course = find_course($courseId);
    if (!$course || !in_array($kind, COURSE_TEST_KINDS, true)) {
        not_found(t('Kurs topilmadi'));
        return;
    }
    if (course_test_result((int) $user['id'], $courseId, $kind)) {
        app_redirect('/courses/' . $courseId);
    }
    $questions = course_test_questions($courseId);
    if (!$questions) {
        app_redirect('/courses/' . $courseId);
    }
    $correct = 0;
    $answers = [];
    foreach ($questions as $i => $q) {
        $given = isset($_POST['p_' . $i]) ? (int) $_POST['p_' . $i] : -1;
        $ok = $given === (int) $q['answer'];
        $correct += $ok ? 1 : 0;
        $answers[$q['vocab_id']] = $ok ? 1 : 0;
    }
    $total = count($questions);
    $score = (int) round($correct / $total * 100);
    db()->prepare('INSERT INTO course_tests (user_id, course_id, kind, score, correct, total, answers_json, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())')
        ->execute([$user['id'], $courseId, $kind, $score, $correct, $total, json_encode($answers)]);

    if ($kind === 'pre') {
        flash('success', t('Rahmat! Boshlang‘ich natijangiz: :score%. Kurs oxirida shu testni yana topshirib, qancha o‘sganingizni ko‘rasiz.', ['score' => $score], false));
    } else {
        $pre = course_test_result((int) $user['id'], $courseId, 'pre');
        $msg = $pre
            ? t('Yakuniy natija: :score% (kurs boshida :pre% edi, o‘sish: :delta ball).', ['score' => $score, 'pre' => (int) $pre['score'], 'delta' => sprintf('%+d', $score - (int) $pre['score'])], false)
            : t('Yakuniy natija: :score%.', ['score' => $score], false);
        flash('success', $msg);
    }
    app_redirect('/courses/' . $courseId);
}
