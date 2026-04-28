<?php
declare(strict_types=1);
require_once '../Database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    try {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM `tov` WHERE id = ?');
        $stmt->execute([$_POST['id']]);
    } catch (PDOException $e) {
        die("Помилка видалення: " . $e->getMessage());
    }
}
header('Location: tovars.php');
exit;