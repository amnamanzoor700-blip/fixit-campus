<?php
/* Module 1: User Authentication - Login */
require __DIR__ . '/inc/config.php';

if ($u = current_user()) {
    header('Location: ' . ($u['role'] === 'admin' ? 'admin.php' : 'student.php'));
    exit;
}

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } else {
        $stmt = db()->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['password_hash'])) {
            session_regenerate_id(true);
            unset($row['password_hash']);
            $_SESSION['user'] = $row;
            flash('Welcome, ' . $row['name'] . '!');
            header('Location: ' . ($row['role'] === 'admin' ? 'admin.php' : 'student.php'));
            exit;
        }
        $error = 'Invalid email or password.';
    }
}

$pageTitle = 'Login';
require __DIR__ . '/inc/header.php';
?>
<section class="card narrow">
    <h1>Welcome back</h1>
    <p class="muted">Log in to submit or manage complaints.</p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <label>Email
            <input type="email" name="email" placeholder="you@cuisahiwal.edu.pk" value="<?= e($email) ?>" required>
        </label>
        <label>Password
            <input type="password" name="password" placeholder="••••••••" required>
        </label>
        <button type="submit" class="btn">Login</button>
    </form>
    <p class="muted">New student? <a href="register.php">Create an account</a></p>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>