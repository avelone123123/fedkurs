<?php
/**
 * Страница FAQ (часто задаваемые вопросы)
 */
$page_title = 'FAQ - Федкурс';
include '../includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Часто задаваемые вопросы</h1>
        <p>Ответы на популярные вопросы о дистанционном обучении</p>
    </div>
</section>

<section class="faq-page-section">
    <div class="container">
        <div class="faq-categories">
            <button class="faq-category-btn active" onclick="filterFaq('all')">Все вопросы</button>
            <button class="faq-category-btn" onclick="filterFaq('education')">Об обучении</button>
            <button class="faq-category-btn" onclick="filterFaq('documents')">О документах</button>
            <button class="faq-category-btn" onclick="filterFaq('payment')">Об оплате</button>
        </div>

        <div class="faq-list-page">
            <!-- Вопросы об обучении -->
            <div class="faq-item" data-category="education">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Как проходит дистанционное обучение?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Обучение проходит на нашей онлайн-платформе. После регистрации и оплаты курса вы получаете доступ к учебным материалам: лекциям, видеоурокам, тестам и практическим заданиям. Вы можете учиться в любое удобное время и в своем темпе.</p>
                </div>
            </div>

            <div class="faq-item" data-category="education">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Сколько длится обучение?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Продолжительность обучения зависит от выбранной программы. Курсы повышения квалификации длятся от 2 до 6 месяцев, программы профессиональной переподготовки - от 6 до 12 месяцев. Точную информацию смотрите в описании конкретного курса.</p>
                </div>
            </div>

            <div class="faq-item" data-category="education">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Можно ли совмещать обучение с работой?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Да, дистанционный формат обучения специально разработан для работающих людей. Вы можете учиться в любое удобное время - вечером после работы, в выходные дни или в обеденный перерыв. Главное - выполнить программу и пройти итоговую аттестацию в установленные сроки.</p>
                </div>
            </div>

            <div class="faq-item" data-category="education">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Нужно ли приезжать для сдачи экзаменов?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Нет, все экзамены и тестирования проходят дистанционно на нашей платформе. Вам не нужно никуда приезжать - весь процесс обучения и аттестации происходит онлайн.</p>
                </div>
            </div>

            <!-- Вопросы о документах -->
            <div class="faq-item" data-category="documents">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Какие документы я получу после обучения?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>После успешного завершения программы профессиональной переподготовки вы получите диплом о профессиональной переподготовке установленного образца. После курсов повышения квалификации - удостоверение о повышении квалификации. Все документы имеют государственную лицензию и заносятся в федеральный реестр ФИС ФРДО.</p>
                </div>
            </div>

            <div class="faq-item" data-category="documents">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Признаются ли ваши документы при трудоустройстве?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Да, наши дипломы и удостоверения имеют юридическую силу на всей территории Российской Федерации. Они признаются работодателями, аттестационными комиссиями и государственными органами. Образовательная деятельность ведется на основании государственной лицензии.</p>
                </div>
            </div>

            <div class="faq-item" data-category="documents">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Как быстро я получу документ об образовании?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Документ оформляется в течение 10 рабочих дней после успешной сдачи итоговой аттестации. Затем мы отправляем его почтой России по указанному вами адресу. Срок доставки зависит от региона и составляет от 7 до 21 дня.</p>
                </div>
            </div>

            <div class="faq-item" data-category="documents">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Какие документы нужны для поступления?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Для зачисления на курс необходимо предоставить копии: паспорта (разворот с фото и пропиской) и диплома о среднем профессиональном или высшем образовании. Копии можно загрузить в электронном виде через личный кабинет.</p>
                </div>
            </div>

            <!-- Вопросы об оплате -->
            <div class="faq-item" data-category="payment">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Какие способы оплаты вы принимаете?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Мы принимаем оплату банковскими картами (Visa, MasterCard, МИР), банковским переводом, через электронные кошельки (ЮMoney, QIWI). Также доступна беспроцентная рассрочка на несколько месяцев.</p>
                </div>
            </div>

            <div class="faq-item" data-category="payment">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Можно ли оплатить обучение в рассрочку?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Да, мы предоставляем возможность оплаты в беспроцентную рассрочку на срок от 3 до 12 месяцев. Условия рассрочки уточняйте у наших менеджеров по телефону 8 (800) 301-78-65.</p>
                </div>
            </div>

            <div class="faq-item" data-category="payment">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Можно ли вернуть деньги, если я передумал учиться?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Да, если вы не начали обучение, мы можем вернуть вам полную стоимость курса. Если обучение уже начато, возврат производится за вычетом стоимости пройденных занятий. Подробности в договоре-оферте.</p>
                </div>
            </div>

            <div class="faq-item" data-category="payment">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Выдаете ли вы чеки об оплате?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Да, после оплаты вы получаете электронный чек на указанный email. Также мы можем выдать справку об оплате образовательных услуг для налогового вычета.</p>
                </div>
            </div>

            <!-- Общие вопросы -->
            <div class="faq-item" data-category="all">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Есть ли у вас скидки?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Да, мы регулярно проводим акции и предоставляем скидки. Скидки действуют для групповых заявок, для повторного обучения, а также в рамках специальных акций. Следите за новостями на сайте и в наших социальных сетях.</p>
                </div>
            </div>

            <div class="faq-item" data-category="all">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Можно ли получить консультацию перед покупкой курса?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Конечно! Наши специалисты помогут вам выбрать подходящую программу обучения, расскажут о процессе обучения и ответят на все ваши вопросы. Позвоните нам по телефону 8 (800) 301-78-65 или напишите на info@fedkurs.ru.</p>
                </div>
            </div>

            <div class="faq-item" data-category="all">
                <button class="faq-question" onclick="toggleFaq(this)">
                    <span>Что делать, если у меня возникли технические проблемы с платформой?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-answer">
                    <p>Обратитесь в нашу службу технической поддержки через личный кабинет, по email или телефону. Мы оперативно решим любые технические вопросы и поможем продолжить обучение.</p>
                </div>
            </div>
        </div>

        <div class="faq-contact-block">
            <h3>Не нашли ответ на свой вопрос?</h3>
            <p>Свяжитесь с нами, и мы с радостью вам поможем</p>
            <div class="contact-buttons">
                <a href="tel:88003017865" class="btn btn-primary">Позвонить: 8 (800) 301-78-65</a>
                <a href="<?= BASE_URL ?>/pages/contacts.php" class="btn btn-outline">Написать нам</a>
            </div>
        </div>
    </div>
</section>

<script>
function filterFaq(category) {
    const items = document.querySelectorAll('.faq-item');
    const buttons = document.querySelectorAll('.faq-category-btn');
    
    // Обновляем активную кнопку
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Фильтруем элементы
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>

<?php include '../includes/footer.php'; ?>
