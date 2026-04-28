<?php
declare(strict_types=1);

$dsn = "mysql:host=127.0.0.1;dbname=company_db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, 'homeuser', '22006', $options);
} catch (PDOException $e) {
    die("Помилка підключення до company_db: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'save') {
        $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
        $name = $_POST['name'] ?? '';
        $position = $_POST['position'] ?? '';
        $salary = $_POST['salary'] ?? 0;

        if ($id) {
            $stmt = $pdo->prepare('UPDATE `employees` SET name=?, position=?, salary=? WHERE id=?');
            $stmt->execute([$name, $position, $salary, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO `employees` (name, position, salary) VALUES (?, ?, ?)');
            $stmt->execute([$name, $position, $salary]);
        }
    } elseif ($_POST['action'] === 'delete' && !empty($_POST['id'])) {
        $stmt = $pdo->prepare('DELETE FROM `employees` WHERE id=?');
        $stmt->execute([$_POST['id']]);
    }
    header('Location: employees.php');
    exit;
}

$employees = $pdo->query("SELECT * FROM employees")->fetchAll();
$stats = $pdo->query("SELECT AVG(salary) as avg_salary, COUNT(*) as total FROM employees")->fetch();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Працівники компанії</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
        th, td { border: 1px solid #ccc; padding: 0.5rem; text-align: left; }
        .form-container { background: #f8f9fa; padding: 1rem; border: 1px solid #ddd; margin-bottom: 2rem; }
        .stats { font-weight: bold; margin-bottom: 2rem; color: #0d6efd; }
    </style>
</head>
<body>
<h2>Список працівників</h2>

<div class="stats">
    Загальна кількість: <?= $stats['total'] ?> |
    Середня заробітна плата: <?= number_format((float)$stats['avg_salary'], 2) ?> грн
</div>

<table>
    <tr><th>ID</th><th>Ім'я</th><th>Посада</th><th>Зарплата</th><th>Дії</th></tr>
    <?php foreach ($employees as $emp): ?>
        <tr>
            <td><?= $emp['id'] ?></td>
            <td><?= htmlspecialchars($emp['name']) ?></td>
            <td><?= htmlspecialchars($emp['position']) ?></td>
            <td><?= htmlspecialchars((string)$emp['salary']) ?></td>
            <td>
                <button onclick="editEmployee(<?= $emp['id'] ?>, '<?= htmlspecialchars(addslashes($emp['name'])) ?>', '<?= htmlspecialchars(addslashes($emp['position'])) ?>', <?= $emp['salary'] ?>)">Редагувати</button>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $emp['id'] ?>">
                    <button type="submit" onclick="return confirm('Ви впевнені?')">Видалити</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<div class="form-container" id="employeeFormContainer">
    <h3 id="formTitle">Додати працівника</h3>
    <form method="POST">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" id="emp_id" value="">
        <p><label>Ім'я: <input type="text" name="name" id="emp_name" required></label></p>
        <p><label>Посада: <input type="text" name="position" id="emp_position" required></label></p>
        <p><label>Зарплата: <input type="number" step="0.01" name="salary" id="emp_salary" required></label></p>
        <button type="submit">Зберегти</button>
        <button type="button" onclick="resetForm()">Скинути</button>
    </form>
</div>

<script>
    function editEmployee(id, name, position, salary) {
        document.getElementById('formTitle').innerText = 'Редагувати працівника (ID: ' + id + ')';
        document.getElementById('emp_id').value = id;
        document.getElementById('emp_name').value = name;
        document.getElementById('emp_position').value = position;
        document.getElementById('emp_salary').value = salary;
        window.scrollTo(0, document.body.scrollHeight);
    }

    function resetForm() {
        document.getElementById('formTitle').innerText = 'Додати працівника';
        document.getElementById('emp_id').value = '';
        document.getElementById('emp_name').value = '';
        document.getElementById('emp_position').value = '';
        document.getElementById('emp_salary').value = '';
    }
</script>
</body>
</html>