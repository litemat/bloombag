<?php
require __DIR__ . '/includes/bootstrap.php';

$adminCount = null;
$dbError = null;
try {
    $adminCount = (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
} catch (Throwable $exception) {
    $dbError = 'Не удалось подключиться к базе или таблицы ещё не созданы. Сначала импортируйте database.sql и проверьте includes/config.php.';
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $adminCount === 0 && $dbError === null) {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $passwordConfirm = (string)($_POST['password_confirm'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9_.-]{3,40}$/', $username)) {
        $errors[] = 'Логин: от 3 до 40 символов, латинские буквы, цифры, точка, дефис или подчёркивание.';
    }
    if (strlen($password) < 12) {
        $errors[] = 'Пароль должен содержать не менее 12 символов.';
    }
    if ($password !== $passwordConfirm) {
        $errors[] = 'Пароли не совпадают.';
    }

    if (!$errors) {
        $statement = db()->prepare('INSERT INTO admins (username, password_hash) VALUES (:username, :password_hash)');
        $statement->execute([
            'username' => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        redirect('admin/login.php?created=1');
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Первоначальная настройка — BloomBag</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-body">
    <main class="auth-card">
        <a class="admin-brand" href="menu.php">bloom<span>bag</span><small>.kz</small></a>
        <p class="admin-eyebrow">Первоначальная настройка</p>
        <h1>Создать администратора</h1>
        <?php if ($dbError): ?>
            <div class="notice notice--error"><?= e($dbError) ?></div>
        <?php elseif ($adminCount > 0): ?>
            <div class="notice">Администратор уже создан. Для входа откройте страницу авторизации.</div>
            <a class="admin-button" href="admin/login.php">Перейти ко входу</a>
        <?php else: ?>
            <p class="muted">Создайте учётную запись, которая будет управлять товарами в каталоге.</p>
            <?php foreach ($errors as $error): ?>
                <div class="notice notice--error"><?= e($error) ?></div>
            <?php endforeach; ?>
            <form method="post" class="admin-form">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <label>Логин<input name="username" required minlength="3" maxlength="40" autocomplete="username" value="<?= e($_POST['username'] ?? '') ?>"></label>
                <label>Пароль<input type="password" name="password" required minlength="12" autocomplete="new-password"></label>
                <label>Повторите пароль<input type="password" name="password_confirm" required minlength="12" autocomplete="new-password"></label>
                <button class="admin-button" type="submit">Создать администратора</button>
            </form>
            <p class="form-hint">После успешной настройки удалите файл <code>setup.php</code> с сервера.</p>
        <?php endif; ?>
    </main>
</body>
</html>
