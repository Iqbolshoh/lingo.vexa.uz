<?php
$pct = fn (int $a, int $b) => $b > 0 ? (int) round($a / $b * 100) . '%' : '—';
$num = fn ($v, string $suffix = '') => $v === null ? '—' : $v . $suffix;
$rows = [
    ['Ishtirokchilar', fn ($m) => $m['n']],
    ['Rozilik olingan', fn ($m) => $m['consent'] . ' (' . $pct($m['consent'], $m['n']) . ')'],
    ['Dars boshlaganlar', fn ($m) => $m['started'] . ' (' . $pct($m['started'], $m['n']) . ')'],
    ['Kamida 1 dars tugatganlar', fn ($m) => $m['finished'] . ' (' . $pct($m['finished'], $m['n']) . ')'],
    ['Darsni tugatish ulushi', fn ($m) => $pct($m['lessons_completed'], $m['lessons_started']) . ' <small>(' . $m['lessons_completed'] . '/' . $m['lessons_started'] . ')</small>'],
    ['80%+ mezoniga yetganlar', fn ($m) => $pct($m['reached80'], $m['started'])],
    ['Haftalik faol (7 kun)', fn ($m) => $m['wau']],
    ['1-haftada qaytganlar', fn ($m) => $pct($m['w1'], $m['w1_base']) . ' <small>(' . $m['w1'] . '/' . $m['w1_base'] . ')</small>'],
    ['4-haftada qaytganlar', fn ($m) => $pct($m['w4'], $m['w4_base']) . ' <small>(' . $m['w4'] . '/' . $m['w4_base'] . ')</small>'],
    ['Pre-test o‘rtacha', fn ($m) => $num($m['pre_avg'], '%')],
    ['Post-test o‘rtacha', fn ($m) => $num($m['post_avg'], '%')],
    ['O‘sish (post − pre)', fn ($m) => $m['delta_avg'] === null ? '—' : sprintf('%+.1f', $m['delta_avg']) . ' <small>(' . $m['delta_n'] . ' juft)</small>'],
    ['Dars bahosi (1–5)', fn ($m) => $m['rating_avg'] === null ? '—' : $m['rating_avg'] . ' <small>(' . $m['rating_n'] . ')</small>'],
    ['Premium’ga qiziqqanlar', fn ($m) => $m['premium'] . ' (' . $pct($m['premium'], $m['n']) . ')'],
];
$cols = array_merge($segments, ['total' => $total]);
?>
<link rel="stylesheet" href="/assets/pages-admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/pages-admin.css') ?>">
<div class="container adm adm-x">
    <?php require __DIR__ . '/_side.php'; ?>
    <main class="adm-main">
        <div class="adm-head">
            <div><div class="crumbs"><a href="/admin">Admin</a> / Pilot</div><h1>Pilot hisoboti</h1></div>
            <div class="adm-actions">
                <a href="/admin/pilot?scope=pilot" class="btn btn-sm <?= $scope === 'pilot' ? 'btn-primary' : 'btn-ghost' ?>">Pilot guruhlari (<?= (int) $pilotCount ?>)</a>
                <a href="/admin/pilot?scope=all" class="btn btn-sm <?= $scope === 'all' ? 'btn-primary' : 'btn-ghost' ?>">Barcha o‘quvchilar</a>
            </div>
        </div>

        <p class="small muted mt-0">
            <?= $scope === 'pilot'
                ? 'Faqat pilot guruhiga biriktirilgan o‘quvchilar (O‘quvchi sahifasi → Pilot). Ustunlar — pilot guruhlari.'
                : 'Barcha o‘quvchilar, o‘zi tanlagan o‘quv yo‘nalishi bo‘yicha.' ?>
            1-hafta: ro‘yxatdan o‘tgandan keyin 7–13-kunlarda faol bo‘lganlar; 4-hafta: 28–34-kunlarda. Faqat shuncha vaqt o‘tganlar hisoblanadi.
        </p>

        <div class="card" style="overflow-x:auto">
            <table class="table">
                <thead><tr><th>Ko‘rsatkich</th><?php foreach ($cols as $c): ?><th><?= e($c['label']) ?></th><?php endforeach; ?></tr></thead>
                <tbody>
                <?php foreach ($rows as [$label, $fn]): ?>
                    <tr><td class="t-title"><?= e($label) ?></td><?php foreach ($cols as $c): ?><td><?= $fn($c) ?></td><?php endforeach; ?></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="grid-2">
            <div class="card">
                <h3 class="card-title"><?= icon('star', '', 20) ?> Premium qiziqish <small>(to‘lovsiz tugma)</small></h3>
                <?php foreach (PREMIUM_PLANS as $plan => [$name, $price]): ?>
                    <p style="margin:6px 0"><strong><?= e($name) ?></strong> · <?= e($price) ?> — <?= (int) ($premium[$plan] ?? 0) ?> kishi</p>
                <?php endforeach; ?>
            </div>
            <div class="card">
                <h3 class="card-title"><?= icon('message-square', '', 20) ?> Oxirgi izohlar</h3>
                <?php if (!$comments): ?><p class="small muted">Hali izoh yo‘q.</p><?php endif; ?>
                <?php foreach ($comments as $cm): ?>
                    <p style="margin:8px 0"><span class="tag tag-gold"><?= (int) $cm['rating'] ?>/5</span> <?= e($cm['comment']) ?><br><span class="small muted"><?= e($cm['display_name']) ?> · <?= e($cm['lesson_title']) ?> · <?= e(substr((string) $cm['created_at'], 0, 10)) ?></span></p>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
</div>
