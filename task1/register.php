<?php
declare(strict_types=1);

session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = $_SESSION['register_error'] ?? null;
$success = $_SESSION['register_success'] ?? null;
unset($_SESSION['register_error'], $_SESSION['register_success']);

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Реєстрація - Лабораторна робота</title>
    <style>
        body { font-family: system-ui, sans-serif; display: flex; justify-content: center; padding-top: 2rem; background-color: #f8f9fa; }
        .register-container { background: #fff; border: 1px solid #dee2e6; padding: 2rem; border-radius: 8px; width: 100%; max-width: 500px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="password"], input[type="date"], select { width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 0.75rem; background-color: #198754; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; margin-top: 1rem; }
        button:hover { background-color: #157347; }
        .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 4px; }
        .alert-danger { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
        .alert-success { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .back-link { display: block; margin-top: 1rem; text-align: center; text-decoration: none; color: #0d6efd; }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Реєстрація</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form action="register_process.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <div class="form-group">
            <label for="username">Логін *</label>
            <input type="text" id="username" name="username" required minlength="3" maxlength="64" pattern="[a-zA-Z0-9_]+">
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="password">Пароль *</label>
            <input type="password" id="password" name="password" required minlength="8">
        </div>

        <div class="form-group">
            <label for="password_confirm">Підтвердження пароля *</label>
            <input type="password" id="password_confirm" name="password_confirm" required minlength="8">
        </div>

        <div class="form-group">
            <label for="first_name">Ім'я</label>
            <input type="text" id="first_name" name="first_name" maxlength="64">
        </div>

        <div class="form-group">
            <label for="gender">Стать</label>
            <select id="gender" name="gender">
                <option value="">Не вказано</option>
                <option value="male">Чоловіча</option>
                <option value="female">Жіноча</option>
            </select>
        </div>

        <button type="submit">Зареєструватися</button>
    </form>

    <a href="index.php" class="back-link">Повернутися до входу</a>
</div>

</body>
</html>