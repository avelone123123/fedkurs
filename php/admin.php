<?php
/**
 * Админ-панель для управления сайтом
 */
require_once 'db.php';

// Проверяем авторизацию администратора
if (!isset($_SESSION['admin_id'])) {
    // Проверка авторизации
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                header('Location: admin.php');
                exit;
            } else {
                $error = 'Неверный логин или пароль';
            }
        } catch (PDOException $e) {
            $error = 'Ошибка при авторизации';
        }
    }
}

// Обработка действий администратора
if (isset($_SESSION['admin_id'])) {
    // Добавление курса
    if (isset($_POST['add_course'])) {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $full_description = trim($_POST['full_description'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $category = trim($_POST['category'] ?? '');
        $lessons_count = intval($_POST['lessons_count'] ?? 0);
        $duration = trim($_POST['duration'] ?? '');
        $type = trim($_POST['type'] ?? 'pp');
        $discount = intval($_POST['discount'] ?? 0);
        $old_price = floatval($_POST['old_price'] ?? 0);
        $start_date = trim($_POST['start_date'] ?? '');
        $certificate_type = trim($_POST['certificate_type'] ?? 'Удостоверение о повышении квалификации');
        $image = 'course_default.jpg';

        try {
            $stmt = $pdo->prepare("INSERT INTO courses (title, description, full_description, price, image, category, lessons_count, duration, type, discount, old_price, start_date, certificate_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $full_description, $price, $image, $category, $lessons_count, $duration, $type, $discount, $old_price, $start_date, $certificate_type]);
            $success = 'Курс успешно добавлен';
        } catch (PDOException $e) {
            $error = 'Ошибка при добавлении курса: ' . $e->getMessage();
        }
    }

    // Редактирование курса
    if (isset($_POST['edit_course'])) {
        $course_id = intval($_POST['course_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $full_description = trim($_POST['full_description'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $category = trim($_POST['category'] ?? '');
        $lessons_count = intval($_POST['lessons_count'] ?? 0);
        $duration = trim($_POST['duration'] ?? '');
        $type = trim($_POST['type'] ?? 'pp');
        $discount = intval($_POST['discount'] ?? 0);
        $old_price = floatval($_POST['old_price'] ?? 0);
        $start_date = trim($_POST['start_date'] ?? '');
        $certificate_type = trim($_POST['certificate_type'] ?? 'Удостоверение о повышении квалификации');

        try {
            $stmt = $pdo->prepare("UPDATE courses SET title = ?, description = ?, full_description = ?, price = ?, category = ?, lessons_count = ?, duration = ?, type = ?, discount = ?, old_price = ?, start_date = ?, certificate_type = ? WHERE id = ?");
            $stmt->execute([$title, $description, $full_description, $price, $category, $lessons_count, $duration, $type, $discount, $old_price, $start_date, $certificate_type, $course_id]);
            $success = 'Курс успешно обновлен';
        } catch (PDOException $e) {
            $error = 'Ошибка при редактировании курса: ' . $e->getMessage();
        }
    }

    // Удаление курса
    if (isset($_GET['delete_course'])) {
        $course_id = intval($_GET['delete_course']);
        try {
            $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
            $stmt->execute([$course_id]);
            $success = 'Курс удален';
        } catch (PDOException $e) {
            $error = 'Ошибка при удалении курса';
        }
    }

    // Удаление пользователя
    if (isset($_GET['delete_user'])) {
        $user_id = intval($_GET['delete_user']);
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $success = 'Пользователь удален';
        } catch (PDOException $e) {
            $error = 'Ошибка при удалении пользователя';
        }
    }

    // Добавление курса дня
    if (isset($_POST['add_featured'])) {
        $course_id = intval($_POST['course_id'] ?? 0);
        $discount_percent = intval($_POST['discount_percent'] ?? 10);
        $discount_text = trim($_POST['discount_text'] ?? 'скидка 10%+');
        $end_date = $_POST['end_date'] ?? '';

        try {
            // Деактивируем все предыдущие курсы дня
            $stmt = $pdo->prepare("UPDATE featured_course SET is_active = 0");
            $stmt->execute();

            // Добавляем новый
            $stmt = $pdo->prepare("INSERT INTO featured_course (course_id, discount_percent, discount_text, end_date, is_active) VALUES (?, ?, ?, ?, 1)");
            $stmt->execute([$course_id, $discount_percent, $discount_text, $end_date]);
            $success = 'Курс дня успешно добавлен';
        } catch (PDOException $e) {
            $error = 'Ошибка при добавлении курса дня: ' . $e->getMessage();
        }
    }

    // Удаление курса дня
    if (isset($_GET['delete_featured'])) {
        $featured_id = intval($_GET['delete_featured']);
        try {
            $stmt = $pdo->prepare("DELETE FROM featured_course WHERE id = ?");
            $stmt->execute([$featured_id]);
            $success = 'Курс дня удален';
        } catch (PDOException $e) {
            $error = 'Ошибка при удалении курса дня';
        }
    }

    // Получение статистики
    $stats = [];
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
        $stats['users'] = $stmt->fetch()['total'];

        $stmt = $pdo->query("SELECT COUNT(*) as total FROM courses");
        $stats['courses'] = $stmt->fetch()['total'];

        $stmt = $pdo->query("SELECT COUNT(*) as total FROM purchases");
        $stats['purchases'] = $stmt->fetch()['total'];

        $stmt = $pdo->query("SELECT SUM(c.price) as total FROM purchases p JOIN courses c ON p.course_id = c.id");
        $stats['revenue'] = $stmt->fetch()['total'] ?? 0;
    } catch (PDOException $e) {
        $stats = ['users' => 0, 'courses' => 0, 'purchases' => 0, 'revenue' => 0];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - Федкурс</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php if (!isset($_SESSION['admin_id'])): ?>
        <!-- Форма входа для администратора -->
        <div class="admin-login-container">
            <div class="admin-login-box">
                <h1>Вход в админ-панель</h1>
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?= escape($error) ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Логин</label>
                        <input type="text" name="username" required>
                    </div>
                    <div class="form-group">
                        <label>Пароль</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" name="admin_login" class="btn btn-primary">Войти</button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <!-- Админ-панель -->
        <div class="admin-panel">
            <div class="admin-header">
                <h1>Админ-панель</h1>
                <div class="admin-user">
                    Администратор: <?= escape($_SESSION['admin_username']) ?>
                    <a href="../php/logout.php" class="btn btn-small">Выход</a>
                </div>
            </div>

            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= escape($success) ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= escape($error) ?></div>
            <?php endif; ?>

            <!-- Статистика -->
            <div class="admin-stats">
                <div class="stat-card">
                    <h3>Пользователи</h3>
                    <div class="stat-number"><?= $stats['users'] ?></div>
                </div>
                <div class="stat-card">
                    <h3>Курсы</h3>
                    <div class="stat-number"><?= $stats['courses'] ?></div>
                </div>
                <div class="stat-card">
                    <h3>Продажи</h3>
                    <div class="stat-number"><?= $stats['purchases'] ?></div>
                </div>
                <div class="stat-card">
                    <h3>Доход</h3>
                    <div class="stat-number"><?= number_format($stats['revenue'], 0, ',', ' ') ?> ₽</div>
                </div>
            </div>

            <!-- Вкладки -->
            <div class="admin-tabs">
                <button class="tab-btn active" onclick="showTab('courses')">Курсы</button>
                <button class="tab-btn" onclick="showTab('featured')">Курс дня</button>
                <button class="tab-btn" onclick="showTab('users')">Пользователи</button>
                <button class="tab-btn" onclick="showTab('purchases')">Покупки</button>
            </div>

            <!-- Вкладка: Курсы -->
            <div id="courses-tab" class="tab-content active">
                <h2>Управление курсами</h2>
                
                <button class="btn btn-primary" onclick="toggleForm('add-course-form')">Добавить курс</button>
                
                <div id="add-course-form" style="display: none; margin-top: 20px;">
                    <form method="POST" class="admin-form">
                        <div class="form-group">
                            <label>Название курса</label>
                            <input type="text" name="title" required>
                        </div>
                        <div class="form-group">
                            <label>Краткое описание</label>
                            <textarea name="description" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Полное описание</label>
                            <textarea name="full_description" rows="5" required></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Тип курса</label>
                                <select name="type" required>
                                    <option value="pp">Профессиональная переподготовка</option>
                                    <option value="pk">Повышение квалификации</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Категория</label>
                                <input type="text" name="category" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Цена (₽)</label>
                                <input type="number" name="price" step="0.01" required>
                            </div>
                            <div class="form-group">
                                <label>Старая цена (если есть скидка)</label>
                                <input type="number" name="old_price" step="0.01">
                            </div>
                            <div class="form-group">
                                <label>Скидка (%)</label>
                                <input type="number" name="discount" min="0" max="100" value="0">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Количество уроков</label>
                                <input type="number" name="lessons_count" required>
                            </div>
                            <div class="form-group">
                                <label>Продолжительность</label>
                                <input type="text" name="duration" placeholder="например: 144 часа" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Дата начала обучения</label>
                                <input type="date" name="start_date">
                            </div>
                            <div class="form-group">
                                <label>Тип документа</label>
                                <input type="text" name="certificate_type" value="Удостоверение о повышении квалификации">
                            </div>
                        </div>
                        <button type="submit" name="add_course" class="btn btn-success">Добавить курс</button>
                    </form>
                </div>

                <!-- Форма редактирования курса -->
                <div id="edit-course-form" style="display: none; margin-top: 20px;">
                    <h3>Редактирование курса</h3>
                    <form method="POST" class="admin-form">
                        <input type="hidden" name="course_id" id="edit_course_id">
                        <div class="form-group">
                            <label>Название курса</label>
                            <input type="text" name="title" id="edit_title" required>
                        </div>
                        <div class="form-group">
                            <label>Краткое описание</label>
                            <textarea name="description" id="edit_description" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Полное описание</label>
                            <textarea name="full_description" id="edit_full_description" rows="5" required></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Тип курса</label>
                                <select name="type" id="edit_type" required>
                                    <option value="pp">Профессиональная переподготовка</option>
                                    <option value="pk">Повышение квалификации</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Категория</label>
                                <input type="text" name="category" id="edit_category" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Цена (₽)</label>
                                <input type="number" name="price" id="edit_price" step="0.01" required>
                            </div>
                            <div class="form-group">
                                <label>Старая цена (если есть скидка)</label>
                                <input type="number" name="old_price" id="edit_old_price" step="0.01">
                            </div>
                            <div class="form-group">
                                <label>Скидка (%)</label>
                                <input type="number" name="discount" id="edit_discount" min="0" max="100" value="0">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Количество уроков</label>
                                <input type="number" name="lessons_count" id="edit_lessons_count" required>
                            </div>
                            <div class="form-group">
                                <label>Продолжительность</label>
                                <input type="text" name="duration" id="edit_duration" placeholder="например: 144 часа" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Дата начала обучения</label>
                                <input type="date" name="start_date" id="edit_start_date">
                            </div>
                            <div class="form-group">
                                <label>Тип документа</label>
                                <input type="text" name="certificate_type" id="edit_certificate_type" value="Удостоверение о повышении квалификации">
                            </div>
                        </div>
                        <button type="submit" name="edit_course" class="btn btn-success">Сохранить изменения</button>
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('edit-course-form').style.display='none'">Отмена</button>
                    </form>
                </div>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Категория</th>
                            <th>Цена</th>
                            <th>Уроков</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM courses ORDER BY id DESC");
                        while ($course = $stmt->fetch()):
                        ?>
                        <tr>
                            <td><?= $course['id'] ?></td>
                            <td><?= escape($course['title']) ?></td>
                            <td><?= escape($course['category']) ?></td>
                            <td><?= number_format($course['price'], 0, ',', ' ') ?> ₽</td>
                            <td><?= $course['lessons_count'] ?></td>
                            <td>
                                <button class="btn btn-primary btn-small" onclick="editCourse(<?= htmlspecialchars(json_encode($course), ENT_QUOTES) ?>)">Редактировать</button>
                                <a href="?delete_course=<?= $course['id'] ?>" class="btn btn-danger btn-small" onclick="return confirm('Удалить курс?')">Удалить</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Вкладка: Курс дня -->
            <div id="featured-tab" class="tab-content">
                <h2>Управление курсом дня</h2>
                
                <button class="btn btn-primary" onclick="toggleForm('add-featured-form')">Добавить курс дня</button>
                
                <div id="add-featured-form" style="display: none; margin-top: 20px;">
                    <form method="POST" class="admin-form">
                        <div class="form-group">
                            <label>Выберите курс</label>
                            <select name="course_id" required>
                                <option value="">Выберите курс...</option>
                                <?php
                                $courses_stmt = $pdo->query("SELECT id, title FROM courses ORDER BY title");
                                while ($course = $courses_stmt->fetch()):
                                ?>
                                <option value="<?= $course['id'] ?>"><?= escape($course['title']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Процент скидки (%)</label>
                                <input type="number" name="discount_percent" value="10" min="1" max="99" required>
                            </div>
                            <div class="form-group">
                                <label>Текст скидки</label>
                                <input type="text" name="discount_text" value="скидка 10%+" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Дата окончания акции</label>
                            <input type="datetime-local" name="end_date" required>
                        </div>
                        <button type="submit" name="add_featured" class="btn btn-success">Добавить</button>
                    </form>
                </div>

                <h3 style="margin-top: 40px;">Активные курсы дня</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Курс</th>
                            <th>Скидка</th>
                            <th>До</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("
                            SELECT fc.*, c.title 
                            FROM featured_course fc 
                            JOIN courses c ON fc.course_id = c.id 
                            ORDER BY fc.id DESC
                        ");
                        while ($featured = $stmt->fetch()):
                            $is_expired = strtotime($featured['end_date']) < time();
                            $status = $is_expired ? 'Завершен' : ($featured['is_active'] ? 'Активен' : 'Неактивен');
                        ?>
                        <tr>
                            <td><?= $featured['id'] ?></td>
                            <td><?= escape($featured['title']) ?></td>
                            <td><?= $featured['discount_percent'] ?>% (<?= escape($featured['discount_text']) ?>)</td>
                            <td><?= date('d.m.Y H:i', strtotime($featured['end_date'])) ?></td>
                            <td>
                                <span class="badge <?= $is_expired ? 'badge-danger' : ($featured['is_active'] ? 'badge-success' : 'badge-secondary') ?>">
                                    <?= $status ?>
                                </span>
                            </td>
                            <td>
                                <a href="?delete_featured=<?= $featured['id'] ?>" class="btn btn-danger btn-small" onclick="return confirm('Удалить курс дня?')">Удалить</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Вкладка: Пользователи -->
            <div id="users-tab" class="tab-content">
                <h2>Пользователи</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Дата регистрации</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
                        while ($user = $stmt->fetch()):
                        ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><?= escape($user['name']) ?></td>
                            <td><?= escape($user['email']) ?></td>
                            <td><?= date('d.m.Y', strtotime($user['created_at'])) ?></td>
                            <td>
                                <a href="?delete_user=<?= $user['id'] ?>" class="btn btn-danger btn-small" onclick="return confirm('Удалить пользователя?')">Удалить</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Вкладка: Покупки -->
            <div id="purchases-tab" class="tab-content">
                <h2>История покупок</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Курс</th>
                            <th>Цена</th>
                            <th>Прогресс</th>
                            <th>Дата покупки</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("
                            SELECT p.*, u.name as user_name, c.title as course_title, c.price
                            FROM purchases p
                            JOIN users u ON p.user_id = u.id
                            JOIN courses c ON p.course_id = c.id
                            ORDER BY p.date DESC
                        ");
                        while ($purchase = $stmt->fetch()):
                        ?>
                        <tr>
                            <td><?= $purchase['id'] ?></td>
                            <td><?= escape($purchase['user_name']) ?></td>
                            <td><?= escape($purchase['course_title']) ?></td>
                            <td><?= number_format($purchase['price'], 0, ',', ' ') ?> ₽</td>
                            <td><?= $purchase['progress'] ?>%</td>
                            <td><?= date('d.m.Y H:i', strtotime($purchase['date'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script src="../assets/js/admin.js"></script>
    <?php endif; ?>
</body>
</html>
