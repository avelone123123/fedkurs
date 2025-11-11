<?php
/**
 * Страница отдельного курса
 */
require_once '../php/db.php';

$course_id = intval($_GET['id'] ?? 0);

if ($course_id <= 0) {
    header('Location: courses.php');
    exit;
}

// Получаем данные курса
try {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch();

    if (!$course) {
        header('Location: courses.php');
        exit;
    }
} catch (PDOException $e) {
    header('Location: courses.php');
    exit;
}

// Проверяем, купил ли пользователь этот курс
$is_purchased = false;
if (isset($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT id FROM purchases WHERE user_id = ? AND course_id = ?");
        $stmt->execute([$_SESSION['user_id'], $course_id]);
        $is_purchased = $stmt->fetch() !== false;
    } catch (PDOException $e) {
        $is_purchased = false;
    }
}

$page_title = escape($course['title']) . ' - Федкурс';
include '../includes/header.php';
?>

<section class="course-detail-section">
    <div class="container">
        <!-- Хлебные крошки -->
        <div class="breadcrumbs">
            <a href="<?= BASE_URL ?>/index.php">Главная</a>
            <span>/</span>
            <a href="<?= BASE_URL ?>/pages/courses.php">Курсы</a>
            <span>/</span>
            <span><?= escape($course['title']) ?></span>
        </div>

        <div class="course-detail-layout">
            <!-- Основная информация -->
            <div class="course-detail-main">
                <div class="course-detail-header">
                    <div class="course-category-badge"><?= escape($course['category']) ?></div>
                    <h1><?= escape($course['title']) ?></h1>
                    <p class="course-short-desc"><?= escape($course['description']) ?></p>
                </div>

                <div class="course-detail-content">
                    <h2>Описание курса</h2>
                    <p><?= nl2br(escape($course['full_description'])) ?></p>

                    <h2>Что вы получите</h2>
                    <ul class="course-benefits">
                        <li>✓ Диплом о профессиональной переподготовке установленного образца</li>
                        <li>✓ Доступ к образовательной онлайн-платформе 24/7</li>
                        <li>✓ Поддержка куратора на протяжении всего обучения</li>
                        <li>✓ Практические задания и тесты для закрепления материала</li>
                        <li>✓ Бесплатная доставка документов почтой России</li>
                    </ul>

                    <h2>Программа обучения</h2>
                    <div class="course-program">
                        <div class="program-item">
                            <div class="program-number">1</div>
                            <div class="program-content">
                                <h3>Введение в специальность</h3>
                                <p>Основные понятия, история развития, современное состояние отрасли</p>
                            </div>
                        </div>
                        <div class="program-item">
                            <div class="program-number">2</div>
                            <div class="program-content">
                                <h3>Теоретические основы</h3>
                                <p>Фундаментальные знания, необходимые для работы в данной области</p>
                            </div>
                        </div>
                        <div class="program-item">
                            <div class="program-number">3</div>
                            <div class="program-content">
                                <h3>Практические навыки</h3>
                                <p>Отработка профессиональных компетенций на практических заданиях</p>
                            </div>
                        </div>
                        <div class="program-item">
                            <div class="program-number">4</div>
                            <div class="program-content">
                                <h3>Итоговая аттестация</h3>
                                <p>Проверка полученных знаний и выдача документа об образовании</p>
                            </div>
                        </div>
                    </div>

                    <h2>Требования к слушателям</h2>
                    <p>К освоению программы профессиональной переподготовки допускаются лица, имеющие среднее профессиональное и (или) высшее образование; лица, получающие среднее профессиональное и (или) высшее образование.</p>
                </div>
            </div>

            <!-- Боковая панель -->
            <aside class="course-detail-sidebar">
                <div class="course-sidebar-card">
                    <div class="course-price-block">
                        <div class="course-price-label">Стоимость обучения</div>
                        <div class="course-price-value"><?= number_format($course['price'], 0, ',', ' ') ?> ₽</div>
                    </div>

                    <div class="course-info-list">
                        <div class="course-info-item">
                            <span class="info-icon">⏱</span>
                            <div>
                                <strong>Продолжительность</strong>
                                <span><?= escape($course['duration']) ?></span>
                            </div>
                        </div>
                        <div class="course-info-item">
                            <span class="info-icon">📖</span>
                            <div>
                                <strong>Количество уроков</strong>
                                <span><?= $course['lessons_count'] ?> занятий</span>
                            </div>
                        </div>
                        <div class="course-info-item">
                            <span class="info-icon">🎓</span>
                            <div>
                                <strong>Формат обучения</strong>
                                <span>Дистанционный</span>
                            </div>
                        </div>
                        <div class="course-info-item">
                            <span class="info-icon">📜</span>
                            <div>
                                <strong>Документ</strong>
                                <span>Диплом установленного образца</span>
                            </div>
                        </div>
                    </div>

                    <?php if ($is_purchased): ?>
                        <div class="alert alert-success">
                            ✓ Вы уже приобрели этот курс
                        </div>
                        <a href="<?= BASE_URL ?>/pages/cabinet.php" class="btn btn-primary btn-block">Перейти в личный кабинет</a>
                    <?php elseif (isset($_SESSION['user_id'])): ?>
                        <form action="<?= BASE_URL ?>/php/purchase.php" method="POST">
                            <input type="hidden" name="course_id" value="<?= $course['id'] ?>">
                            <button type="submit" class="btn btn-primary btn-block btn-large">Купить курс</button>
                        </form>
                    <?php else: ?>
                        <button onclick="openModal('loginModal')" class="btn btn-primary btn-block btn-large">
                            Войти для покупки
                        </button>
                    <?php endif; ?>

                    <div class="course-features">
                        <div class="feature-item">✓ Рассрочка без процентов</div>
                        <div class="feature-item">✓ Поддержка 24/7</div>
                        <div class="feature-item">✓ Гарантия возврата средств</div>
                    </div>
                </div>

                <div class="course-contact-card">
                    <h3>Остались вопросы?</h3>
                    <p>Наши специалисты помогут вам с выбором курса</p>
                    <a href="tel:88003017865" class="btn btn-outline btn-block">
                        Позвонить: 8 (800) 301-78-65
                    </a>
                    <a href="<?= BASE_URL ?>/pages/contacts.php" class="btn btn-outline btn-block">
                        Задать вопрос
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- Похожие курсы -->
<section class="related-courses-section">
    <div class="container">
        <h2 class="section-title">Похожие курсы</h2>
        <div class="courses-grid">
            <?php
            try {
                $stmt = $pdo->prepare("SELECT * FROM courses WHERE category = ? AND id != ? ORDER BY RAND() LIMIT 3");
                $stmt->execute([$course['category'], $course_id]);
                $related_courses = $stmt->fetchAll();
                
                foreach ($related_courses as $related):
            ?>
                <div class="course-card">
                    <div class="course-image">
                        <img src="<?= BASE_URL ?>/assets/img/<?= escape($related['image']) ?>" 
                             alt="<?= escape($related['title']) ?>" 
                             onerror="this.src='<?= BASE_URL ?>/assets/img/course-placeholder.jpg'">
                        <div class="course-category"><?= escape($related['category']) ?></div>
                    </div>
                    <div class="course-content">
                        <h3 class="course-title"><?= escape($related['title']) ?></h3>
                        <p class="course-description"><?= escape($related['description']) ?></p>
                        <div class="course-meta">
                            <span class="course-duration">⏱ <?= escape($related['duration']) ?></span>
                            <span class="course-lessons">📖 <?= $related['lessons_count'] ?> уроков</span>
                        </div>
                        <div class="course-footer">
                            <div class="course-price"><?= number_format($related['price'], 0, ',', ' ') ?> ₽</div>
                            <a href="<?= BASE_URL ?>/pages/course.php?id=<?= $related['id'] ?>" class="btn btn-primary">Подробнее</a>
                        </div>
                    </div>
                </div>
            <?php
                endforeach;
            } catch (PDOException $e) {
                // Игнорируем ошибки
            }
            ?>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
