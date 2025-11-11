<?php
/**
 * Генератор хэша пароля для администратора
 * Запустите этот файл в браузере: http://localhost/fedkurs/php/generate_admin_password.php
 */

// Пароль, который нужно захэшировать
$password = 'admin123';

// Генерируем хэш
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h1>Генератор пароля для админа</h1>";
echo "<p><strong>Пароль:</strong> $password</p>";
echo "<p><strong>Хэш:</strong> <code>$hash</code></p>";
echo "<hr>";
echo "<h2>SQL запрос для обновления пароля:</h2>";
echo "<textarea style='width: 100%; height: 100px; font-family: monospace;'>";
echo "UPDATE admin SET password = '$hash' WHERE username = 'admin';";
echo "</textarea>";
echo "<hr>";
echo "<p>Скопируйте SQL запрос выше и выполните его в phpMyAdmin (вкладка SQL)</p>";
echo "<p>После этого вы сможете войти с логином <strong>admin</strong> и паролем <strong>admin123</strong></p>";
?>
