<?php

declare(strict_types=1);

class DatabaseInstaller
{
    private PDO $pdo;

    public function __construct(
        private readonly string $host,
        private readonly string $username,
        private readonly string $password
    ) {
        $dsn = "mysql:host={$this->host};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
    }

    public function install(): void
    {
        $this->createDatabase();
        $this->pdo->exec('USE `lab5`');
        $this->createUsersTable();
    }

    private function createDatabase(): void
    {
        $sql = "CREATE DATABASE IF NOT EXISTS `lab5` 
                CHARACTER SET utf8mb4 
                COLLATE utf8mb4_unicode_ci";

        $this->pdo->exec($sql);
    }

    private function createUsersTable(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS `users` (
            `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(64) NOT NULL UNIQUE,
            `email` VARCHAR(255) NOT NULL UNIQUE,
            `password_hash` VARCHAR(255) NOT NULL,
            `first_name` VARCHAR(64) NULL,
            `last_name` VARCHAR(64) NULL,
            `phone` VARCHAR(20) NULL,
            `avatar_url` VARCHAR(255) NULL,
            `gender` ENUM('male', 'female', 'other') NULL,
            `date_of_birth` DATE NULL,
            `is_active` BOOLEAN DEFAULT TRUE,
            `role` ENUM('user', 'moderator', 'admin') DEFAULT 'user',
            `last_login_at` TIMESTAMP NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $this->pdo->exec($sql);
    }
}

try {
    $installer = new DatabaseInstaller('127.0.0.1', 'root', '');
    $installer->install();
    echo "Success: Базу даних та таблицю створено.";
} catch (PDOException $e) {
    http_response_code(500);
    die("Database Error: " . $e->getMessage());
}