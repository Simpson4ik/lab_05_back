<?php

declare(strict_types=1);

require_once '../Database.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Method Not Allowed');
}

if (empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    die('Помилка перевірки CSRF токена.');
}

$userId = (int) $_SESSION['user_id'];
$email = trim((string)($_POST['email'] ?? ''));
$firstName = trim((string)($_POST['first_name'] ?? ''));
$lastName = trim((string)($_POST['last_name'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$gender = $_POST['gender'] ?? null;
$dob = $_POST['date_of_birth'] ?? null;

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectWithError('Некоректний формат email.');
}

$allowedGenders = ['male', 'female', 'other'];
if (!empty($gender) && !in_array($gender, $allowedGenders, true)) {
    $gender = null;
}

if (empty($dob)) {
    $dob = null;
}

try {
    $pdo = Database::getConnection();

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id != :id LIMIT 1');
    $stmt->execute(['email' => $email, 'id' => $userId]);

    if ($stmt->fetch()) {
        redirectWithError('Цей email вже використовується іншим користувачем.');
    }

    $updateStmt = $pdo->prepare('
        UPDATE users 
        SET email = :email, 
            first_name = :first_name, 
            last_name = :last_name, 
            phone = :phone, 
            gender = :gender, 
            date_of_birth = :dob
        WHERE id = :id
    ');

    $updateStmt->execute([
        'email'      => $email,
        'first_name' => $firstName ?: null,
        'last_name'  => $lastName ?: null,
        'phone'      => $phone ?: null,
        'gender'     => $gender,
        'dob'        => $dob,
        'id'         => $userId,
    ]);

    $_SESSION['profile_success'] = 'Ваші дані успішно оновлено.';
    header('Location: index.php');
    exit;

} catch (PDOException $e) {
    error_log("Помилка оновлення профілю: " . $e->getMessage());
    redirectWithError('Внутрішня помилка сервера.');
}

function redirectWithError(string $message): never
{
    $_SESSION['profile_error'] = $message;
    header('Location: index.php');
    exit;
}