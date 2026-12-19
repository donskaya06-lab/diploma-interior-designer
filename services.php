<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="img/icon.png">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            font-family: "Playfair Display", serif;
            background-color: #cecece;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #6c6d7489;
            position: fixed;
            top: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            z-index: 1000;
            flex-wrap: wrap;
            transition: transform 0.3s ease;
        }

        .logo {
            display: flex;
            align-items: center;
            color: #262e36;
        }

        .logo img {
            max-height: 50px;
            margin-right: 10px;
        }

        .logo h1 {
            margin: 0;
            font-size: 1.5rem;
        }

        nav {
            display: flex;
            align-items: center;
            color: #262e36;
            font-size: 18px;
            flex-wrap: wrap;
            gap: 10px;
        }

        nav a {
            text-decoration: none;
            color: #262e36c7;
            margin: 0 8px;
            font-weight: 600;
            padding: 8px 12px;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        nav a:hover {
            color: #090f15;
            font-weight: bold;
            border-radius: 50px;
            box-shadow: 0 0 5px #6c6d74, 0 0 15px #6c6d74;
        }

        .container {
            max-width: 1200px;
            margin: 150px auto 40px;
            padding: 0 30px;
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card {
            background-color: #262e36;
            color: #cecece;
            padding: 40px;
            border-radius: 8px;
            width: 350px;
            min-height: 400px;
            display: flex;
            flex-direction: column;
            transition: transform 0.5s ease;
        }

        .card:hover {
            transform: translateY(-8px);
        }

        .card-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 30px;
            line-height: 1.3;
        }

        .card-list {
            list-style: none;
            margin-bottom: auto;
            padding: 0;
        }

        .card-list li {
            padding: 10px 0;
            color: #cecece;
            line-height: 1.5;
        }

        .card-list li:before {
            content: attr(data-number) ". ";
            color: #cecece;
        }

        .more-link {
            color: #cecece;
            text-decoration: none;
            font-weight: bold;
            margin-top: 30px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .more-link:hover {
            opacity: 0.8;
        }

        .more-link:after {
            content: "→";
        }

        /* Модальное окно */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(108, 109, 116, 0.9);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background-color: #262e36;
            color: #cecece;
            max-width: 700px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            padding: 40px;
            border-radius: 8px;
            position: relative;
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 30px;
            cursor: pointer;
            color: #cecece;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s;
        }

        .modal-close:hover {
            transform: rotate(90deg);
        }

        .modal-title {
            font-size: 28px;
            margin-bottom: 30px;
            padding-right: 40px;
        }

        .modal-section {
            margin-bottom: 30px;
        }

        .modal-section-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #cecece;
        }

        .modal-list {
            list-style: none;
            padding: 0;
        }

        .modal-list li {
            padding: 8px 0 8px 30px;
            color: #cecece;
            line-height: 1.6;
            position: relative;
        }

        .modal-list li:before {
            content: attr(data-number) ".";
            position: absolute;
            left: 0;
            color: #cecece;
        }

        .price-block {
            background-color: #6c6d7438;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
        }

        .price-item {
            padding: 10px 0;
            color: #cecece;
        }

        .faq-section {
            padding: 60px 20px;
            background: #cecece;
        }

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-container h2 {
            text-align: center;
            color: #262e36;
            margin-bottom: 40px;
            font-size: 36px;
        }

        .faq-grid {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .faq-item {
            background: #262e36;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .faq-question {
            width: 100%;
            padding: 20px 25px;
            background: none;
            border: none;
            text-align: left;
            color: #cecece;
            font-size: 18px;
            font-weight: 600;
            font-family: "Playfair Display", serif;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.3s;
        }

        .faq-question:hover {
            background: #3a424a;
        }

        .faq-question i {
            transition: transform 0.3s;
            color: #6c6d74;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            background: #1e242b;
        }

        .faq-answer p {
            padding: 0 25px 20px;
            margin: 0;
            color: #cecece;
            line-height: 1.6;
            font-size: 16px;
        }

        .faq-item.active .faq-answer {
            max-height: 500px;
            transition: max-height 0.4s ease-in;
        }

        .footer {
            background: linear-gradient(135deg, #262e36df, #6c6d74ab);
            color: #d3d1ce;
            font-size: 15px;
            margin-top: 50px;
        }

        .footer-container {
            max-width: 1500px;
            margin: 0 auto;
            padding: 3%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .footer-section h3 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            position: relative;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -0.5rem;
            width: 50px;
            height: 2px;
            background: #262e369f;
        }

        .footer-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-nav li {
            margin-bottom: 0.5rem;
        }

        .footer-nav a,
        .footer-contact a,
        .footer-social a {
            color: #fff;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .footer-nav a:hover,
        .footer-contact a:hover {
            opacity: 0.7;
        }

        .footer-contact p {
            margin-bottom: 0.5rem;
            color: #000000;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .contact-form input,
        .contact-form textarea,
        .contact-form button {
            padding: 0.7rem;
            border: none;
            border-radius: 4px;
            font-size: 0.9rem;
            background: #d3d1ce;
        }

        .footer-bottom {
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding: 15px;
            font-size: 15px;
        }

        .footer-bottom p {
            color: rgba(255, 255, 255, 0.7);
            margin: 0;
        }

        .footer-social {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .footer-social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            font-size: 24px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .footer-social a i {
            transition: transform 0.5s ease;
        }

        .footer-social a:hover i {
            transform: scale(1.2);
        }

        .footer-social a[href*="vk.com"] {
            background: linear-gradient(135deg, #4c75a8, #5d82b3);
        }

        .footer-social a[href*="vk.com"]:hover {
            background: linear-gradient(135deg, #3a5d8a, #4a6a9e);
            box-shadow: 0 0 15px rgba(76, 117, 168, 0.6);
        }

        .footer-social a[href*="ok.ru"] {
            background: linear-gradient(135deg, #ee8208, #f7a32e);
        }

        .footer-social a[href*="ok.ru"]:hover {
            background: linear-gradient(135deg, #d46a00, #e88a1a);
            box-shadow: 0 0 15px rgba(238, 130, 8, 0.6);
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            outline: 2px solid #262e36;
        }

        .contact-form button:hover {
            background: #6c6d74bb;
            cursor: pointer;
        }

        /* АДАПТИВНОСТЬ */
        @media (max-width: 768px) {
            header {
                padding: 10px 15px;
                flex-direction: column;
                gap: 10px;
                height: auto;
            }

            .logo h1 {
                font-size: 1.2rem;
            }

            .logo img {
                max-height: 40px;
            }

            nav {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 5px;
            }

            nav a {
                padding: 5px 10px;
                font-size: 0.9rem;
                margin: 0;
            }

            .container {
                margin-top: 130px;
                padding: 0 15px;
            }

            .card {
                width: 100%;
                padding: 30px 20px;
            }

            .card-title {
                font-size: 20px;
            }

            .modal-content {
                padding: 30px 20px;
            }

            .modal-title {
                font-size: 24px;
            }

            .faq-section {
                padding: 40px 15px;
            }

            .faq-container h2 {
                font-size: 28px;
                margin-bottom: 30px;
            }

            .faq-question {
                font-size: 16px;
                padding: 18px 20px;
            }

            .faq-answer p {
                padding: 0 20px 18px;
                font-size: 15px;
            }

            .footer-container {
                grid-template-columns: 1fr;
                text-align: center;
                padding: 5%;
            }

            .footer-social {
                justify-content: center;
            }

            .footer-section h3::after {
                left: 50%;
                transform: translateX(-50%);
            }
        }

        @media (max-width: 480px) {
            .container {
                margin-top: 140px;
            }

            .card {
                padding: 25px 15px;
            }

            .card-title {
                font-size: 18px;
                margin-bottom: 20px;
            }

            .modal-content {
                padding: 25px 15px;
            }

            .modal-title {
                font-size: 20px;
            }

            .faq-container h2 {
                font-size: 24px;
            }

            .faq-question {
                font-size: 15px;
                padding: 15px;
            }

            .faq-answer p {
                padding: 0 15px 15px;
                font-size: 14px;
            }
        }
    </style>
    <title>Услуги - ЛинияСтиля</title>
</head>

<body>
    <header>
        <div class="logo">
            <img src="img/logo.png" alt="logo">
            <h1>ЛинияСтиля</h1>
        </div>
        <nav>
            <a href="main.php">О нас</a>
            <a href="services.php">Услуги</a>
            <a href="portfolio.php">Портфолио</a>
            <a href="auto.php">Вход</a>
        </nav>
    </header>

    <div class="container">
        <!-- Карточка 1 -->
        <div class="card">
            <div class="card-title">ДИЗАЙН-ПРОЕКТ ИНТЕРЬЕРА</div>
            <ul class="card-list">
                <li data-number="1">Планировочное решение</li>
                <li data-number="2">3-D визуализации</li>
                <li data-number="3">Подбор материалов</li>
                <li data-number="4">Строительные чертежи</li>
            </ul>
            <a class="more-link" onclick="openModal('modal1')">Подробнее</a>
        </div>

        <!-- Карточка 2 -->
        <div class="card">
            <div class="card-title">АВТОРСКИЙ НАДЗОР</div>
            <ul class="card-list">
                <li data-number="">Авторский надзор и коммуникация со строителями</li>
            </ul>
            <div class="price-block" style="margin-top: auto; margin-bottom: 20px;">
                <div class="price-item">до 50 м² 300 ₽ за м²</div>
                <div class="price-item">до 100 м² 250 ₽ за м²</div>
                <div class="price-item">до 150 м² 200 ₽ за м²</div>
                <div class="price-item">свыше 150 м² цена устанавливается в индивидуальном порядке</div>
            </div>
            <a class="more-link" onclick="openModal('modal2')">Подробнее</a>
        </div>

        <!-- Карточка 3 -->
        <div class="card">
            <div class="card-title">КОМПЛЕКТАЦИЯ</div>
            <ul class="card-list">
                <li data-number="">Поиск, закупка и организация доставки отделочных материалов</li>
            </ul>
            <div style="margin-top: auto; margin-bottom: 20px; color: #ccc;">
                Стоимость 10% от цены материалов
            </div>
            <a class="more-link" onclick="openModal('modal3')">Подробнее</a>
        </div>
    </div>

    <!-- Модальное окно 1 -->
    <div id="modal1" class="modal" onclick="closeModal(event, 'modal1')">
        <div class="modal-content" onclick="event.stopPropagation()">
            <span class="modal-close" onclick="closeModalBtn('modal1')">&times;</span>
            <h2 class="modal-title">ДИЗАЙН-ПРОЕКТ ИНТЕРЬЕРА</h2>

            <div class="modal-section">
                <div class="modal-section-title">ЭТАПЫ РАБОТЫ:</div>
                <ul class="modal-list">
                    <li data-number="1">Выезд на объект. Обмер и фотофиксация</li>
                    <li data-number="2">Обмерный план с привязкой существующих инженерных коммуникаций</li>
                    <li data-number="3">Варианты планировочных решений с расстановкой мебели и сантехнического оборудования (2-3 варианта)</li>
                    <li data-number="4">Визуализации всех помещений</li>
                </ul>
            </div>

            <div class="modal-section">
                <div class="modal-section-title">РАЗРАБОТКА РАБОЧЕЙ ДОКУМЕНТАЦИИ:</div>
                <ul class="modal-list">
                    <li data-number="1">Обмерный план</li>
                    <li data-number="2">План демонтажа стен и перегородок</li>
                    <li data-number="3">План возводимых перегородок</li>
                    <li data-number="4">План расстановки мебели</li>
                    <li data-number="5">Схема расположения кондиционеров. Схема вентиляции</li>
                    <li data-number="6">План привязки сантехники</li>
                    <li data-number="7">План конструкции потолков</li>
                    <li data-number="8">План расположения розеток</li>
                    <li data-number="9">План расположения осветительных приборов</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Модальное окно 2 -->
    <div id="modal2" class="modal" onclick="closeModal(event, 'modal2')">
        <div class="modal-content" onclick="event.stopPropagation()">
            <span class="modal-close" onclick="closeModalBtn('modal2')">&times;</span>
            <h2 class="modal-title">АВТОРСКИЙ НАДЗОР</h2>

            <div class="modal-section">
                <p style="color: #ccc; line-height: 1.6; margin-bottom: 20px;">
                    Авторский надзор — это контроль за соответствием строительных работ дизайн-проекту.
                    Мы обеспечиваем качественную коммуникацию со строителями и подрядчиками.
                </p>

                <div class="modal-section-title">ЧТО ВКЛЮЧЕНО:</div>
                <ul class="modal-list">
                    <li data-number="1">Регулярные выезды на объект</li>
                    <li data-number="2">Контроль соответствия работ дизайн-проекту</li>
                    <li data-number="3">Консультации строителей по чертежам</li>
                    <li data-number="4">Корректировка рабочей документации при необходимости</li>
                    <li data-number="5">Помощь в решении технических вопросов</li>
                    <li data-number="6">Приемка выполненных работ</li>
                </ul>
            </div>

            <div class="price-block">
                <div class="modal-section-title" style="margin-bottom: 10px;">СТОИМОСТЬ:</div>
                <div class="price-item">до 50 м² — 300 ₽ за м²</div>
                <div class="price-item">до 100 м² — 250 ₽ за м²</div>
                <div class="price-item">до 150 м² — 200 ₽ за м²</div>
                <div class="price-item">свыше 150 м² — цена устанавливается в индивидуальном порядке</div>
            </div>
        </div>
    </div>

    <!-- Модальное окно 3 -->
    <div id="modal3" class="modal" onclick="closeModal(event, 'modal3')">
        <div class="modal-content" onclick="event.stopPropagation()">
            <span class="modal-close" onclick="closeModalBtn('modal3')">&times;</span>
            <h2 class="modal-title">КОМПЛЕКТАЦИЯ</h2>

            <div class="modal-section">
                <p style="color: #ccc; line-height: 1.6; margin-bottom: 20px;">
                    Полное сопровождение процесса закупки и доставки отделочных материалов,
                    мебели и декора.
                </p>

                <div class="modal-section-title">ЧТО МЫ ДЕЛАЕМ:</div>
                <ul class="modal-list">
                    <li data-number="1">Подбор отделочных материалов согласно дизайн-проекту</li>
                    <li data-number="2">Поиск лучших предложений от поставщиков</li>
                    <li data-number="3">Закупка всех необходимых материалов</li>
                    <li data-number="4">Организация доставки на объект</li>
                    <li data-number="5">Контроль качества материалов</li>
                    <li data-number="6">Координация сроков поставок</li>
                    <li data-number="7">Решение вопросов с браком и заменой</li>
                </ul>
            </div>

            <div class="price-block">
                <div class="modal-section-title" style="margin-bottom: 10px;">СТОИМОСТЬ:</div>
                <div class="price-item">10% от общей стоимости закупленных материалов</div>
            </div>
        </div>
    </div>

    <!-- FAQ -->
    <section class="faq-section">
        <div class="faq-container">
            <h2>❓ Часто задаваемые вопросы</h2>

            <div class="faq-grid">
                <!-- Вопрос 1 -->
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Сколько времени занимает разработка дизайн-проекта?</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        <p>Средний срок создания полного дизайн-проекта — от 3 до 6 недель, в зависимости от площади объекта и сложности задачи. Планировочное решение мы согласовываем за 3-5 дней.</p>
                    </div>
                </div>

                <!-- Вопрос 2 -->
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Работаете ли вы с объектами в других городах?</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        <p>Да, мы работаем по всей России и СНГ в формате онлайн-дизайна. Все этапы — от замера до авторского надзора — можно провести удалённо с помощью видеосвязи и подробных инструкций.</p>
                    </div>
                </div>

                <!-- Вопрос 3 -->
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Что входит в авторский надзор?</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        <p>Авторский надзор включает регулярные выезды на объект, контроль соответствия работ проекту, помощь в подборе материалов и решение вопросов со строительной бригадой. Это гарантия, что интерьер будет точь-в-точь как на визуализациях.</p>
                    </div>
                </div>

                <!-- Вопрос 4 -->
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Можно ли изменить проект в процессе ремонта?</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        <p>Да, но важно согласовывать изменения с дизайнером. Некоторые правки можно внести без ущерба для сроков, другие могут потребовать корректировки сметы. Мы всегда идём навстречу и ищем оптимальное решение.</p>
                    </div>
                </div>

                <!-- Вопрос 5 -->
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Как происходит оплата?</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        <p>Оплата производится поэтапно: 30% — после заключения договора, 30% — после утверждения 3D-визуализаций, 40% — перед сдачей рабочей документации. Возможна рассрочка на 2-3 месяца.</p>
                    </div>
                </div>

                <!-- Вопрос 6 -->
                <div class="faq-item">
                    <button class="faq-question">
                        <span>Предоставляете ли вы смету на материалы?</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        <p>Да, в состав проекта входит подробная ведомость с указанием всех материалов, мебели, сантехники и освещения с артикулами, ценами и ссылками на поставщиков.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- подвал сайта -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3>Навигация</h3>
                <ul class="footer-nav">
                    <li><a href="main.php">Главная</a></li>
                    <li><a href="services.php">Услуги</a></li>
                    <li><a href="portfolio.php">Портфолио</a></li>
                    <li><a href="#info">О нас</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Контакты</h3>
                <div class="footer-contact">
                    <p><a href="mailto:info@designstudio.ru">info@designstudio.ru</a></p>
                    <p><a href="tel:+74951234567">+7 (495) 123-45-67</a></p>
                    <p>г. Москва, ул. Дизайн-стрит, 10</p>
                </div>
            </div>

            <div class="footer-section">
                <h3>Мы в соцсетях</h3>
                <div class="footer-social">
                    <a href="https://vk.com/#" target="_blank" title="ВКонтакте"><i class="fab fa-vk"></i></a>
                    <a href="https://ok.ru/#" target="_blank" title="Одноклассники"><i class="fab fa-odnoklassniki"></i></a>
                    <!-- ИСПРАВЛЕНО: fa-square-odnoklassniki вместо fa-odnoklassniki-square -->
                    <a href="https://my.mail.ru/#" target="_blank" title="Мой Мир"><i class="fab fa-square-odnoklassniki"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h3>Обратная связь</h3>
                <form class="contact-form" action="consultation.php" method="POST">
                    <input type="text" name="name" placeholder="Ваше имя" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <textarea name="message" rows="3" placeholder="Ваш вопрос..." required></textarea>
                    <button type="submit">Отправить</button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 ЛинияСтиля. Все права защищены.</p>
        </div>
    </footer>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(event, modalId) {
            if (event.target === document.getElementById(modalId)) {
                document.getElementById(modalId).classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        }

        function closeModalBtn(modalId) {
            document.getElementById(modalId).classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Закрытие по клавише Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modals = document.querySelectorAll('.modal');
                modals.forEach(modal => {
                    modal.classList.remove('active');
                });
                document.body.style.overflow = 'auto';
            }
        });

        // Аккордеон для FAQ
        document.querySelectorAll('.faq-question').forEach(button => {
            button.addEventListener('click', () => {
                const item = button.parentElement;
                const answer = button.nextElementSibling;

                // Закрыть другие (опционально)
                document.querySelectorAll('.faq-item').forEach(other => {
                    if (other !== item && other.classList.contains('active')) {
                        other.classList.remove('active');
                    }
                });

                // Переключить текущий
                item.classList.toggle('active');
            });
        });

        // Скрытие шапки при скролле вниз
        let lastScroll = 0;
        const header = document.querySelector('header');
        window.addEventListener('scroll', () => {
            const currentScroll = window.scrollY;
            if (currentScroll > 100) {
                if (currentScroll > lastScroll) {
                    header.style.transform = 'translateY(-100%)';
                } else {
                    header.style.transform = 'translateY(0)';
                }
            }
            lastScroll = currentScroll;
        }, {
            passive: true
        });
    </script>
</body>

</html>