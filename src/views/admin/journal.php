<?php
$hasFilter = $query !== [];
$pageUrl = fn (int $p) => rtrim('/admin/journal?' . http_build_query($query + ($p > 1 ? ['page' => $p] : [])), '?');
?>
<link rel="stylesheet" href="/assets/pages-admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/pages-admin.css') ?>">
<div class="container adm adm-x">
    <?php require __DIR__ . '/_side.php'; ?>
    <main class="adm-main">
        <div class="adm-head">
            <div><div class="crumbs"><a href="/admin">Admin</a> / Harakatlar jurnali</div><h1>Harakatlar jurnali</h1></div>
            <form method="GET" action="/admin/journal" class="adm-actions">
                <select name="user" class="select-sm" aria-label="Administrator">
                    <option value="">Barcha adminlar</option>
                    <?php foreach ($admins as $a): ?><option value="<?= (int) $a['id'] ?>" <?= $filter['user'] === (int) $a['id'] ? 'selected' : '' ?>><?= e($a['display_name']) ?></option><?php endforeach; ?>
                </select>
                <select name="type" class="select-sm" aria-label="Harakat turi">
                    <option value="">Barcha harakatlar</option>
                    <?php foreach (ADMIN_ACTION_GROUPS as $key => [$label]): ?><option value="<?= $key ?>" <?= $filter['type'] === $key ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?>
                </select>
                <input type="date" name="from" value="<?= e($filter['from']) ?>" class="select-sm" aria-label="Sanadan">
                <input type="date" name="to" value="<?= e($filter['to']) ?>" class="select-sm" aria-label="Sanagacha">
                <button class="btn btn-primary btn-sm"><?= icon('filter', '', 14) ?> Saralash</button>
                <?php if ($hasFilter): ?><a href="/admin/journal" class="btn btn-ghost btn-sm"><?= icon('x-circle', '', 14) ?> Tozalash</a><?php endif; ?>
            </form>
        </div>
        <div class="tbl-wrap">
            <table class="tbl">
                <thead><tr><th class="col-index">#</th><th>Vaqt (Toshkent)</th><th>Kim</th><th>Nima qildi</th><th>Bo‘lim</th><th></th></tr></thead>
                <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="6" class="empty">
                        <div class="e-ico"><?= icon('clock', '', 26) ?></div>
                        <?= $hasFilter ? 'Bu saralash bo‘yicha harakat topilmadi.' : 'Hali hech qanday admin harakati yozilmagan. Kurs, dars, o‘quvchi yoki sozlamalar o‘zgartirilganda shu yerda ko‘rinadi.' ?>
                    </td></tr>
                <?php endif; ?>
                <?php foreach ($rows as $i => $r): [$groupLabel, $groupIcon] = ADMIN_ACTION_GROUPS[strtok((string) $r['action'], '.')] ?? ['—', 'settings']; $link = $links[(int) $r['id']] ?? null; ?>
                    <tr>
                        <td class="col-index"><?= $offset + $i + 1 ?></td>
                        <td class="t-sub t-nowrap"><?= e(admin_journal_time((string) $r['created_at'])) ?></td>
                        <td class="t-nowrap"><?= $r['admin_name'] !== null ? e($r['admin_name']) : '<span class="t-sub">O‘chirilgan admin</span>' ?><?php if (!is_viewer() && $r['ip']): ?><div class="t-sub"><?= e($r['ip']) ?></div><?php endif; ?></td>
                        <td><?= e($r['summary']) ?></td>
                        <td class="t-sub t-nowrap"><?= icon($groupIcon, '', 14) ?> <?= $groupLabel ?></td>
                        <td class="t-nowrap"><?php if ($link): ?><a href="<?= e($link) ?>" class="btn btn-ghost btn-sm"><?= icon('external-link', '', 14) ?> Ochish</a><?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($pages > 1): ?>
            <nav class="adm-actions" aria-label="Sahifalar">
                <?php if ($page > 1): ?><a href="<?= e($pageUrl($page - 1)) ?>" class="btn btn-ghost btn-sm"><?= icon('arrow-left', '', 14) ?> Oldingi</a><?php endif; ?>
                <span class="t-sub"><?= $page ?> / <?= $pages ?> sahifa · jami <?= $total ?> ta</span>
                <?php if ($page < $pages): ?><a href="<?= e($pageUrl($page + 1)) ?>" class="btn btn-ghost btn-sm">Keyingi <?= icon('arrow-right', '', 14) ?></a><?php endif; ?>
            </nav>
        <?php endif; ?>
    </main>
</div>
