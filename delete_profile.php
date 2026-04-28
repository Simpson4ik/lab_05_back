<?php

declare(strict_types=1);

require_once 'Database.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    http_response_code(405);
    die('Method Not Allowed');
}

if (empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

try {
    $pdo = Database::getConnection();

    $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $stmt->execute(['id' => $_SESSION['user_id']]);

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    header('Location: index.php');
    exit;

} catch (PDOException $e) {
    error_log("Помилка видалення профілю: " . $e->getMessage());
    $_SESSION['profile_error'] = 'Внутрішня помилка сервера при видаленні.';
    header('Location: index.php');
    exit;
}