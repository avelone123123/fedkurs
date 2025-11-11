<?php
/**
 * Шапка сайта (header)
 */
require_once __DIR__ . '/../php/db.php';

// Определяем базовый URL проекта
define('BASE_URL', '/fedkurs');

// Получаем все категории для меню каталога
try {
    $stmt = $pdo->query("SELECT DISTINCT category FROM courses ORDER BY category");
    $header_categories = $stmt->fetchAll();
} catch (PDOException $e) {
    $header_categories = [];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Федкурс - курсы дополнительного профессионального образования' ?></title>
    <meta name="description" content="Федкурс - дистанционное обучение, профессиональная переподготовка и повышение квалификации">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/pages.css?v=<?= time() ?>">
</head>
<body>
    <!-- Модальное окно - Авторизация -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal('loginModal')">&times;</span>
            <h2>Вход</h2>
            <form action="<?= BASE_URL ?>/php/auth.php" method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">Войти</button>
                <p class="form-footer">
                    Нет аккаунта? <a href="#" onclick="switchModal('loginModal', 'registerModal')">Зарегистрироваться</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Модальное окно - Регистрация -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal('registerModal')">&times;</span>
            <h2>Регистрация</h2>
            <form action="<?= BASE_URL ?>/php/register.php" method="POST">
                <div class="form-group">
                    <label>Имя</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" required minlength="6">
                </div>
                <div class="form-group">
                    <label>Подтвердите пароль</label>
                    <input type="password" name="password_confirm" required minlength="6">
                </div>
                <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
                <p class="form-footer">
                    Уже есть аккаунт? <a href="#" onclick="switchModal('registerModal', 'loginModal')">Войти</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Уведомления -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="notification notification-success">
            <?= escape($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="notification notification-error">
            <?= escape($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Верхняя панель -->
    <div class="header-top-bar">
        <div class="container">
            <div class="header-top-content">
                <div class="header-top-links">
                    <a href="<?= BASE_URL ?>/pages/about.php">О нас</a>
                    <a href="<?= BASE_URL ?>/pages/contacts.php">Контакты</a>
                    <a href="<?= BASE_URL ?>/pages/faq.php">FAQ</a>
                </div>
                <div class="header-license">
                    Образовательная лицензия № Л035-01215-72/01091047
                </div>
            </div>
        </div>
    </div>

    <!-- Основная шапка -->
    <header class="header">
        <div class="container">
            <div class="header-main">
                <a href="<?= BASE_URL ?>/index.php" class="logo">
                    <img src="<?= BASE_URL ?>/assets/img/logo_small.svg" alt="Федкурс" class="logo-image">
                </a>
                
                <button class="catalog-btn" onclick="toggleCatalog()">
                    <svg width="18" height="16" viewBox="0 0 18 16" fill="none">
                        <rect width="11" height="1" fill="white"/>
                        <rect y="5" width="11" height="1" fill="white"/>
                        <rect y="10" width="11" height="1" fill="white"/>
                    </svg>
                    <span>Каталог</span>
                </button>

                <div class="header-search">
                    <input type="text" placeholder="Поиск по курсам..." id="headerSearch">
                    <button type="button">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M19.8178 18.9326L13.7651 12.8206C14.8932 11.4646 15.5732 9.71994 15.5732 7.81497C15.5732 3.49892 12.0869 0 7.78658 0C3.48621 0 0 3.49892 0 7.81497C0 12.131 3.48621 15.6299 7.78658 15.6299C9.74039 15.6299 11.5251 14.906 12.8924 13.7125L18.9366 19.8169C19.1799 20.061 19.5745 20.061 19.8178 19.8169C20.0607 19.5727 20.0607 19.177 19.8178 18.9326ZM7.78658 14.3899C4.16862 14.3899 1.23557 11.4461 1.23557 7.81497C1.23557 4.18382 4.16862 1.24008 7.78658 1.24008C11.4045 1.24008 14.3376 4.18382 14.3376 7.81497C14.3376 11.4461 11.4045 14.3899 7.78658 14.3899Z" fill="#666"/>
                        </svg>
                    </button>
                </div>

                <div class="header-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="<?= BASE_URL ?>/pages/cabinet.php" class="header-action" title="Личный кабинет">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z" fill="#222"/>
                                <path d="M12 14C7.58172 14 4 17.5817 4 22H20C20 17.5817 16.4183 14 12 14Z" fill="#222"/>
                            </svg>
                            <span class="header-action-text">Кабинет</span>
                        </a>
                        <a href="<?= BASE_URL ?>/php/logout.php" class="btn btn-primary btn-small">Выход</a>
                    <?php else: ?>
                        <button onclick="openModal('loginModal')" class="header-action">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z" fill="#222"/>
                                <path d="M12 14C7.58172 14 4 17.5817 4 22H20C20 17.5817 16.4183 14 12 14Z" fill="#222"/>
                            </svg>
                            <span class="header-action-text">Войти</span>
                        </button>
                    <?php endif; ?>
                </div>

                <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Меню каталога -->
    <div class="catalog-dropdown" id="catalogDropdown">
        <div class="catalog-overlay" onclick="closeCatalog()"></div>
        <div class="catalog-content">
            <div class="container">
                <div class="menu-catalog__wrapper">
                    <!-- Левая часть с кнопками табов -->
                    <div class="menu-catalog__left">
                        <div class="root-item menu-catalog__item active" data-tab="directions" onclick="switchCatalogTab('directions')">
                            Все направления
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M17.0306 12.531L9.53055 20.031C9.46087 20.1007 9.37815 20.156 9.2871 20.1937C9.19606 20.2314 9.09847 20.2508 8.99993 20.2508C8.90138 20.2508 8.8038 20.2314 8.71276 20.1937C8.62171 20.156 8.53899 20.1007 8.4693 20.031C8.39962 19.9614 8.34435 19.8786 8.30663 19.7876C8.26892 19.6965 8.24951 19.599 8.24951 19.5004C8.24951 19.4019 8.26892 19.3043 8.30663 19.2132C8.34435 19.1222 8.39962 19.0395 8.4693 18.9698L15.4396 12.0004L8.4693 5.03104C8.32857 4.89031 8.24951 4.69944 8.24951 4.50042C8.24951 4.30139 8.32857 4.11052 8.4693 3.96979C8.61003 3.82906 8.80091 3.75 8.99993 3.75C9.19895 3.75 9.38982 3.82906 9.53055 3.96979L17.0306 11.4698C17.1003 11.5394 17.1556 11.6222 17.1933 11.7132C17.2311 11.8043 17.2505 11.9019 17.2505 12.0004C17.2505 12.099 17.2311 12.1966 17.1933 12.2876C17.1556 12.3787 17.1003 12.4614 17.0306 12.531Z" fill="#666666"/>
                            </svg>
                        </div>
                        <div class="root-item menu-catalog__item" data-tab="pp" onclick="switchCatalogTab('pp')">
                            Профессиональная переподготовка
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M17.0306 12.531L9.53055 20.031C9.46087 20.1007 9.37815 20.156 9.2871 20.1937C9.19606 20.2314 9.09847 20.2508 8.99993 20.2508C8.90138 20.2508 8.8038 20.2314 8.71276 20.1937C8.62171 20.156 8.53899 20.1007 8.4693 20.031C8.39962 19.9614 8.34435 19.8786 8.30663 19.7876C8.26892 19.6965 8.24951 19.599 8.24951 19.5004C8.24951 19.4019 8.26892 19.3043 8.30663 19.2132C8.34435 19.1222 8.39962 19.0395 8.4693 18.9698L15.4396 12.0004L8.4693 5.03104C8.32857 4.89031 8.24951 4.69944 8.24951 4.50042C8.24951 4.30139 8.32857 4.11052 8.4693 3.96979C8.61003 3.82906 8.80091 3.75 8.99993 3.75C9.19895 3.75 9.38982 3.82906 9.53055 3.96979L17.0306 11.4698C17.1003 11.5394 17.1556 11.6222 17.1933 11.7132C17.2311 11.8043 17.2505 11.9019 17.2505 12.0004C17.2505 12.099 17.2311 12.1966 17.1933 12.2876C17.1556 12.3787 17.1003 12.4614 17.0306 12.531Z" fill="#666666"/>
                            </svg>
                        </div>
                        <div class="root-item menu-catalog__item" data-tab="pk" onclick="switchCatalogTab('pk')">
                            Повышение квалификации
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M17.0306 12.531L9.53055 20.031C9.46087 20.1007 9.37815 20.156 9.2871 20.1937C9.19606 20.2314 9.09847 20.2508 8.99993 20.2508C8.90138 20.2508 8.8038 20.2314 8.71276 20.1937C8.62171 20.156 8.53899 20.1007 8.4693 20.031C8.39962 19.9614 8.34435 19.8786 8.30663 19.7876C8.26892 19.6965 8.24951 19.599 8.24951 19.5004C8.24951 19.4019 8.26892 19.3043 8.30663 19.2132C8.34435 19.1222 8.39962 19.0395 8.4693 18.9698L15.4396 12.0004L8.4693 5.03104C8.32857 4.89031 8.24951 4.69944 8.24951 4.50042C8.24951 4.30139 8.32857 4.11052 8.4693 3.96979C8.61003 3.82906 8.80091 3.75 8.99993 3.75C9.19895 3.75 9.38982 3.82906 9.53055 3.96979L17.0306 11.4698C17.1003 11.5394 17.1556 11.6222 17.1933 11.7132C17.2311 11.8043 17.2505 11.9019 17.2505 12.0004C17.2505 12.099 17.2311 12.1966 17.1933 12.2876C17.1556 12.3787 17.1003 12.4614 17.0306 12.531Z" fill="#666666"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Персональные кнопки -->
                    <div class="menu-catalog__personal">
                        <a class="menu-catalog__personal--button" href="<?= BASE_URL ?>/pages/cart.php">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M21.5756 5.51906C21.5052 5.43481 21.4172 5.36705 21.3177 5.32056C21.2183 5.27407 21.1098 5.24998 21 5.25H5.87625L5.30625 2.11594C5.27485 1.94313 5.1838 1.78681 5.04897 1.67425C4.91414 1.56169 4.74408 1.50003 4.56844 1.5H2.25C2.05109 1.5 1.86032 1.57902 1.71967 1.71967C1.57902 1.86032 1.5 2.05109 1.5 2.25C1.5 2.44891 1.57902 2.63968 1.71967 2.78033C1.86032 2.92098 2.05109 3 2.25 3H3.9375L6.33375 16.1522C6.40434 16.5422 6.57671 16.9067 6.83344 17.2087C6.47911 17.5397 6.22336 17.9623 6.09455 18.4298C5.96575 18.8972 5.96892 19.3912 6.10371 19.8569C6.23851 20.3226 6.49966 20.7419 6.85821 21.0683C7.21676 21.3947 7.6587 21.6154 8.13502 21.7059C8.61134 21.7965 9.10344 21.7533 9.55673 21.5813C10.01 21.4092 10.4068 21.115 10.7031 20.7312C10.9994 20.3474 11.1836 19.889 11.2353 19.407C11.287 18.9249 11.2041 18.4379 10.9959 18H15.2541C15.0863 18.3513 14.9995 18.7357 15 19.125C15 19.6442 15.154 20.1517 15.4424 20.5834C15.7308 21.0151 16.1408 21.3515 16.6205 21.5502C17.1001 21.7489 17.6279 21.8008 18.1371 21.6996C18.6463 21.5983 19.114 21.3483 19.4812 20.9812C19.8483 20.614 20.0983 20.1463 20.1996 19.6371C20.3008 19.1279 20.2489 18.6001 20.0502 18.1205C19.8515 17.6408 19.5151 17.2308 19.0834 16.9424C18.6517 16.654 18.1442 16.5 17.625 16.5H8.54719C8.37155 16.5 8.20149 16.4383 8.06665 16.3257C7.93182 16.2132 7.84077 16.0569 7.80938 15.8841L7.51219 14.25H18.3872C18.9141 14.2499 19.4243 14.0649 19.8288 13.7272C20.2333 13.3896 20.5064 12.9206 20.6006 12.4022L21.7406 6.13406C21.7599 6.02572 21.7551 5.91447 21.7266 5.80818C21.6981 5.7019 21.6466 5.60319 21.5756 5.51906ZM9.75 19.125C9.75 19.3475 9.68402 19.565 9.5604 19.75C9.43679 19.935 9.26109 20.0792 9.05552 20.1644C8.84995 20.2495 8.62375 20.2718 8.40552 20.2284C8.18729 20.185 7.98684 20.0778 7.8295 19.9205C7.67217 19.7632 7.56502 19.5627 7.52162 19.3445C7.47821 19.1262 7.50049 18.9 7.58564 18.6945C7.67078 18.4889 7.81498 18.3132 7.99998 18.1896C8.18499 18.066 8.4025 18 8.625 18C8.92337 18 9.20952 18.1185 9.4205 18.3295C9.63147 18.5405 9.75 18.8266 9.75 19.125ZM18.75 19.125C18.75 19.3475 18.684 19.565 18.5604 19.75C18.4368 19.935 18.2611 20.0792 18.0555 20.1644C17.85 20.2495 17.6238 20.2718 17.4055 20.2284C17.1873 20.185 16.9868 20.0778 16.8295 19.9205C16.6722 19.7632 16.565 19.5627 16.5216 19.3445C16.4782 19.1262 16.5005 18.9 16.5856 18.6945C16.6708 18.4889 16.815 18.3132 17 18.1896C17.185 18.066 17.4025 18 17.625 18C17.9234 18 18.2095 18.1185 18.4205 18.3295C18.6315 18.5405 18.75 18.8266 18.75 19.125ZM19.125 12.1341C19.0935 12.3074 19.0021 12.464 18.8666 12.5766C18.7312 12.6893 18.5605 12.7506 18.3844 12.75H7.23938L6.14906 6.75H20.1009L19.125 12.1341Z" fill="#005BFF"/>
                            </svg>
                            <span class="menu-catalog__personal--button-text">Корзина</span>
                        </a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a class="menu-catalog__personal--button" href="<?= BASE_URL ?>/pages/cabinet.php">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z" fill="#222"/>
                                    <path d="M12 14C7.58172 14 4 17.5817 4 22H20C20 17.5817 16.4183 14 12 14Z" fill="#222"/>
                                </svg>
                                <span class="menu-catalog__personal--button-text">Кабинет</span>
                            </a>
                        <?php else: ?>
                            <button onclick="openModal('loginModal'); closeCatalog();" class="menu-catalog__personal--button">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z" fill="#222"/>
                                    <path d="M12 14C7.58172 14 4 17.5817 4 22H20C20 17.5817 16.4183 14 12 14Z" fill="#222"/>
                                </svg>
                                <span class="menu-catalog__personal--button-text">Войти</span>
                            </button>
                        <?php endif; ?>
                    </div>

                    <!-- Правая часть с табами -->
                    <div class="menu-catalog__right">
                        <!-- Таб: Все направления -->
                        <div class="menu-catalog__tab active" data-id="directions">
                            <a class="menu-catalog__tab--link" href="<?= BASE_URL ?>/pages/courses.php">Все направления</a>
                            <div class="menu-catalog__tab-content">
                                <?php 
                                $current_letter = '';
                                foreach ($header_categories as $cat):
                                    $first_letter = mb_substr($cat['category'], 0, 1, 'UTF-8');
                                    if ($first_letter !== $current_letter):
                                        if ($current_letter !== '') echo '</div>';
                                        $current_letter = $first_letter;
                                        echo '<div class="menu-catalog__char-block">';
                                        echo '<span class="menu-catalog__char">' . htmlspecialchars($first_letter) . '</span>';
                                    endif;
                                ?>
                                    <a href="<?= BASE_URL ?>/pages/courses.php?category=<?= urlencode($cat['category']) ?>" class="menu-catalog__tab-item">
                                        <?= escape($cat['category']) ?>
                                    </a>
                                <?php 
                                endforeach;
                                if ($current_letter !== '') echo '</div>';
                                ?>
                            </div>
                        </div>

                        <!-- Таб: Профессиональная переподготовка -->
                        <div class="menu-catalog__tab" data-id="pp">
                            <a class="menu-catalog__tab--link" href="<?= BASE_URL ?>/pages/courses.php?type=pp">Профессиональная переподготовка</a>
                            <div class="menu-catalog__tab-content">
                                <?php 
                                $current_letter = '';
                                foreach ($header_categories as $cat):
                                    $first_letter = mb_substr($cat['category'], 0, 1, 'UTF-8');
                                    if ($first_letter !== $current_letter):
                                        if ($current_letter !== '') echo '</div>';
                                        $current_letter = $first_letter;
                                        echo '<div class="menu-catalog__char-block">';
                                        echo '<span class="menu-catalog__char">' . htmlspecialchars($first_letter) . '</span>';
                                    endif;
                                ?>
                                    <a href="<?= BASE_URL ?>/pages/courses.php?category=<?= urlencode($cat['category']) ?>&type=pp" class="menu-catalog__tab-item">
                                        <?= escape($cat['category']) ?>
                                    </a>
                                <?php 
                                endforeach;
                                if ($current_letter !== '') echo '</div>';
                                ?>
                            </div>
                        </div>

                        <!-- Таб: Повышение квалификации -->
                        <div class="menu-catalog__tab" data-id="pk">
                            <a class="menu-catalog__tab--link" href="<?= BASE_URL ?>/pages/courses.php?type=pk">Повышение квалификации</a>
                            <div class="menu-catalog__tab-content">
                                <?php 
                                $current_letter = '';
                                foreach ($header_categories as $cat):
                                    $first_letter = mb_substr($cat['category'], 0, 1, 'UTF-8');
                                    if ($first_letter !== $current_letter):
                                        if ($current_letter !== '') echo '</div>';
                                        $current_letter = $first_letter;
                                        echo '<div class="menu-catalog__char-block">';
                                        echo '<span class="menu-catalog__char">' . htmlspecialchars($first_letter) . '</span>';
                                    endif;
                                ?>
                                    <a href="<?= BASE_URL ?>/pages/courses.php?category=<?= urlencode($cat['category']) ?>&type=pk" class="menu-catalog__tab-item">
                                        <?= escape($cat['category']) ?>
                                    </a>
                                <?php 
                                endforeach;
                                if ($current_letter !== '') echo '</div>';
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Мобильное меню -->
    <div id="mobileMenu" class="mobile-menu">
        <button class="mobile-menu-close" onclick="toggleMobileMenu()">&times;</button>
        <nav>
            <a href="<?= BASE_URL ?>/index.php">Главная</a>
            <a href="<?= BASE_URL ?>/pages/courses.php">Все курсы</a>
            <a href="<?= BASE_URL ?>/pages/about.php">О компании</a>
            <a href="<?= BASE_URL ?>/pages/contacts.php">Контакты</a>
            <a href="<?= BASE_URL ?>/pages/faq.php">FAQ</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= BASE_URL ?>/pages/cabinet.php">Личный кабинет</a>
                <a href="<?= BASE_URL ?>/php/logout.php">Выход</a>
            <?php else: ?>
                <a href="#" onclick="openModal('loginModal')">Войти</a>
                <a href="#" onclick="openModal('registerModal')">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>

    <main class="main-content">
