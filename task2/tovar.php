<?php
declare(strict_types=1);
require_once '../Database.php';

try {
    $pdo = Database::getConnection();
    $stmt = $pdo->query("SELECT * FROM tov");
    $tovars = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Помилка БД: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Товари</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
        th, td { border: 1px solid #ccc; padding: 0.5rem; text-align: left; }
        .controls { margin-bottom: 1rem; }
    </style>
</head>
<body>
<h2>Таблиця товарів</h2>
<table>
    <tr><th>№ (ID)</th><th>Назва</th><th>Бренд</th><th>Ціна</th><th>Кількість</th></tr>
    <?php foreach ($tovars as $row): ?>
        <tr>
            <td><?= htmlspecialchars((string)$row['id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['brand']) ?></td>
            <td><?= htmlspecialchars((string)$row['price']) ?></td>
            <td><?= htmlspecialchars((string)$row['stock_quantity']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<div class="controls">
    <form action="insert.php" method="GET" style="display:inline;">
        <button type="submit">Додати запис</button>
    </form>
</div>

<div class="controls">
    <form action="delete.php" method="POST" style="display:inline;">
        <label for="delete_id">№ запису для видалення:</label>
        <input type="number" id="delete_id" name="id" required>
        <button type="submit">Вилучити запис</button>
    </form>
</div>
</body>
</html>