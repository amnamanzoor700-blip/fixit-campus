<?php
/* Module 3: Administration - view, filter and update complaints */
require __DIR__ . '/inc/config.php';
$admin = require_role('admin');

// ---- Update status ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id      = (int)($_POST['complaint_id'] ?? 0);
    $status  = $_POST['status'] ?? '';
    $remarks = trim($_POST['remarks'] ?? '');

    $stmt = db()->prepare('SELECT status FROM complaints WHERE id = ?');
    $stmt->execute([$id]);
    $current = $stmt->fetchColumn();

    if ($current === false) {
        flash('Complaint not found.', 'error');
    } elseif (!in_array($status, STATUSES, true)) {
        flash('Invalid status selected.', 'error');
    } elseif ($status === 'Rejected' && $remarks === '') {
        flash('Please give a reason (remarks) when rejecting a complaint.', 'error');
    } else {
        $pdo = db();
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE complaints SET status = ?, admin_remarks = ?, updated_at = ? WHERE id = ?')
            ->execute([$status, $remarks !== '' ? $remarks : null, now(), $id]);
        $pdo->prepare('INSERT INTO status_history (complaint_id, old_status, new_status, changed_by, remarks, changed_at)
                       VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$id, $current, $status, $admin['id'], $remarks !== '' ? $remarks : null, now()]);
        $pdo->commit();
        flash("Complaint #$id updated to \"$status\".");
    }
    header('Location: admin.php');
    exit;
}

// ---- Search & filter (extra feature 2) ----
$fStatus   = $_GET['status'] ?? '';
$fCategory = (int)($_GET['category'] ?? 0);
$q         = trim($_GET['q'] ?? '');

$where = [];
$params = [];
if (in_array($fStatus, STATUSES, true)) { $where[] = 'c.status = ?'; $params[] = $fStatus; }
if ($fCategory) { $where[] = 'c.category_id = ?'; $params[] = $fCategory; }
if ($q !== '') {
    $where[] = '(c.title LIKE ? OR c.location LIKE ? OR u.name LIKE ?)';
    array_push($params, "%$q%", "%$q%", "%$q%");
}

$sql = 'SELECT c.*, cat.name AS category, u.name AS student, u.reg_no
        FROM complaints c
        JOIN categories cat ON cat.id = c.category_id
        JOIN users u ON u.id = c.user_id'
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . " ORDER BY CASE c.status WHEN 'Pending' THEN 0 WHEN 'In Progress' THEN 1 ELSE 2 END,
                CASE c.priority WHEN 'High' THEN 0 WHEN 'Medium' THEN 1 ELSE 2 END, c.created_at DESC";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$complaints = $stmt->fetchAll();
$categories = db()->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

$pageTitle = 'Manage Complaints';
require __DIR__ . '/inc/header.php';
?>
<section class="card">
    <h2>All Complaints (<?= count($complaints) ?>)</h2>
    <form method="get" class="filters">
        <input type="text" name="q" placeholder="Search title, location, student" value="<?= e($q) ?>">
        <select name="status">
            <option value="">All statuses</option>
            <?php foreach (STATUSES as $s): ?><option <?= $s === $fStatus ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
        </select>
        <select name="category">
            <option value="0">All categories</option>
            <?php foreach ($categories as $c): ?><option value="<?= e($c['id']) ?>" <?= (int)$c['id'] === $fCategory ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
        </select>
        <button class="btn">Filter</button>
        <a href="admin.php" class="btn btn-light">Reset</a>
    </form>

    <?php if (!$complaints): ?>
        <p class="muted">No complaints found.</p>
    <?php else: ?>
    <table>
        <thead><tr><th>#</th><th>Student</th><th>Title / Description</th><th>Category</th><th>Location</th><th>Priority</th><th>Submitted</th><th>Status</th><th>Update</th></tr></thead>
        <tbody>
        <?php foreach ($complaints as $c): ?>
            <tr>
                <td><?= e($c['id']) ?></td>
                <td><?= e($c['student']) ?><br><span class="muted small"><?= e($c['reg_no']) ?></span></td>
                <td><strong><?= e($c['title']) ?></strong><br><span class="muted small"><?= e($c['description']) ?></span></td>
                <td><?= e($c['category']) ?></td>
                <td><?= e($c['location']) ?></td>
                <td class="prio-<?= strtolower(e($c['priority'])) ?>"><?= e($c['priority']) ?></td>
                <td class="small"><?= e($c['created_at']) ?></td>
                <td><span class="badge <?= status_class($c['status']) ?>"><?= e($c['status']) ?></span></td>
                <td>
                    <form method="post" class="inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="complaint_id" value="<?= e($c['id']) ?>">
                        <select name="status">
                            <?php foreach (STATUSES as $s): ?><option <?= $s === $c['status'] ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
                        </select>
                        <input type="text" name="remarks" placeholder="Remarks" value="<?= e($c['admin_remarks'] ?? '') ?>">
                        <button class="btn btn-sm">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>