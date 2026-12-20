<?php
/* Module 3: Administration - complaint summary report */
require __DIR__ . '/inc/config.php';
require_role('admin');

$total = (int)db()->query('SELECT COUNT(*) FROM complaints')->fetchColumn();

$byStatus = array_fill_keys(STATUSES, 0);
foreach (db()->query('SELECT status, COUNT(*) AS n FROM complaints GROUP BY status') as $r) {
    $byStatus[$r['status']] = (int)$r['n'];
}

$byCategory = db()->query("SELECT cat.name,
        COUNT(c.id) AS total,
        SUM(CASE WHEN c.status = 'Pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN c.status = 'In Progress' THEN 1 ELSE 0 END) AS in_progress,
        SUM(CASE WHEN c.status = 'Resolved' THEN 1 ELSE 0 END) AS resolved,
        SUM(CASE WHEN c.status = 'Rejected' THEN 1 ELSE 0 END) AS rejected
    FROM categories cat LEFT JOIN complaints c ON c.category_id = cat.id
    GROUP BY cat.id, cat.name ORDER BY total DESC, cat.name")->fetchAll();

$byPriority = array_fill_keys(PRIORITIES, 0);
foreach (db()->query("SELECT priority, COUNT(*) AS n FROM complaints
                      WHERE status IN ('Pending','In Progress') GROUP BY priority") as $r) {
    $byPriority[$r['priority']] = (int)$r['n'];
}

$resolvedPct = $total ? round($byStatus['Resolved'] * 100 / $total, 1) : 0;

$pageTitle = 'Complaint Summary';
require __DIR__ . '/inc/header.php';
?>
<section class="card">
    <div class="row-between">
        <h2>Complaint Summary</h2>
        <button class="btn btn-light no-print" onclick="window.print()">Print summary</button>
    </div>
    <p class="muted">Generated on <?= e(now()) ?></p>

    <div class="stats">
        <div class="stat"><div class="num"><?= $total ?></div><div>Total</div></div>
        <?php foreach ($byStatus as $s => $n): ?>
            <div class="stat <?= status_class($s) ?>"><div class="num"><?= $n ?></div><div><?= e($s) ?></div></div>
        <?php endforeach; ?>
        <div class="stat"><div class="num"><?= $resolvedPct ?>%</div><div>Resolution rate</div></div>
    </div>

    <h3>By category</h3>
    <table>
        <thead><tr><th>Category</th><th>Total</th><th>Pending</th><th>In Progress</th><th>Resolved</th><th>Rejected</th></tr></thead>
        <tbody>
        <?php foreach ($byCategory as $r): ?>
            <tr><td><?= e($r['name']) ?></td><td><?= (int)$r['total'] ?></td><td><?= (int)$r['pending'] ?></td>
                <td><?= (int)$r['in_progress'] ?></td><td><?= (int)$r['resolved'] ?></td><td><?= (int)$r['rejected'] ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Open complaints by priority</h3>
    <table class="narrow-table">
        <thead><tr><th>Priority</th><th>Open complaints</th></tr></thead>
        <tbody>
        <?php foreach ($byPriority as $p => $n): ?><tr><td><?= e($p) ?></td><td><?= $n ?></td></tr><?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>