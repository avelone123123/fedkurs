<?php
/**
 * Главная страница сайта
 */
$page_title = 'Федкурс - курсы дополнительного профессионального образования';
include 'includes/header.php';

// Получаем активный курс дня
try {
    $stmt = $pdo->query("
        SELECT fc.*, c.* 
        FROM featured_course fc 
        JOIN courses c ON fc.course_id = c.id 
        WHERE fc.is_active = 1 AND fc.end_date > NOW() 
        ORDER BY fc.id DESC 
        LIMIT 1
    ");
    $featured_course = $stmt->fetch();
} catch (PDOException $e) {
    $featured_course = null;
}

// Получаем популярные курсы
try {
    $stmt = $pdo->query("SELECT * FROM courses ORDER BY id DESC LIMIT 8");
    $courses = $stmt->fetchAll();
} catch (PDOException $e) {
    $courses = [];
}

// Получаем категории курсов
try {
    $stmt = $pdo->query("SELECT DISTINCT category FROM courses ORDER BY category");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    $categories = [];
}
?>

<!-- Главный баннер -->
<section class="hero-section-main">
    <div class="container">
        <div class="hero-wrapper">
            <div class="hero-content-main">
                <h1 class="hero-title-main">Федкурс - курсы дополнительного профессионального образования</h1>
                <p class="hero-subtitle-main">Организуем дистанционные курсы ДПО по программам переподготовки и повышения квалификации. Обеспечиваем законность обучения и легитимность образовательных документов.</p>
                <p class="hero-license">Государственная лицензия на образовательную деятельность № Л035-01215-72/01091047 от 13.03.2024 г.</p>
            </div>
            <div class="hero-courses">
                <a href="<?= BASE_URL ?>/pages/courses.php?type=pp" class="hero-course-card">
                    <h3>Курсы профессиональной переподготовки (905)</h3>
                    <p>567 человек обучаются прямо сейчас</p>
                </a>
                <a href="<?= BASE_URL ?>/pages/courses.php?type=pk" class="hero-course-card">
                    <h3>Курсы повышения квалификации (684)</h3>
                    <p>887 человек обучаются прямо сейчас</p>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Преимущества -->
<section class="benefits-section">
    <div class="container">
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <rect width="32" height="32" rx="8" fill="#005BFF" opacity="0.1"/>
                        <path d="M16 8L20 12H12L16 8Z" fill="#005BFF"/>
                        <rect x="10" y="13" width="12" height="10" rx="1" fill="#005BFF"/>
                    </svg>
                </div>
                <h3>Дистанционное обучение</h3>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <rect width="32" height="32" rx="8" fill="#005BFF" opacity="0.1"/>
                        <path d="M10 16L14 20L22 12" stroke="#005BFF" stroke-width="2"/>
                    </svg>
                </div>
                <h3>Документы вносятся в ФИС ФРДО</h3>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <rect width="32" height="32" rx="8" fill="#005BFF" opacity="0.1"/>
                        <circle cx="16" cy="16" r="6" stroke="#005BFF" stroke-width="2"/>
                    </svg>
                </div>
                <h3>Бессрочный доступ к учебным материалам</h3>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <rect width="32" height="32" rx="8" fill="#005BFF" opacity="0.1"/>
                        <rect x="10" y="10" width="12" height="12" rx="1" stroke="#005BFF" stroke-width="2"/>
                    </svg>
                </div>
                <h3>Официальные документы об образовании</h3>
            </div>
        </div>
    </div>
</section>

<!-- Курс дня -->
<?php if ($featured_course): ?>
<section class="featured-course-section">
    <div class="container">
        <div class="featured-course-wrapper">
            <div class="featured-course-image">
                <svg width="200" height="200" viewBox="0 0 200 200" fill="none">
                    <rect width="200" height="200" fill="#2C3E50" rx="16"/>
                    <circle cx="100" cy="80" r="40" fill="#FF6B9D" opacity="0.3"/>
                    <rect x="70" y="60" width="60" height="80" rx="8" fill="#9B59B6"/>
                    <rect x="80" y="70" width="40" height="10" rx="2" fill="white" opacity="0.5"/>
                    <rect x="80" y="85" width="40" height="10" rx="2" fill="white" opacity="0.5"/>
                    <circle cx="140" cy="120" r="25" fill="#3498DB" opacity="0.4"/>
                    <rect x="50" y="130" width="30" height="30" rx="4" fill="#E74C3C" opacity="0.6"/>
                </svg>
                <div class="discount-badge">
                    <div class="discount-text"><?= escape($featured_course['discount_text']) ?></div>
                    <div class="discount-dates">с <?= date('d.m', strtotime('now')) ?> по <?= date('d.m', strtotime($featured_course['end_date'])) ?></div>
                </div>
            </div>
            <div class="featured-course-content">
                <div class="featured-course-category"><?= escape($featured_course['category']) ?></div>
                <h2 class="featured-course-title">Курс дня</h2>
                <div class="featured-course-rating">
                    <span class="rating-stars">5,0 ★</span>
                    <span class="rating-timer">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <circle cx="8" cy="8" r="7" stroke="#005BFF" stroke-width="1.5"/>
                            <path d="M8 4V8L11 10" stroke="#005BFF" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        <span id="countdown-timer" data-end="<?= $featured_course['end_date'] ?>"></span>
                    </span>
                </div>
                <div class="featured-course-price">
                    <span class="old-price"><?= number_format($featured_course['price'], 0, ',', ' ') ?> руб.</span>
                    <span class="new-price">от <?= number_format($featured_course['price'] * (1 - $featured_course['discount_percent'] / 100), 0, ',', ' ') ?> руб.</span>
                </div>
                <a href="<?= BASE_URL ?>/pages/course.php?id=<?= $featured_course['course_id'] ?>" class="btn btn-primary btn-lg">
                    <img src="<?= BASE_URL ?>/assets/img/cart.svg" alt="Cart" width="24" height="24">
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Направления обучения -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Направления обучения</h2>
        <div class="categories-grid">
            <?php foreach ($categories as $category): ?>
                <a href="<?= BASE_URL ?>/pages/courses.php?category=<?= urlencode($category['category']) ?>" class="category-card">
                    <div class="category-title"><?= escape($category['category']) ?></div>
                    <div class="category-link">
                        Подробнее 
                        <svg width="21" height="22" viewBox="0 0 21 22" fill="none">
                            <path d="M13.5 5.5L19 11L13.5 16.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2 11H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="section-footer">
            <a href="<?= BASE_URL ?>/pages/courses.php" class="btn btn-outline">Смотреть все направления</a>
        </div>
    </div>
</section>

<!-- Популярные курсы -->
<section class="courses-section">
    <div class="container">
        <h2 class="section-title">Популярные курсы</h2>
        <div class="courses-grid">
            <?php foreach ($courses as $course): ?>
                <div class="course-card">
                    <div class="course-content">
                        <div class="course-category"><?= escape($course['category']) ?></div>
                        <h3 class="course-title"><?= escape($course['title']) ?></h3>
                        <p class="course-description"><?= escape($course['description']) ?></p>
                        <div class="course-meta">
                            <span class="course-duration">⏱ <?= escape($course['duration']) ?></span>
                            <span class="course-lessons">📖 <?= $course['lessons_count'] ?> уроков</span>
                        </div>
                        <div class="course-footer">
                            <div class="course-price"><?= number_format($course['price'], 0, ',', ' ') ?> ₽</div>
                            <a href="<?= BASE_URL ?>/pages/course.php?id=<?= $course['id'] ?>" class="btn btn-primary">Подробнее</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="section-footer">
            <a href="<?= BASE_URL ?>/pages/courses.php" class="btn btn-primary btn-large">Смотреть все курсы</a>
        </div>
    </div>
</section>

<!-- Преимущества -->
<section class="benefits-section">
    <div class="container">
        <h2 class="section-title">Выдаем легитимные дипломы и удостоверения</h2>
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-number">1</div>
                <h3>Документы признаются аттестационными комиссиями</h3>
                <p>Во всех регионах РФ. Лицензия на образовательную деятельность.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-number">2</div>
                <h3>1483 курса повышения квалификации</h3>
                <p>И профессиональной переподготовки по всем направлениям.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-number">3</div>
                <h3>Отправляем документы почтой</h3>
                <p>Сразу после завершения курса. Быстрая доставка по всей России.</p>
            </div>
        </div>
        <div class="benefits-actions">
            <a href="<?= BASE_URL ?>/pages/courses.php?type=pp" class="benefit-action-card">
                <h3>Пройти профессиональную переподготовку</h3>
                <p class="benefit-count">905 курсов</p>
                <span class="btn btn-primary">Выбрать курс</span>
            </a>
            <a href="<?= BASE_URL ?>/pages/courses.php?type=pk" class="benefit-action-card">
                <h3>Пройти курсы повышения квалификации</h3>
                <p class="benefit-count">684 курса</p>
                <span class="btn btn-primary">Выбрать курс</span>
            </a>
        </div>
    </div>
</section>

<!-- Как начать обучение -->
<section class="steps-section">
    <div class="container">
        <h2 class="section-title">Как начать обучение</h2>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Ознакомиться с платформой</h3>
                <p>Изучите возможности онлайн-платформы для дистанционного обучения</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Выбрать курс</h3>
                <p>Подберите программу профессиональной переподготовки или повышения квалификации</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Оформить заявку</h3>
                <p>Заполните онлайн-заявку на обучение и отправьте необходимые документы</p>
            </div>
            <div class="step-card">
                <div class="step-number">4</div>
                <h3>Отправить документы</h3>
                <p>Загрузите копии паспорта и имеющегося диплома об образовании</p>
            </div>
            <div class="step-card">
                <div class="step-number">5</div>
                <h3>Оплатить обучение</h3>
                <p>Выберите удобный способ оплаты выбранной программы ДПО</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="faq-section">
    <div class="container">
        <h2 class="section-title">Часто задаваемые вопросы</h2>
        <div class="faq-list">
            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Какие документы я получу после обучения?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>После успешного завершения программы профессиональной переподготовки вы получите диплом установленного образца. После курсов повышения квалификации - удостоверение о повышении квалификации.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Сколько длится обучение?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Продолжительность обучения зависит от выбранной программы и составляет от 2 до 10 месяцев. Вы можете обучаться в удобном для вас темпе.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Признаются ли ваши документы при трудоустройстве?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Да, наши дипломы и удостоверения имеют государственную лицензию и признаются работодателями и аттестационными комиссиями во всех регионах РФ.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Можно ли оплатить обучение в рассрочку?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Да, мы предоставляем возможность оплаты в рассрочку. Подробности уточняйте у наших менеджеров.</p>
                </div>
            </div>
        </div>
        <div class="section-footer">
            <a href="<?= BASE_URL ?>/pages/faq.php" class="btn btn-outline">Все вопросы и ответы</a>
        </div>
    </div>
</section>

<!-- Призыв к действию -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Начните обучение прямо сейчас</h2>
            <p>Более 10 000 человек уже получили дипломы и удостоверения</p>
            <div class="cta-buttons">
                <a href="<?= BASE_URL ?>/pages/courses.php" class="btn btn-primary btn-large">Выбрать курс</a>
                <a href="tel:88003017865" class="btn btn-outline btn-large">Позвонить нам</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
