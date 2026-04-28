<?php

declare(strict_types=1);

require_once '../Database.php';

try {
    $pdo = Database::getConnection();

    $sqlCreateTable = "
        CREATE TABLE IF NOT EXISTS `tov` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(255) NOT NULL,
            `brand` VARCHAR(100) NOT NULL,
            `price` DECIMAL(10, 2) NOT NULL,
            `stock_quantity` INT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";

    $pdo->exec($sqlCreateTable);

    $pdo->exec("TRUNCATE TABLE `tov`");

    $sqlInsert = "
        INSERT INTO `tov` (`name`, `brand`, `price`, `stock_quantity`) VALUES
        ('Сало з часником (1 кг)', 'Фермерське', 250.00, 30),
        ('Мед липовий Карпатський (0.5 л)', 'Бартнік', 180.00, 50),
        ('Квас хлібний живий (1.5 л)', 'Арсеньївський', 45.00, 100),
        ('Заправка для борщу', 'Руна', 35.50, 120),
        ('Сир Карпатський традиційний', 'Галичина', 85.00, 40),
        ('Олія соняшникова нерафінована', 'Чумак', 65.00, 200),
        ('Гірчиця міцна українська', 'Верес', 25.00, 80),
        ('Кава Львівська смажена', 'Галка', 120.00, 60),
        ('Сік томатний 100%', 'Наш Сік', 48.00, 90),
        ('Цукерки Вечірній Київ', 'Roshen', 195.00, 45)
    ";

} catch (PDOException $e) {
    http_response_code(500);
    die("Database Error: " . $e->getMessage());
}