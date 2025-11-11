<?php
/**
 * Личный кабинет пользователя
 */
require_once '../php/db.php';

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Для доступа к личному кабинету необходимо авторизоваться';
    header('Location: /index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Получаем информацию о пользователе
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    $user = null;
}

// Получаем купленные курсы пользователя
try {
    $stmt = $pdo->prepare("
        SELECT p.*, c.title, c.description, c.image, c.price, c.lessons_count, c.duration
        FROM purchases p
        JOIN courses c ON p.course_id = c.id
        WHERE p.user_id = ?
        ORDER BY p.date DESC
    ");
    $stmt->execute([$user_id]);
    $purchased_courses = $stmt->fetchAll();
} catch (PDOException $e) {
    $purchased_courses = [];
}

$page_title = 'Личный кабинет - Федкурс';
include '../includes/header.php';
?>

<section class="cabinet-section">
    <div class="container">
        <h1>Личный кабинет</h1>
        
        <div class="cabinet-layout">
            <!-- Боковая панель -->
            <aside class="cabinet-sidebar">
                <div class="cabinet-user-card">
                    <div class="cabinet-user-avatar">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>
                    <div class="cabinet-user-info">
                        <h3><?= escape($user['name']) ?></h3>
                        <p><?= escape($user['email']) ?></p>
                    </div>
                </div>

                <nav class="cabinet-nav">
                    <a href="#my-courses" class="cabinet-nav-item active" onclick="showCabinetTab('my-courses', event)">
                        <span class="nav-icon">📚</span>
                        Мои курсы
                    </a>
                    <a href="#profile" class="cabinet-nav-item" onclick="showCabinetTab('profile', event)">
                        <span class="nav-icon">👤</span>
                        Профиль
                    </a>
                    <a href="<?= BASE_URL ?>/php/logout.php" class="cabinet-nav-item">
                        <span class="nav-icon">🚪</span>
                        Выход
                    </a>
                </nav>

                <div class="cabinet-stats">
                    <div class="stat-item">
                        <div class="stat-value"><?= count($purchased_courses) ?></div>
                        <div class="stat-label">Курсов куплено</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">
                            <?php
                            $total_progress = 0;
                            foreach ($purchased_courses as $course) {
                                $total_progress += $course['progress'];
                            }
                            echo count($purchased_courses) > 0 ? round($total_progress / count($purchased_courses)) : 0;
                            ?>%
                        </div>
                        <div class="stat-label">Средний прогресс</div>
                    </div>
                </div>
            </aside>

            <!-- Основной контент -->
            <div class="cabinet-content">
                <!-- Вкладка: Мои курсы -->
                <div id="my-courses-tab" class="cabinet-tab active">
                    <div class="cabinet-header">
                        <h2>Мои курсы</h2>
                        <a href="<?= BASE_URL ?>/pages/courses.php" class="btn btn-primary">Купить еще курсы</a>
                    </div>

                    <?php if (empty($purchased_courses)): ?>
                        <div class="empty-state">
                            <div class="empty-icon">📚</div>
                            <h3>У вас пока нет купленных курсов</h3>
                            <p>Выберите программу обучения в нашем каталоге</p>
                            <a href="<?= BASE_URL ?>/pages/courses.php" class="btn btn-primary">Перейти к курсам</a>
                        </div>
                    <?php else: ?>
                        <div class="cabinet-courses-list">
                            <?php foreach ($purchased_courses as $course): ?>
                                <div class="cabinet-course-card">
                                    <div class="cabinet-course-image">
                                        <img src="<?= BASE_URL ?>/assets/img/<?= escape($course['image']) ?>" 
                                             alt="<?= escape($course['title']) ?>"
                                             onerror="this.src='<?= BASE_URL ?>/assets/img/course-placeholder.svg'">
                                    </div>
                                    <div class="cabinet-course-content">
                                        <h3><?= escape($course['title']) ?></h3>
                                        <p class="cabinet-course-desc"><?= escape($course['description']) ?></p>
                                        
                                        <div class="cabinet-course-meta">
                                            <span>⏱ <?= escape($course['duration']) ?></span>
                                            <span>📖 <?= $course['lessons_count'] ?> уроков</span>
                                            <span>💰 <?= number_format($course['price'], 0, ',', ' ') ?> ₽</span>
                                        </div>

                                        <div class="progress-block">
                                            <div class="progress-header">
                                                <span>Прогресс прохождения</span>
                                                <span class="progress-percent"><?= $course['progress'] ?>%</span>
                                            </div>
                                            <div class="progress-bar">
                                                <div class="progress-fill" style="width: <?= $course['progress'] ?>%"></div>
                                            </div>
                                        </div>

                                        <div class="cabinet-course-footer">
                                            <div class="purchase-date">
                                                Дата покупки: <?= date('d.m.Y', strtotime($course['date'])) ?>
                                            </div>
                                            <a href="<?= BASE_URL ?>/pages/course.php?id=<?= $course['course_id'] ?>" class="btn btn-primary">
                                                <?= $course['progress'] > 0 ? 'Продолжить обучение' : 'Начать обучение' ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Вкладка: Профиль -->
                <div id="profile-tab" class="cabinet-tab">
                    <div class="cabinet-header">
                        <h2>Мой профиль</h2>
                    </div>

                    <div class="profile-form">
                        <form>
                            <div class="form-group">
                                <label>Имя</label>
                                <input type="text" value="<?= escape($user['name']) ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" value="<?= escape($user['email']) ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label>Дата регистрации</label>
                                <input type="text" value="<?= date('d.m.Y', strtotime($user['created_at'])) ?>" disabled>
                            </div>
                        </form>

                        <div class="profile-info">
                            <h3>Информация об аккаунте</h3>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Статус:</span>
                                    <span class="info-value">Активный</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Всего курсов:</span>
                                    <span class="info-value"><?= count($purchased_courses) ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">ID пользователя:</span>
                                    <span class="info-value">#<?= $user['id'] ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function showCabinetTab(tabName, event) {
    if (event) event.preventDefault();
    
    // Скрываем все вкладки
    document.querySelectorAll('.cabinet-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Убираем активный класс у навигации
    document.querySelectorAll('.cabinet-nav-item').forEach(item => {
        item.classList.remove('active');
    });
    
    // Показываем выбранную вкладку
    document.getElementById(tabName + '-tab').classList.add('active');
    
    // Добавляем активный класс к навигации
    if (event) event.target.closest('.cabinet-nav-item').classList.add('active');
}
</script>

<?php include '../includes/footer.php'; ?>
