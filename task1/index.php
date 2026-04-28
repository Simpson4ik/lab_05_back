<?php

declare(strict_types=1);

require_once '../Database.php';

session_start();

if (empty($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        die('Помилка генерації токена безпеки.');
    }
}

$isAuthenticated = isset($_SESSION['user_id']);
$user = null;

if ($isAuthenticated) {
    try {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('
            SELECT username, email, first_name, last_name, phone, gender, date_of_birth 
            FROM users 
            WHERE id = :id
        ');
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $user = $stmt->fetch();

        if (!$user) {
            $_SESSION = [];
            session_destroy();
            header('Location: index.php');
            exit;
        }
    } catch (PDOException $e) {
        die('Помилка підключення до бази даних.');
    }
}

$loginError = $_SESSION['login_error'] ?? null;
$profileError = $_SESSION['profile_error'] ?? null;
$profileSuccess = $_SESSION['profile_success'] ?? null;
unset($_SESSION['login_error'], $_SESSION['profile_error'], $_SESSION['profile_success']);

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Головна - Лабораторна робота</title>
    <style>
        body { font-family: system-ui, sans-serif; display: flex; justify-content: center; padding-top: 2rem; background-color: #f8f9fa; padding-bottom: 2rem; }
        .container { background: #fff; border: 1px solid #dee2e6; padding: 2rem; border-radius: 8px; width: 100%; max-width: 500px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: bold; font-size: 0.9rem; }
        input[type="text"], input[type="password"], input[type="email"], input[type="date"], select { width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 0.75rem; background-color: #0d6efd; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; margin-top: 1rem; }
        button:hover { background-color: #0b5ed7; }
        .btn-success { background-color: #198754; }
        .btn-success:hover { background-color: #157347; }
        .btn-danger { background-color: #dc3545; margin-top: 0; }
        .btn-danger:hover { background-color: #bb2d3b; }
        .btn-delete { background-color: #842029; margin-top: 0.5rem; }
        .btn-delete:hover { background-color: #5c161d; }
        .register-link { margin-top: 1rem; text-align: center; display: block; color: #0d6efd; text-decoration: none; }
        .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 4px; border: 1px solid transparent; }
        .alert-danger { background-color: #f8d7da; color: #842029; border-color: #f5c2c7; }
        .alert-success { background-color: #d1e7dd; color: #0f5132; border-color: #badbcc; }
        hr { border: 0; border-top: 1px solid #dee2e6; margin: 2rem 0; }
    </style>
</head>
<body>

<div class="container">
    <?php if ($isAuthenticated && $user): ?>
        <h2>Вітаємо, <?= htmlspecialchars($user['first_name'] ?: $user['username'], ENT_QUOTES, 'UTF-8') ?>!</h2>

        <?php if ($profileError): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($profileError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if ($profileSuccess): ?>
            <div class="alert alert-success"><?= htmlspecialchars($profileSuccess, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form action="profile_update.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="form-group">
                <label for="first_name">Ім'я</label>
                <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($user['first_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="form-group">
                <label for="last_name">Прізвище</label>
                <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($user['last_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="form-group">
                <label for="phone">Телефон</label>
                <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="form-group">
                <label for="date_of_birth">Дата народження</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="<?= htmlspecialchars($user['date_of_birth'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="form-group">
                <label for="gender">Стать</label>
                <select id="gender" name="gender">
                    <option value="" <?= empty($user['gender']) ? 'selected' : '' ?>>Не вказано</option>
                    <option value="male" <?= $user['gender'] === 'male' ? 'selected' : '' ?>>Чоловіча</option>
                    <option value="female" <?= $user['gender'] === 'female' ? 'selected' : '' ?>>Жіноча</option>
                </select>
            </div>

            <button type="submit" class="btn-success">Зберегти зміни</button>
        </form>

        <hr>

        <form action="logout.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="btn-danger">Вийти з акаунту</button>
        </form>

        <form action="delete_profile.php" method="POST" onsubmit="return confirm('Ви впевнені, що хочете назавжди видалити свій профіль? Цю дію неможливо скасувати.');">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="btn-delete">Видалити профіль</button>
        </form>

    <?php else: ?>
        <h2>Авторизація</h2>

        <?php if ($loginError): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">
                <label for="username">Логін:</label>
                <input type="text" id="username" name="username" required autocomplete="username" autofocus>
            </div>

            <div class="form-group">
                <label for="password">Пароль:</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>

            <button type="submit">Увійти</button>
        </form>

        <a href="register.php" class="register-link">Немає акаунту? Зареєструватися</a>
    <?php endif; ?>
</div>

</body>
</html>