<?php
/* Module 2: Complaint Management (Student) */
require __DIR__ . '/inc/config.php';
$user = require_role('student');

$categories = db()->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$errors = [];
$old = ['category_id' => '', 'title' => '', 'location' => '', 'description' => '', 'priority' => 'Medium'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    foreach ($old as $k => $_) {
        $old[$k] = trim($_POST[$k] ?? '');
    }
    $validCats = array_map('intval', array_column($categories, 'id'));

    if (!in_array((int)$old['category_id'], $validCats, true)) $errors[] = 'Please select a category.';
    if ($old['title'] === '' || strlen($old['title']) > 120) $errors[] = 'Title is required (max 120 characters).';
    if ($old['location'] === '' || strlen($old['location']) > 100) $errors[] = 'Location is required (e.g. Lab 3, Block B).';
    if (strlen($old['description']) < 10) $errors[] = 'Description must be at least 10 characters.';
    if (!in_array($old['priority'], PRIORITIES, true)) $errors[] = 'Invalid priority.';

    if (!$errors) {
        $pdo = db();
        $pdo->beginTransaction();
        $t = now();
        $stmt = $pdo->prepare("INSERT INTO complaints
            (user_id, category_id, title, location, description, priority, status, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, 'Pending', ?, ?)");
        $stmt->execute([$user['id'], (int)$old['category_id'], $old['title'], $old['location'],
                        $old['description'], $old['priority'], $t, $t]);
        $cid = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO status_history (complaint_id, old_status, new_status, changed_by, remarks, changed_at)
                       VALUES (?, NULL, 'Pending', ?, 'Complaint submitted', ?)")
            ->execute([$cid, $user['id'], $t]);
        $pdo->commit();
        flash('Complaint #' . $cid . ' submitted successfully.');
        header('Location: student.php');
        exit;
    }
}

$stmt = db()->prepare('SELECT c.*, cat.name AS category FROM complaints c
                       JOIN categories cat ON cat.id = c.category_id
                       WHERE c.user_id = ? ORDER BY c.created_at DESC, c.id DESC');
$stmt->execute([$user['id']]);
$complaints = $stmt->fetchAll();

// Status history of one complaint (extra feature 1)
$history = [];
$viewId = (int)($_GET['view'] ?? 0);
if ($viewId) {
    $h = db()->prepare('SELECT h.*, u.name AS changed_by_name FROM status_history h
                        JOIN complaints c ON c.id = h.complaint_id
                        JOIN users u ON u.id = h.changed_by
                        WHERE h.complaint_id = ? AND c.user_id = ? ORDER BY h.changed_at, h.id');
    $h->execute([$viewId, $user['id']]);
    $history = $h->fetchAll();
}

$pageTitle = 'My Complaints';
require __DIR__ . '/inc/header.php';
?>
<div class="grid">
    <section class="card">
        <h2>Submit a Complaint</h2>
        <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <label>Category
                <select name="category_id" required>
                    <option value="">-- Select --</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c['id']) ?>" <?= (string)$c['id'] === (string)$old['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Title <input type="text" name="title" maxlength="120" value="<?= e($old['title']) ?>" required></label>
            <label>Location <input type="text" name="location" maxlength="100" placeholder="e.g. Lab 3, Academic Block B" value="<?= e($old['location']) ?>" required></label>
            <label>Priority
                <select name="priority">
                    <?php foreach (PRIORITIES as $p): ?>
                        <option <?= $p === $old['priority'] ? 'selected' : '' ?>><?= e($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Description <textarea name="description" rows="4" required><?= e($old['description']) ?></textarea></label>
            <button type="submit" class="btn">Submit Complaint</button>
        </form>
    </section>

    <section class="card">
        <h2>My Complaints (<?= count($complaints) ?>)</h2>
        <?php if (!$complaints): ?>
            <p class="muted">You have not submitted any complaints yet.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Location</th><th>Priority</th><th>Status</th><th>Admin remarks</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($complaints as $c): ?>
                    <tr>
                        <td><?= e($c['id']) ?></td>
                        <td><?= e($c['title']) ?></td>
                        <td><?= e($c['category']) ?></td>
                        <td><?= e($c['location']) ?></td>
                        <td><?= e($c['priority']) ?></td>
                        <td><span class="badge <?= status_class($c['status']) ?>"><?= e($c['status']) ?></span></td>
                        <td><?= e($c['admin_remarks'] ?? '') ?></td>
                        <td><a href="student.php?view=<?= e($c['id']) ?>">History</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if ($history): ?>
            <h3>Status history of complaint #<?= e($viewId) ?></h3>
            <ul class="timeline">
                <?php foreach ($history as $h): ?>
                    <li><strong><?= e($h['new_status']) ?></strong> &middot; <?= e($h['changed_at']) ?> by <?= e($h['changed_by_name']) ?>
                        <?php if ($h['remarks']): ?><br><span class="muted"><?= e($h['remarks']) ?></span><?php endif; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>