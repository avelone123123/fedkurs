    </main>

    <!-- Футер сайта -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>О компании</h3>
                    <ul>
                        <li><a href="<?= BASE_URL ?>/pages/about.php">О нас</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/about.php#licenses">Лицензия</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/about.php#documents">Документы</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/about.php#platform">Образовательная платформа</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Обучение</h3>
                    <ul>
                        <li><a href="<?= BASE_URL ?>/pages/courses.php?type=pp">Профессиональная переподготовка</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/courses.php?type=pk">Повышение квалификации</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/courses.php">Все курсы</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Информация</h3>
                    <ul>
                        <li><a href="<?= BASE_URL ?>/pages/faq.php">FAQ</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/contacts.php">Контакты</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/about.php#payment">Способы оплаты</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/about.php#delivery">Доставка документов</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Контакты</h3>
                    <ul>
                        <li><strong>Телефон:</strong></li>
                        <li><a href="tel:88003017865">8 (800) 301-78-65</a></li>
                        <li><strong>Email:</strong></li>
                        <li><a href="mailto:info@fedkurs.ru">info@fedkurs.ru</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="footer-copyright">
                    <p>&copy; 2024 Федкурс. Все права защищены.</p>
                    <p>Лицензия на образовательную деятельность № 1234567890</p>
                </div>
                <div class="footer-docs">
                    <a href="#">Политика конфиденциальности</a>
                    <a href="#">Пользовательское соглашение</a>
                    <a href="#">Договор оферты</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="<?= BASE_URL ?>/assets/js/script.js?v=<?= time() ?>"></script>
</body>
</html>
