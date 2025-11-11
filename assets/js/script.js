/**
 * Основной JavaScript файл для сайта Федкурс
 */

// ===== МОДАЛЬНЫЕ ОКНА =====
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

function switchModal(closeModalId, openModalId) {
    closeModal(closeModalId);
    setTimeout(() => {
        openModal(openModalId);
    }, 300);
}

// Закрытие модального окна при клике вне его
window.addEventListener('click', function(event) {
    if (event.target.classList.contains('modal')) {
        closeModal(event.target.id);
    }
});

// ===== ТАЙМЕР КУРСА ДНЯ =====
function initCountdownTimer() {
    const timerElement = document.getElementById('countdown-timer');
    if (!timerElement) return;
    
    const endDate = new Date(timerElement.getAttribute('data-end')).getTime();
    
    function updateTimer() {
        const now = new Date().getTime();
        const distance = endDate - now;
        
        if (distance < 0) {
            timerElement.textContent = 'Завершено';
            return;
        }
        
        const hours = Math.floor(distance / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        timerElement.textContent = `${hours} : ${minutes.toString().padStart(2, '0')} : ${seconds.toString().padStart(2, '0')}`;
    }
    
    updateTimer();
    setInterval(updateTimer, 1000);
}

// Инициализация таймера при загрузке
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCountdownTimer);
} else {
    initCountdownTimer();
}

// ===== КАТАЛОГ =====
function toggleCatalog() {
    const catalogDropdown = document.getElementById('catalogDropdown');
    if (!catalogDropdown) return;
    
    if (catalogDropdown.classList.contains('active')) {
        closeCatalog();
    } else {
        openCatalog();
    }
}

function openCatalog() {
    const catalogDropdown = document.getElementById('catalogDropdown');
    if (!catalogDropdown) return;
    
    catalogDropdown.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeCatalog() {
    const catalogDropdown = document.getElementById('catalogDropdown');
    if (!catalogDropdown) return;
    
    catalogDropdown.classList.remove('active');
    document.body.style.overflow = '';
}

// Переключение табов в каталоге
function switchCatalogTab(tabId) {
    // Убираем active со всех кнопок табов
    const tabButtons = document.querySelectorAll('.menu-catalog__item');
    tabButtons.forEach(btn => btn.classList.remove('active'));
    
    // Добавляем active на текущую кнопку
    const activeButton = document.querySelector(`.menu-catalog__item[data-tab="${tabId}"]`);
    if (activeButton) {
        activeButton.classList.add('active');
    }
    
    // Убираем active со всех табов
    const tabs = document.querySelectorAll('.menu-catalog__tab');
    tabs.forEach(tab => tab.classList.remove('active'));
    
    // Добавляем active на текущий таб
    const activeTab = document.querySelector(`.menu-catalog__tab[data-id="${tabId}"]`);
    if (activeTab) {
        activeTab.classList.add('active');
    }
}

// Закрытие по ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeCatalog();
    }
});

// ===== ПЕРЕКЛЮЧЕНИЕ ВИДА КУРСОВ (СПИСОК/СЕТКА) =====
function toggleCoursesView(viewType) {
    const coursesList = document.querySelector('.courses-list');
    const sortButtons = document.querySelectorAll('.sort-btn');
    
    if (!coursesList) return;
    
    // Убираем active со всех кнопок
    sortButtons.forEach(btn => btn.classList.remove('active'));
    
    if (viewType === 'list') {
        coursesList.classList.remove('grid-view');
        coursesList.classList.add('list-view');
        sortButtons[0].classList.add('active');
    } else if (viewType === 'grid') {
        coursesList.classList.remove('list-view');
        coursesList.classList.add('grid-view');
        sortButtons[1].classList.add('active');
    }
    
    // Сохраняем выбор в localStorage
    localStorage.setItem('coursesView', viewType);
}

// Восстанавливаем выбранный вид при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    const savedView = localStorage.getItem('coursesView') || 'list';
    const coursesList = document.querySelector('.courses-list');
    
    if (coursesList) {
        toggleCoursesView(savedView);
    }
});

// ===== ПОИСК =====
const searchInput = document.getElementById('headerSearch');
if (searchInput) {
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const searchQuery = this.value.trim();
            if (searchQuery) {
                window.location.href = BASE_URL + '/pages/courses.php?search=' + encodeURIComponent(searchQuery);
            }
        }
    });
}

// ===== МОБИЛЬНОЕ МЕНЮ =====
function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobileMenu');
    const menuBtn = document.querySelector('.mobile-menu-btn');
    
    if (mobileMenu) {
        mobileMenu.classList.toggle('active');
        if (menuBtn) {
            menuBtn.classList.toggle('active');
        }
        document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
    }
}

// ===== FAQ АККОРДЕОН =====
function toggleFaq(element) {
    const faqItem = element.closest('.faq-item');
    const allItems = document.querySelectorAll('.faq-item');
    
    // Закрываем все другие элементы
    allItems.forEach(item => {
        if (item !== faqItem && item.classList.contains('active')) {
            item.classList.remove('active');
        }
    });
    
    // Переключаем текущий элемент
    faqItem.classList.toggle('active');
}

// ===== АВТОМАТИЧЕСКОЕ СКРЫТИЕ УВЕДОМЛЕНИЙ =====
document.addEventListener('DOMContentLoaded', function() {
    const notifications = document.querySelectorAll('.notification');
    
    notifications.forEach(notification => {
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 5000);
    });
});

// Анимация исчезновения уведомлений
const style = document.createElement('style');
style.textContent = `
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// ===== ПЛАВНАЯ ПРОКРУТКА К ЯКОРЯМ =====
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href !== '#' && href.length > 1) {
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    });
});

// ===== ВАЛИДАЦИЯ ФОРМ =====
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Добавляем валидацию к формам
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const emailInputs = form.querySelectorAll('input[type="email"]');
            let isValid = true;
            
            emailInputs.forEach(input => {
                if (input.value && !validateEmail(input.value)) {
                    e.preventDefault();
                    alert('Пожалуйста, введите корректный email адрес');
                    input.focus();
                    isValid = false;
                }
            });
        });
    });
});

// ===== LAZY LOADING ДЛЯ ИЗОБРАЖЕНИЙ =====
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    observer.unobserve(img);
                }
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const lazyImages = document.querySelectorAll('img[data-src]');
        lazyImages.forEach(img => imageObserver.observe(img));
    });
}

// ===== ОБРАБОТКА ФОРМ С AJAX (опционально) =====
function submitFormAjax(formElement, successCallback) {
    const formData = new FormData(formElement);
    
    fetch(formElement.action, {
        method: formElement.method,
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (successCallback) {
            successCallback(data);
        }
    })
    .catch(error => {
        console.error('Ошибка:', error);
        alert('Произошла ошибка при отправке формы');
    });
}

// ===== ПРОГРЕСС БАР ДЛЯ ПРОКРУТКИ =====
function updateScrollProgress() {
    const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
    const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const scrolled = (winScroll / height) * 100;
    
    let progressBar = document.getElementById('scrollProgress');
    if (!progressBar) {
        progressBar = document.createElement('div');
        progressBar.id = 'scrollProgress';
        progressBar.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            z-index: 9999;
            transition: width 0.1s;
        `;
        document.body.appendChild(progressBar);
    }
    
    progressBar.style.width = scrolled + '%';
}

window.addEventListener('scroll', updateScrollProgress);

// ===== ОБРАБОТКА ОШИБОК ИЗОБРАЖЕНИЙ =====
document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        img.addEventListener('error', function() {
            if (!this.src.includes('course-placeholder.svg')) {
                this.src = '/assets/img/course-placeholder.svg';
            }
        });
    });
});

// ===== КНОПКА "НАВЕРХ" =====
const scrollTopBtn = document.createElement('button');
scrollTopBtn.innerHTML = '↑';
scrollTopBtn.className = 'scroll-top-btn';
scrollTopBtn.style.cssText = `
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background-color: #2563eb;
    color: white;
    border: none;
    font-size: 24px;
    cursor: pointer;
    display: none;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s;
    z-index: 1000;
`;

scrollTopBtn.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

scrollTopBtn.addEventListener('mouseenter', function() {
    this.style.transform = 'translateY(-5px)';
    this.style.boxShadow = '0 6px 12px rgba(0, 0, 0, 0.15)';
});

scrollTopBtn.addEventListener('mouseleave', function() {
    this.style.transform = 'translateY(0)';
    this.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.1)';
});

document.body.appendChild(scrollTopBtn);

window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
        scrollTopBtn.style.display = 'block';
    } else {
        scrollTopBtn.style.display = 'none';
    }
});

// ===== АНИМАЦИЯ ПОЯВЛЕНИЯ ЭЛЕМЕНТОВ ПРИ ПРОКРУТКЕ =====
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.addEventListener('DOMContentLoaded', () => {
    const animatedElements = document.querySelectorAll('.course-card, .category-card, .benefit-card, .step-card');
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s, transform 0.6s';
        observer.observe(el);
    });
});

console.log('Федкурс - сайт инициализирован');
