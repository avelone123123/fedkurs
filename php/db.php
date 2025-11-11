<?php
/**
 * Файл подключения к базе данных
 * Используем PDO для безопасной работы с MySQL
 */

// Параметры подключения
define('DB_HOST', 'localhost');
define('DB_NAME', 'fedkurs');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    // Создаем подключение через PDO
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// Функция для безопасного вывода данных
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Старт сессии, если еще не запущена
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
