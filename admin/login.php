<?php
require __DIR__ . '/../includes/bootstrap.php';

if (!empty($_SESSION['admin_id'])) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $now = time();
    $attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'started' => $now];
    if ($now - (int)$attempts['started'] > 900) {
        $attempts = ['count' => 0, 'started' => $now];
    }

    if ((int)$attempts['count'] >= 5) {
        $error = 'Слишком много попыток. Подождите 15 минут и попробуйте снова.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $statement = db()->prepare('SELECT id, username, password_hash FROM admins WHERE username = :username LIMIT 1');
        $statement->execute(['username' => $username]);
        $admin = $statement->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            unset($_SESSION['login_attempts']);
            redirect('index.php');
        }

        $attempts['count'] = (int)$attempts['count'] + 1;
        $_SESSION['login_attempts'] = $attempts;
        $error = 'Неверный логин или пароль.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в админку — BloomBag</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin-body">
    <main class="auth-card">
        <a class="admin-brand" href="../menu.php">bloom<span>bag</span><small>.kz</small></a>
        <p class="admin-eyebrow">Панель управления</p>
        <h1>Вход в админку</h1>
        <?php if (isset($_GET['created'])): ?><div class="notice">Администратор создан. Теперь войдите в систему.</div><?php endif; ?>
        <?php if ($error): ?><div class="notice notice--error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="admin-form">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <label>Логин<input name="username" required autocomplete="username" autofocus></label>
            <label>Пароль<input type="password" name="password" required autocomplete="current-password"></label>
            <button class="admin-button" type="submit">Войти</button>
        </form>
        <a class="back-link" href="../menu.php">← Вернуться в меню сайта</a>
    </main>
</body>
</html>
