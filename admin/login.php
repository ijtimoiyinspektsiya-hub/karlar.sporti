<?php
require __DIR__ . '/../includes/init.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === $config['admin']['username'] && password_verify($password, $config['admin']['password_hash'])) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    }

    $error = $lang['admin']['invalid_credentials'];
}
?>
<!DOCTYPE html>
<html lang="<?= e($language) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($lang['admin']['login_title']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-wrapper">
    <div class="admin-card">
        <h1><?= e($lang['admin']['login_title']) ?></h1>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label for="username"><?= e($lang['admin']['username']) ?></label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password"><?= e($lang['admin']['password']) ?></label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-submit"><?= e($lang['admin']['login']) ?></button>
        </form>
    </div>
</div>
</body>
</html>
