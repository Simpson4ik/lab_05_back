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
$email = trim((string)($_POST['email'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$passwordConfirm = (string)($_POST['password_confirm'] ?? '');
$firstName = trim((string)($_POST['first_name'] ?? ''));
$gender = $_POST['gender'] ?? null;

if (empty($username) || empty($email) || empty($password)) {
    redirectWithError('Заповніть всі обов\'язкові поля.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectWithError('Некоректний формат email.');
}

if (!preg_match('/^[a-zA-Z0-9_]{3,64}$/', $username)) {
    redirectWithError('Логін може містити лише латинські літери, цифри, підкреслення та бути від 3 до 64 символів.');
}

if (strlen($password) < 8) {
    redirectWithError('Пароль повинен містити мінімум 8 символів.');
}

if ($password !== $passwordConfirm) {
    redirectWithError('Паролі не співпадають.');
}

$allowedGenders = ['male', 'female', 'other'];
if (!empty($gender) && !in_array($gender, $allowedGenders, true)) {
    $gender = null;
}

try {
    $pdo = Database::getConnection();

    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1');
    $stmt->execute(['username' => $username, 'email' => $email]);

    if ($stmt->fetch()) {
        redirectWithError('Користувач з таким логіном або email вже існує.');
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insertStmt = $pdo->prepare('
        INSERT INTO users (username, email, password_hash, first_name, gender) 
        VALUES (:username, :email, :password_hash, :first_name, :gender)
    ');

    $insertStmt->execute([
        'username'      => $username,
        'email'         => $email,
        'password_hash' => $passwordHash,
        'first_name'    => $firstName ?: null,
        'gender'        => $gender ?: null,
    ]);

    $_SESSION['register_success'] = 'Реєстрація успішна! Тепер ви можете увійти.';
    header('Location: register.php');
    exit;

} catch (PDOException $e) {
    error_log("Помилка БД під час реєстрації: " . $e->getMessage());
    redirectWithError('Внутрішня помилка сервера. Спробуйте пізніше.');
}

function redirectWithError(string $message): never
{
    $_SESSION['register_error'] = $message;
    header('Location: register.php');
    exit;
}