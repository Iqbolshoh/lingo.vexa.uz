<?php
$top3 = array_slice($leaders, 0, 3);
$rest = array_slice($leaders, 3);

// Cyrillic-safe two-letter initials ("Jasurbek Qodirov" -> "JQ", "Anora" -> "AN").
$lbInitials = static function (string $name): string {
    $words = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    if ($words === []) {
        return '?';
    }
    $out = count($words) > 1
        ? mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1)
        : mb_substr($words[0], 0, 2);
    return mb_strtoupper($out);
};
// Stable avatar colour per user.
$lbTone = static fn ($id): string => 'lb-av-' . ((int) $id % 6);

$topXp = max(1, (int) ($leaders[0]['xp'] ?? 0));

// XP still needed to pass the learner one place above (only when they are in the visible list).
$lbGap = null;
if ($currentUser && $myRank !== null && $myRank > 1 && isset($leaders[$myRank - 2])
    && (int) ($leaders[$myRank - 1]['id'] ?? 0) === (int) $currentUser['id']) {
    $lbGap = max(1, (int) $leaders[$myRank - 2]['xp'] - (int) $currentUser['xp'] + 1);
}

// Podium order on screen: 2nd, 1st, 3rd.
$podium = [];
foreach ([1 => 'silver', 0 => 'gold', 2 => 'bronze'] as $i => $metal) {
    if (isset($top3[$i])) {
        $podium[] = ['row' => $top3[$i], 'place' => $i + 1, 'metal' => $metal];
    }
}
?>
<link rel="stylesheet" href="/assets/leaderboard.css?v=<?= filemtime(__DIR__ . '/../../public/assets/leaderboard.css') ?>">
<div class="pg leaderboard-pg lb-page">
    <div class="container">
        <section class="pg-hero lb-hero">
            <div class="lb-hero-grid">
                <div class="lb-hero-text">
                    <div class="crumbs">
                        <a href="/"><?= t('Bosh sahifa') ?></a> <span>/</span>
                        <?php if ($currentUser): ?><a href="/dashboard"><?= t('Mening sahifam') ?></a> <span>/</span><?php endif; ?>
                        <span><?= t('Reyting va Liga') ?></span>
                    </div>
                    <h1><?= icon('trophy', 'lb-h1-ico', 32) ?> <?= t('O‘quvchilar Reytingi va Haftalik Liga') ?></h1>
                    <p><?= t('Darslarni bajaring, yangi so‘zlar o‘rganing va XP to‘plab yetakchilar safidan joy oling!') ?></p>
                </div>

                <?php if ($currentUser && $myRank !== null): ?>
                    <div class="lb-me-card">
                        <div class="lb-me-rank">
                            <span class="lb-me-label"><?= t('Sizning o‘rningiz:') ?></span>
                            <strong>#<?= (int) $myRank ?></strong>
                        </div>
                        <div class="lb-me-stats">
                            <span class="lb-me-stat"><?= icon('star', 'lb-ico-star', 16) ?> <b><?= (int) $currentUser['xp'] ?></b> XP</span>
                            <span class="lb-me-stat"><?= icon('flame', 'lb-ico-flame', 16) ?> <?= t(':n kunlik streak', ['n' => (int) $currentUser['streak_days']]) ?></span>
                        </div>
                        <?php if ($lbGap !== null): ?>
                            <div class="lb-me-gap"><?= icon('target', '', 15) ?> <?= t('Keyingi o‘ringacha :n XP qoldi', ['n' => $lbGap]) ?></div>
                        <?php elseif ((int) $myRank === 1): ?>
                            <div class="lb-me-gap is-top"><?= icon('crown', '', 15) ?> <?= t('Siz yetakchisiz!') ?></div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="hero-owl-ring lb-hero-owl">
                        <?= mascot('celebrate', 115) ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Top 3 Podium -->
        <?php if (!empty($podium)): ?>
            <section class="lb-podium-section">
                <h2 class="lb-section-title"><?= icon('trophy', '', 22) ?> <?= t('Haftalik Shohsupa (Top 3)') ?></h2>
                <div class="lb-podium">
                    <?php foreach ($podium as $p):
                        $r = $p['row'];
                        $isMe = $currentUser && (int) $currentUser['id'] === (int) $r['id'];
                    ?>
                        <div class="lb-pod lb-pod-<?= $p['metal'] ?><?= $isMe ? ' is-me' : '' ?>">
                            <div class="lb-pod-person">
                                <?php if ($p['place'] === 1): ?>
                                    <span class="lb-crown"><?= icon('crown', '', 30) ?></span>
                                <?php endif; ?>
                                <div class="lb-pod-avatar">
                                    <span><?= e($lbInitials((string) $r['display_name'])) ?></span>
                                    <i class="lb-pod-place"><?= $p['place'] ?></i>
                                </div>
                                <h3 class="lb-pod-name" title="<?= e($r['display_name']) ?>"><?= e($r['display_name']) ?></h3>
                                <?php if ($isMe): ?><span class="lb-you"><?= t('Siz') ?></span><?php endif; ?>
                                <div class="lb-pod-xp"><?= icon('star', '', 16) ?> <?= (int) $r['xp'] ?> <small>XP</small></div>
                                <div class="lb-pod-meta">
                                    <span><?= icon('flame', '', 13) ?> <?= (int) $r['streak_days'] ?> <?= t('kun') ?></span>
                                    <span class="lb-level"><?= e($r['language_level'] ?: 'A0') ?></span>
                                </div>
                            </div>
                            <div class="lb-pod-step">
                                <span class="lb-pod-step-num"><?= $p['place'] ?></span>
                                <span class="lb-pod-step-medal"><?= icon('medal', '', 18) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Ranking Table -->
        <section class="lb-board">
            <div class="lb-board-head">
                <h2 class="lb-section-title"><?= icon('users', '', 22) ?> <?= t('To‘liq reyting jadvali') ?></h2>
                <span class="lb-count"><?= t('Jami :n nafar o‘quvchi', ['n' => count($leaders)]) ?></span>
            </div>

            <div class="lb-table-wrap">
                <table class="lb-table">
                    <thead>
                        <tr>
                            <th class="lb-c-rank"><?= t('O‘rin') ?></th>
                            <th class="lb-c-user"><?= t('O‘quvchi') ?></th>
                            <th class="lb-c-level"><?= t('Darajasi') ?></th>
                            <th class="lb-c-streak"><?= t('Ketma-ketlik') ?></th>
                            <th class="lb-c-lessons"><?= t('Tugatilgan darslar') ?></th>
                            <th class="lb-c-xp"><?= t('Jami XP') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leaders as $idx => $l):
                            $rank = $idx + 1;
                            $isMe = $currentUser && (int) $currentUser['id'] === (int) $l['id'];
                            $share = (int) round(max(0, (int) $l['xp']) / $topXp * 100);
                            $rowCls = trim(($rank <= 3 ? 'lb-top lb-top-' . $rank : '') . ($isMe ? ' my-rank-row is-me' : ''));
                        ?>
                            <tr class="<?= $rowCls ?>">
                                <td class="lb-c-rank">
                                    <span class="lb-rank lb-rank-<?= $rank <= 3 ? $rank : 'n' ?>">
                                        <?php if ($rank <= 3): ?><?= icon('medal', '', 14) ?><?php endif; ?>
                                        <?= $rank ?>
                                    </span>
                                </td>
                                <td class="lb-c-user">
                                    <div class="lb-user">
                                        <span class="lb-avatar <?= $lbTone($l['id']) ?>"><?= e($lbInitials((string) $l['display_name'])) ?></span>
                                        <div class="lb-user-main">
                                            <div class="lb-user-name">
                                                <strong><?= e($l['display_name']) ?></strong>
                                                <?php if ($isMe): ?><span class="lb-you"><?= t('Siz') ?></span><?php endif; ?>
                                            </div>
                                            <div class="lb-bar" aria-hidden="true"><span style="width:<?= $share ?>%"></span></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="lb-c-level"><span class="lb-level"><?= e($l['language_level'] ?: 'A0') ?></span></td>
                                <td class="lb-c-streak">
                                    <?php if ((int) $l['streak_days'] > 0): ?>
                                        <span class="lb-chip lb-chip-flame"><?= icon('flame', '', 14) ?> <?= (int) $l['streak_days'] ?> <?= t('kun') ?></span>
                                    <?php else: ?>
                                        <span class="lb-chip lb-chip-off">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="lb-c-lessons">
                                    <span class="lb-chip lb-chip-lessons"><?= icon('check-circle', '', 14) ?> <?= (int) $l['completed_lessons'] ?> <?= t('dars') ?></span>
                                </td>
                                <td class="lb-c-xp">
                                    <span class="lb-xp"><?= icon('star', '', 15) ?> <?= (int) $l['xp'] ?> <small>XP</small></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="lb-tip">
                <div class="lb-tip-owl"><?= mascot('thinking', 64) ?></div>
                <div class="lb-tip-content">
                    <h4><?= t('Qanday qilib reytingda yuqoriga ko‘tarilish mumkin?') ?></h4>
                    <p><?= t('Har bir darsni tugatish, testlardan 80%+ olish, Flashcards orqali so‘z takrorlash va har kuni kirib streak saqlash sizga qo‘shimcha XP beradi!') ?></p>
                </div>
                <?php if ($currentUser): ?>
                    <a href="/courses" class="btn btn-gold btn-sm"><?= icon('play', '', 16) ?> <?= t('Dars boshlash') ?></a>
                <?php else: ?>
                    <a href="/register" class="btn btn-gold btn-sm"><?= icon('arrow-right', '', 16) ?> <?= t('Ro‘yxatdan o‘tish') ?></a>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<?php if ($currentUser && $myRank !== null && $myRank <= 3): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof window.SoundFX !== 'undefined') window.SoundFX.match();
    if (typeof window.triggerConfetti === 'function') window.triggerConfetti({ particleCount: 60 });
});
</script>
<?php endif; ?>
