<?php
/** Shared page header. Set $pageTitle before including. */
$user = current_user();
$logo = file_exists(__DIR__ . '/../assets/comsats-logo.png') ? 'assets/comsats-logo.png' : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(($pageTitle ?? 'Home') . ' | ' . APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="<?= $user ? 'app' : 'guest' ?><?= $logo ? ' has-logo' : '' ?>">
<header class="topbar">
    <div class="brand">
        <?php if ($logo): ?>
            <img src="<?= e($logo) ?>" alt="COMSATS logo" class="logo">
        <?php else: ?>
            <div class="logo-text">CUI</div>
        <?php endif; ?>
        <div>
            <div class="app-name"><?= e(APP_NAME) ?></div>
            <div class="app-sub"><?= e(APP_SUBTITLE) ?></div>
        </div>
    </div>
    <?php if ($user): ?>
        <nav>
            <?php if ($user['role'] === 'admin'): ?>
                <a href="admin.php">Complaints</a>
                <a href="summary.php">Summary</a>
            <?php else: ?>
                <a href="student.php">My Complaints</a>
            <?php endif; ?>
            <span class="who"><?= e($user['name']) ?> (<?= e($user['role']) ?>)</span>
            <a href="logout.php" class="btn btn-light">Logout</a>
        </nav>
    <?php endif; ?>
</header>
<main class="container">
<?php if ($f = flash()): ?>
    <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
<?php endif; ?>