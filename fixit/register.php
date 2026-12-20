<?php
/* Module 1: User Authentication - Student registration */
require __DIR__ . '/inc/config.php';

$errors = [];
$old = ['name' => '', 'reg_no' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $old['name']   = trim($_POST['name'] ?? '');
    $old['reg_no'] = strtoupper(trim($_POST['reg_no'] ?? ''));
    $old['email']  = trim($_POST['email'] ?? '');
    $password      = $_POST['password'] ?? '';
    $confirm       = $_POST['confirm'] ?? '';

    if ($old['name'] === '' || strlen($old['name']) > 100) $errors[] = 'Name is required (max 100 characters).';
    if ($old['reg_no'] === '') $errors[] = 'Registration number is required.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $stmt = db()->prepare('SELECT COUNT(*) FROM users WHERE email = ? OR reg_no = ?');
        $stmt->execute([$old['email'], $old['reg_no']]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = 'An account with this email or registration number already exists.';
        }
    }

    if (!$errors) {
        $stmt = db()->prepare("INSERT INTO users (name, reg_no, email, password_hash, role, created_at)
                               VALUES (?, ?, ?, ?, 'student', ?)");
        $stmt->execute([$old['name'], $old['reg_no'], $old['email'],
                        password_hash($password, PASSWORD_DEFAULT), now()]);
        flash('Account created. You can now log in.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Register';
require __DIR__ . '/inc/header.php';
?>
<section class="card narrow">
    <h1>Student Registration</h1>
    <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <label>Full name <input type="text" name="name" value="<?= e($old['name']) ?>" required></label>
        <label>Registration no. <input type="text" name="reg_no" placeholder="CUI/FA23-BSE-000/SWL" value="<?= e($old['reg_no']) ?>" required></label>
        <label>Email <input type="email" name="email" value="<?= e($old['email']) ?>" required></label>
        <label>Password <input type="password" name="password" required></label>
        <label>Confirm password <input type="password" name="confirm" required></label>
        <button type="submit" class="btn">Register</button>
    </form>
    <p class="muted">Already registered? <a href="index.php">Login</a></p>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>