<?php
/**
 * Обработка покупки курса
 */
require_once 'db.php';

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Для покупки курса необходимо авторизоваться';
    header('Location: ../index.php');
    exit;
}

// Проверяем, что запрос POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/courses.php');
    exit;
}

$course_id = intval($_POST['course_id'] ?? 0);
$user_id = $_SESSION['user_id'];

if ($course_id <= 0) {
    $_SESSION['error'] = 'Неверный ID курса';
    header('Location: ../pages/courses.php');
    exit;
}

try {
    // Проверяем существование курса
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch();

    if (!$course) {
        $_SESSION['error'] = 'Курс не найден';
        header('Location: ../pages/courses.php');
        exit;
    }

    // Проверяем, не купил ли пользователь уже этот курс
    $stmt = $pdo->prepare("SELECT id FROM purchases WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$user_id, $course_id]);

    if ($stmt->fetch()) {
        $_SESSION['error'] = 'Вы уже приобрели этот курс';
        header('Location: ../pages/cabinet.php');
        exit;
    }

    // Создаем запись о покупке
    $stmt = $pdo->prepare("INSERT INTO purchases (user_id, course_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $course_id]);

    $_SESSION['success'] = 'Курс "' . $course['title'] . '" успешно приобретен!';
    header('Location: ../pages/cabinet.php');
    exit;

} catch (PDOException $e) {
    $_SESSION['error'] = 'Ошибка при покупке курса';
    header('Location: ../pages/courses.php');
    exit;
}
?>
