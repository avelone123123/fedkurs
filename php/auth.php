<?php
/**
 * Обработка авторизации пользователей
 */
require_once 'db.php';

// Проверяем, что запрос POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Валидация
$errors = [];

if (empty($email)) {
    $errors[] = 'Email не может быть пустым';
}

if (empty($password)) {
    $errors[] = 'Пароль не может быть пустым';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Некорректный email';
}

if (!empty($errors)) {
    $_SESSION['error'] = implode('<br>', $errors);
    header('Location: ../index.php');
    exit;
}

try {
    // Поиск пользователя по email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Проверка существования пользователя и пароля
    if ($user && password_verify($password, $user['password'])) {
        // Авторизация успешна
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['success'] = 'Добро пожаловать, ' . $user['name'] . '!';
        
        header('Location: ../index.php');
        exit;
    } else {
        // Неверные данные
        $_SESSION['error'] = 'Неверный email или пароль';
        header('Location: ../index.php');
        exit;
    }
} catch (PDOException $e) {
    $_SESSION['error'] = 'Ошибка при авторизации';
    header('Location: ../index.php');
    exit;
}
?>
