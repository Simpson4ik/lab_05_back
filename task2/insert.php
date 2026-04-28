<?php
declare(strict_types=1);
require_once '../Database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $brand = $_POST['brand'] ?? '';
    $price = $_POST['price'] ?? 0;
    $qty = $_POST['stock_quantity'] ?? 0;

    try {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO `tov` (`name`, `brand`, `price`, `stock_quantity`) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $brand, $price, $qty]);
        header('Location: tovars.php');
        exit;
    } catch (PDOException $e) {
        die("Помилка додавання: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head><meta charset="UTF-8"><title>Додати товар</title></head>
<body>
<h2>Додати новий товар</h2>
<form method="POST">
    <p><label>Назва: <input type="text" name="name" required></label></p>
    <p><label>Бренд: <input type="text" name="brand" required></label></p>
    <p><label>Ціна: <input type="number" step="0.01" name="price" required></label></p>
    <p><label>Кількість: <input type="number" name="stock_quantity" required></label></p>
    <button type="submit">Зберегти</button>
</form>
<p><a href="tovars.php">Повернутися до таблиці</a></p>
</body>
</html>