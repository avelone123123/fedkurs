<?php
/**
 * Страница контактов
 */
$page_title = 'Контакты - Федкурс';
include '../includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Контакты</h1>
        <p>Свяжитесь с нами удобным для вас способом</p>
    </div>
</section>

<section class="contacts-section">
    <div class="container">
        <div class="contacts-layout">
            <!-- Контактная информация -->
            <div class="contacts-info">
                <div class="contact-card">
                    <div class="contact-icon">📞</div>
                    <div class="contact-content">
                        <h3>Телефон</h3>
                        <p><a href="tel:88003017865">8 (800) 301-78-65</a></p>
                        <span>Бесплатный звонок по России</span>
                    </div>
                </div>

                <div class="contact-card">
                    <div class="contact-icon">📧</div>
                    <div class="contact-content">
                        <h3>Email</h3>
                        <p><a href="mailto:info@fedkurs.ru">info@fedkurs.ru</a></p>
                        <span>Ответим в течение 24 часов</span>
                    </div>
                </div>

                <div class="contact-card">
                    <div class="contact-icon">📍</div>
                    <div class="contact-content">
                        <h3>Адрес</h3>
                        <p>г. Москва, ул. Тверская, д. 1</p>
                        <span>Офис работает с 9:00 до 18:00</span>
                    </div>
                </div>

                <div class="contact-card">
                    <div class="contact-icon">⏰</div>
                    <div class="contact-content">
                        <h3>Режим работы</h3>
                        <p>Пн-Пт: 9:00 - 18:00</p>
                        <p>Сб-Вс: выходной</p>
                    </div>
                </div>

                <div class="social-links">
                    <h3>Мы в социальных сетях</h3>
                    <div class="social-icons">
                        <a href="#" class="social-icon" title="ВКонтакте">VK</a>
                        <a href="#" class="social-icon" title="Telegram">TG</a>
                        <a href="#" class="social-icon" title="WhatsApp">WA</a>
                        <a href="#" class="social-icon" title="Instagram">IG</a>
                    </div>
                </div>
            </div>

            <!-- Форма обратной связи -->
            <div class="contacts-form">
                <h2>Напишите нам</h2>
                <p>Заполните форму и мы свяжемся с вами в ближайшее время</p>
                
                <form class="contact-form">
                    <div class="form-group">
                        <label>Ваше имя</label>
                        <input type="text" name="name" required placeholder="Иван Иванов">
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required placeholder="ivan@example.com">
                    </div>

                    <div class="form-group">
                        <label>Телефон</label>
                        <input type="tel" name="phone" placeholder="+7 (999) 123-45-67">
                    </div>

                    <div class="form-group">
                        <label>Тема обращения</label>
                        <select name="subject">
                            <option value="">Выберите тему</option>
                            <option value="course">Вопрос о курсе</option>
                            <option value="payment">Вопрос об оплате</option>
                            <option value="documents">Вопрос о документах</option>
                            <option value="other">Другое</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Сообщение</label>
                        <textarea name="message" rows="5" required placeholder="Опишите ваш вопрос..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" required>
                            Согласен на обработку персональных данных
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-large">Отправить сообщение</button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="map-section">
    <div class="container">
        <h2 class="section-title">Как нас найти</h2>
        <div class="map-placeholder">
            <p>📍 г. Москва, ул. Тверская, д. 1</p>
            <p>Здесь может быть интерактивная карта (Яндекс.Карты или Google Maps)</p>
        </div>
    </div>
</section>

<section class="faq-preview-section">
    <div class="container">
        <h2 class="section-title">Часто задаваемые вопросы</h2>
        <p class="section-subtitle">Возможно, ваш вопрос уже есть в нашем FAQ</p>
        <a href="<?= BASE_URL ?>/pages/faq.php" class="btn btn-outline btn-large">Перейти к FAQ</a>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
