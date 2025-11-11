<?php
/**
 * Обработка регистрации новых пользователей
 */
require_once 'db.php';

// Проверяем, что запрос POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

// Валидация
$errors = [];

if (empty($name)) {
    $errors[] = 'Имя не может быть пустым';
}

if (empty($email)) {
    $errors[] = 'Email не может быть пустым';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Некорректный email';
}

if (empty($password)) {
    $errors[] = 'Пароль не может быть пустым';
}

if (strlen($password) < 6) {
    $errors[] = 'Пароль должен содержать минимум 6 символов';
}

if ($password !== $password_confirm) {
    $errors[] = 'Пароли не совпадают';
}

if (!empty($errors)) {
    $_SESSION['error'] = implode('<br>', $errors);
    header('Location: ../index.php');
    exit;
}

try {
    // Проверка, существует ли уже пользователь с таким email
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        $_SESSION['error'] = 'Пользователь с таким email уже зарегистрирован';
        header('Location: ../index.php');
        exit;
    }

    // Хэшируем пароль
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Создание нового пользователя
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $password_hash]);

    // Автоматическая авторизация после регистрации
    $user_id = $pdo->lastInsertId();
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;
    $_SESSION['success'] = 'Регистрация прошла успешно! Добро пожаловать, ' . $name . '!';

    header('Location: ../index.php');
    exit;

} catch (PDOException $e) {
    $_SESSION['error'] = 'Ошибка при регистрации';
    header('Location: ../index.php');
    exit;
}
?>
