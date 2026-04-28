<?php

declare(strict_types=1);

require_once '../Database.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Method Not Allowed');
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    die('Помилка перевірки CSRF токена.');
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if (empty($username) || empty($password)) {
    redirectWithError('Введіть логін та пароль.');
}

try {
    $pdo = Database::getConnection();

    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];

        $updateStmt = $pdo->prepare('UPDATE users SET last_login_at = CURRENT_TIMESTAMP WHERE id = :id');
        $updateStmt->execute(['id' => $user['id']]);

        header('Location: index.php');
        exit;
    }

    redirectWithError('Невірний логін або пароль.');

} catch (PDOException $e) {
    error_log("Помилка авторизації: " . $e->getMessage());
    redirectWithError('Внутрішня помилка сервера.');
}

function redirectWithError(string $message): never
{
    $_SESSION['login_error'] = $message;
    header('Location: index.php');
    exit;
}