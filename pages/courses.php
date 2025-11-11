<?php
/**
 * Страница каталога курсов
 */
$page_title = 'Дистанционное обучение - Каталог курсов - Федкурс';
include '../includes/header.php';

// Получаем параметры фильтрации
$category = $_GET['category'] ?? '';
$type = $_GET['type'] ?? '';
$search = $_GET['search'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$min_duration = $_GET['min_duration'] ?? '';
$max_duration = $_GET['max_duration'] ?? '';

// Формируем SQL запрос с фильтрами
$sql = "SELECT * FROM courses WHERE 1=1";
$params = [];

if (!empty($category)) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

if (!empty($type)) {
    $sql .= " AND type = ?";
    $params[] = $type;
}

if (!empty($search)) {
    $sql .= " AND (title LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($min_price)) {
    $sql .= " AND price >= ?";
    $params[] = $min_price;
}

if (!empty($max_price)) {
    $sql .= " AND price <= ?";
    $params[] = $max_price;
}

$sql .= " ORDER BY id DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $courses = $stmt->fetchAll();
} catch (PDOException $e) {
    $courses = [];
}

// Получаем все категории для фильтра
try {
    $stmt = $pdo->query("SELECT DISTINCT category FROM courses ORDER BY category");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    $categories = [];
}
?>

<main class="courses-page">
    <div class="container">
        <div class="breadcrumbs">
            <a href="<?= BASE_URL ?>/index.php">Главная</a>
            <span>/</span>
            <span>Все курсы</span>
        </div>
        
        <h1 class="page-title">Дистанционное обучение</h1>
        
        <div class="courses-layout">
            <!-- Левая боковая панель с фильтрами -->
            <aside class="courses-sidebar">
                <div class="sidebar-section">
                    <h3 class="sidebar-title">Поиск по программам</h3>
                    <form method="GET" class="sidebar-search-form">
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Название программы" 
                            value="<?= escape($search) ?>"
                            class="sidebar-search-input"
                        >
                        <?php if (!empty($category)): ?>
                            <input type="hidden" name="category" value="<?= escape($category) ?>">
                        <?php endif; ?>
                        <?php if (!empty($type)): ?>
                            <input type="hidden" name="type" value="<?= escape($type) ?>">
                        <?php endif; ?>
                    </form>
                </div>

                <div class="sidebar-section">
                    <h3 class="sidebar-title">Виды программы</h3>
                    <div class="sidebar-radio-group">
                        <label class="sidebar-radio">
                            <input type="radio" name="program_type" value="" <?= empty($type) ? 'checked' : '' ?> 
                                   onclick="window.location.href='<?= BASE_URL ?>/pages/courses.php<?= !empty($category) ? '?category=' . urlencode($category) : '' ?>'">
                            <span>Все программы</span>
                        </label>
                        <label class="sidebar-radio">
                            <input type="radio" name="program_type" value="pp" <?= $type === 'pp' ? 'checked' : '' ?>
                                   onclick="window.location.href='<?= BASE_URL ?>/pages/courses.php?type=pp<?= !empty($category) ? '&category=' . urlencode($category) : '' ?>'">
                            <span>Профессиональная переподготовка</span>
                        </label>
                        <label class="sidebar-radio">
                            <input type="radio" name="program_type" value="pk" <?= $type === 'pk' ? 'checked' : '' ?>
                                   onclick="window.location.href='<?= BASE_URL ?>/pages/courses.php?type=pk<?= !empty($category) ? '&category=' . urlencode($category) : '' ?>'">
                            <span>Повышение квалификации</span>
                        </label>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3 class="sidebar-title">Направления</h3>
                    <div class="sidebar-categories">
                        <a href="<?= BASE_URL ?>/pages/courses.php<?= !empty($type) ? '?type=' . $type : '' ?>" 
                           class="sidebar-category <?= empty($category) ? 'active' : '' ?>">
                            Все направления
                        </a>
                        <?php foreach ($categories as $cat): ?>
                            <a href="?category=<?= urlencode($cat['category']) ?><?= !empty($type) ? '&type=' . $type : '' ?>" 
                               class="sidebar-category <?= $category === $cat['category'] ? 'active' : '' ?>">
                                <?= escape($cat['category']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="sidebar-section">
                    <h3 class="sidebar-title">Цена</h3>
                    <form method="GET" class="sidebar-price-form">
                        <div class="price-inputs">
                            <input type="number" name="min_price" placeholder="От" value="<?= escape($min_price) ?>" class="price-input">
                            <span>-</span>
                            <input type="number" name="max_price" placeholder="До" value="<?= escape($max_price) ?>" class="price-input">
                        </div>
                        <?php if (!empty($category)): ?>
                            <input type="hidden" name="category" value="<?= escape($category) ?>">
                        <?php endif; ?>
                        <?php if (!empty($type)): ?>
                            <input type="hidden" name="type" value="<?= escape($type) ?>">
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary btn-sm">Применить</button>
                    </form>
                </div>
            </aside>

            <!-- Правая часть со списком курсов -->
            <div class="courses-main">
                <div class="courses-header">
                    <div class="courses-sort">
                        <button class="sort-btn active" onclick="toggleCoursesView('list')" title="Список">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <rect width="20" height="4" rx="2" fill="#005BFF"/>
                                <rect y="8" width="20" height="4" rx="2" fill="#005BFF"/>
                                <rect y="16" width="20" height="4" rx="2" fill="#005BFF"/>
                            </svg>
                        </button>
                        <button class="sort-btn" onclick="toggleCoursesView('grid')" title="Сетка">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <rect width="8" height="8" rx="2" fill="#757575"/>
                                <rect x="12" width="8" height="8" rx="2" fill="#757575"/>
                                <rect y="12" width="8" height="8" rx="2" fill="#757575"/>
                                <rect x="12" y="12" width="8" height="8" rx="2" fill="#757575"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <?php if (empty($courses)): ?>
                    <div class="courses-empty">
                        <p>По вашему запросу курсы не найдены</p>
                        <a href="<?= BASE_URL ?>/pages/courses.php" class="btn btn-primary">Смотреть все курсы</a>
                    </div>
                <?php else: ?>
                    <div class="courses-list">
                        <?php foreach ($courses as $course): ?>
                            <div class="course-item">
                                <div class="course-item-left">
                                    <div class="course-item-header">
                                        <span class="course-item-type">
                                            <?php 
                                            $type_text = '';
                                            if (isset($course['type'])) {
                                                $type_text = $course['type'] === 'pp' ? 'Профессиональная переподготовка' : 'Повышение квалификации';
                                            } else {
                                                $type_text = 'Профессиональная переподготовка';
                                            }
                                            echo $type_text;
                                            ?>
                                        </span>
                                        <button class="course-item-favorite" onclick="event.stopPropagation(); toggleFavorite(<?= $course['id'] ?>)" title="Добавить в избранное">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M16.6875 3.75C14.7516 3.75 13.0566 4.5825 12 5.98969C10.9434 4.5825 9.24844 3.75 7.3125 3.75C5.77146 3.75174 4.29404 4.36468 3.20436 5.45436C2.11468 6.54404 1.50174 8.02146 1.5 9.5625C1.5 16.125 11.2303 21.4369 11.6447 21.6562C11.7539 21.715 11.876 21.7458 12 21.7458C12.124 21.7458 12.2461 21.715 12.3553 21.6562C12.7697 21.4369 22.5 16.125 22.5 9.5625C22.4983 8.02146 21.8853 6.54404 20.7956 5.45436C19.706 4.36468 18.2285 3.75174 16.6875 3.75Z" fill="none" stroke="currentColor" stroke-width="1.5"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <h3 class="course-item-title">
                                        <a href="<?= BASE_URL ?>/pages/course.php?id=<?= $course['id'] ?>">
                                            <?= escape($course['title']) ?>
                                        </a>
                                    </h3>
                                    <div class="course-item-info">
                                        <div class="course-item-info-item">
                                            <svg width="16" height="16" viewBox="0 0 20 20" fill="none">
                                                <path d="M9.99199 1.66797C5.39199 1.66797 1.66699 5.4013 1.66699 10.0013C1.66699 14.6013 5.39199 18.3346 9.99199 18.3346C14.6003 18.3346 18.3337 14.6013 18.3337 10.0013C18.3337 5.4013 14.6003 1.66797 9.99199 1.66797ZM10.0003 16.668C6.31699 16.668 3.33366 13.6846 3.33366 10.0013C3.33366 6.31797 6.31699 3.33464 10.0003 3.33464C13.6837 3.33464 16.667 6.31797 16.667 10.0013C16.667 13.6846 13.6837 16.668 10.0003 16.668Z" fill="#005BFF"/>
                                                <path d="M10.417 6.66797H9.58366V10.8346L13.1253 13.1263L13.542 12.4596L10.417 10.418V6.66797Z" fill="#005BFF"/>
                                            </svg>
                                            <span>От <?= escape($course['duration']) ?></span>
                                        </div>
                                        <?php if (!empty($course['start_date'])): ?>
                                        <div class="course-item-info-item">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                <rect x="3" y="6" width="18" height="15" rx="2" stroke="#005BFF" stroke-width="1.5" fill="none"/>
                                                <path d="M3 10C3 8.89543 3.89543 8 5 8H19C20.1046 8 21 8.89543 21 10V11H3V10Z" fill="#005BFF"/>
                                                <path d="M7 3V7" stroke="#005BFF" stroke-width="1.5" stroke-linecap="round"/>
                                                <path d="M17 3V7" stroke="#005BFF" stroke-width="1.5" stroke-linecap="round"/>
                                            </svg>
                                            <span>Начало обучения: <?= date('d M', strtotime($course['start_date'])) ?></span>
                                        </div>
                                        <?php endif; ?>
                                        <div class="course-item-info-item">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                <path d="M21 4.5H3C2.60218 4.5 2.22064 4.65804 1.93934 4.93934C1.65804 5.22064 1.5 5.60218 1.5 6V18C1.5 18.3978 1.65804 18.7794 1.93934 19.0607C2.22064 19.342 2.60218 19.5 3 19.5H21C21.3978 19.5 21.7794 19.342 22.0607 19.0607C22.342 18.7794 22.5 18.3978 22.5 18V6C22.5 5.60218 22.342 5.22064 22.0607 4.93934C21.7794 4.65804 21.3978 4.5 21 4.5ZM3 6H21V8.25H3V6ZM3 18V9.75H21V18H3Z" fill="#005BFF"/>
                                            </svg>
                                            <span><?= escape($course['certificate_type'] ?? 'Удостоверение о повышении квалификации') ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="course-item-right">
                                    <div class="course-item-pricing">
                                        <div class="course-item-price-info">
                                            <div class="course-item-price-label">Цена зависит от объема курса</div>
                                            <div class="course-item-price-main">
                                                <span class="course-item-price-value"><?= number_format($course['price'], 0, ',', ' ') ?> руб.</span>
                                                <span class="course-item-price-note">за весь курс</span>
                                            </div>
                                            <?php if (!empty($course['discount']) && $course['discount'] > 0): ?>
                                                <div class="course-item-discount">-<?= $course['discount'] ?>%</div>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($course['lessons_count'])): ?>
                                        <div class="course-item-hours"><?= $course['lessons_count'] ?> ч.</div>
                                        <?php endif; ?>
                                    </div>
                                    <button class="btn btn-primary course-item-btn" onclick="openModal('loginModal')">Оставить заявку</button>
                                    <a href="<?= BASE_URL ?>/pages/course.php?id=<?= $course['id'] ?>" class="course-item-details-link">Подробнее о программе</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
