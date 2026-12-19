<?php
session_start();
$is_logged = isset($_SESSION['user_id']);
$user_role = $_SESSION['role'] ?? '';
$user_name = $_SESSION['name'] ?? '';
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="img/icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <title>ЛинияСтиля | Дизайн интерьера</title>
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
            color: #262e36;
            -webkit-text-size-adjust: 100%;
        }

        img,
        video,
        iframe {
            max-width: 100%;
            height: auto;
            display: block;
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

        .greeting {
            display: flex;
            flex-direction: column;
            text-align: center;
            justify-content: center;
            align-items: center;
            margin: 120px 20px 50px;
            font-size: 20px;
            color: #3e3e3f;
            gap: 30px;
        }

        @media (min-width: 768px) {
            .greeting {
                flex-direction: row;
                text-align: left;
                font-size: 25px;
                margin: 100px 50px;
            }
        }

        .btn {
            max-width: 600px;
            text-align: center;
        }

        .btn h2 {
            margin: 0 0 20px;
            line-height: 1.4;
        }

        .btn button {
            background-color: #d3d1ce50;
            display: inline-block;
            padding: 15px 30px;
            margin-top: 20px;
            color: #262e36c7;
            font-size: 22px;
            text-decoration: none;
            border-radius: 10px;
            position: relative;
            overflow: hidden;
            transition: 0.2s;
            border: 2px solid #6c6d7494;
            box-shadow: 0 0 10px #6c6d74, inset 0 0 10px #6c6d74;
            width: 100%;
            max-width: 300px;
            cursor: pointer;
            font-family: inherit;
        }

        .btn button:hover {
            background: #6c6d74;
            color: #d3d1ce;
            box-shadow: 0 0 20px #6c6d74, inset 0 0 20px #6c6d74;
            text-shadow: 0 0 10px #000;
        }

        .btn button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: 3s;
        }

        .btn button:hover::before {
            left: 100%;
        }

        .greeting img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .info {
            display: flex;
            flex-direction: column-reverse;
            padding: 30px;
            margin: 0 10px;
            color: #3e3e3f;
            border-top: 2px solid #6c6d74;
            border-bottom: 2px solid #6c6d74;
            gap: 20px;
        }

        @media (min-width: 768px) {
            .info {
                flex-direction: row;
                justify-content: flex-end;
                margin: 50px 40px;
                align-items: center;
            }
        }

        .photo-container {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 2s ease, transform 2s ease;
            max-width: 100%;
        }

        .photo-container img {
            max-width: 100%;
            height: auto;
            display: block;
            border-radius: 10px;
        }

        .photo-container.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .designer {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
            padding: 0 10px;
        }

        .card,
        .card_2,
        .card_3 {
            background-color: #262e36;
            color: #cecece;
            padding: 40px;
            border-radius: 8px;
            width: 500px;
            max-width: 100%;
            height: auto;
            min-height: 650px;
            display: flex;
            flex-direction: column;
            transition: transform 0.5s ease;
            margin: 0 auto;
        }

        .card .avatar,
        .card_2 .avatar,
        .card_3 .avatar {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .avatar img {
            border-radius: 10px;
            height: 300px;
            width: auto;
            max-width: 100%;
        }

        .card:hover,
        .card_2:hover,
        .card_3:hover {
            transform: translateY(-8px);
        }

        .card-title,
        .card_2-title,
        .card_3-title {
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            margin: 15px 0;
        }

        .card-list,
        .card_2-list,
        .card_3-list {
            list-style: none;
            margin-bottom: auto;
            padding: 0;
        }

        .card-list li,
        .card_2-list li,
        .card_3-list li {
            padding: 10px 0;
            color: #cecece;
            font-size: 20px;
            text-align: center;
        }

        .more-btn,
        .more-btn_2,
        .more-btn_3 {
            border-radius: 20px;
            padding: 10px;
            background-color: #cecece;
            color: #262e36;
            font-size: 17px;
            cursor: pointer;
            border: none;
            margin-top: 15px;
            transition: background 0.3s;
            font-family: inherit;
        }

        .more-btn:hover,
        .more-btn_2:hover,
        .more-btn_3:hover {
            background-color: #b8b6b3;
        }

        .extra-info,
        .extra-info_2,
        .extra-info_3 {
            background-color: #6c6d74;
            color: #cecece;
            display: none;
            text-align: center;
            margin: 10px 0 0;
            padding: 15px;
            font-size: 20px;
            border-radius: 10px;
            line-height: 1.5;
        }

        .portfolio-section {
            padding: 60px 20px;
            background-color: #cecece;
            border-top: 2px solid #6c6d74;
            border-bottom: 2px solid #6c6d74;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto 40px;
        }

        .portfolio-item {
            background: #dad6d6e4;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .portfolio-item:hover {
            transform: translateY(-5px);
        }

        .portfolio-img-wrapper {
            height: 250px;
            overflow: hidden;
        }

        .p-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .portfolio-item:hover .p-img {
            transform: scale(1.05);
        }

        .portfolio-content {
            padding: 20px;
            text-align: left;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .p-title {
            margin: 0 0 10px;
            color: #262e36;
            font-size: 20px;
            font-weight: bold;
        }

        .p-desc {
            margin: 0 0 15px;
            color: #555;
            font-size: 15px;
            flex-grow: 1;
        }

        .p-designer {
            color: #6c6d74;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: color 0.3s;
        }

        .p-designer:hover {
            color: #262e36;
            text-decoration: underline;
        }

        .show-more-btn {
            display: inline-block;
            padding: 15px 40px;
            background-color: #262e36;
            color: #cecece;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 18px;
            transition: all 0.3s ease;
            border: 2px solid #262e36;
        }

        .show-more-btn:hover {
            background-color: transparent;
            color: #262e36;
        }

        /* таймлайн секция */
        #explanation {
            margin: 10%;
            text-align: center;
        }

        .span h1 {
            color: #262e36;
            font-size: 40px;
        }

        .timeline {
            position: relative;
            padding: 20px 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 2px;
            background-color: #555;
            transform: translateX(-50%);
        }

        .stage {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 80px;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .stage.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .stage-content {
            width: 45%;
            padding: 20px;
        }

        .stage-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #262e36;
        }

        .stage-description {
            font-size: 20px;
            color: #6c6d74;
            line-height: 1.5;
        }

        .stage-number {
            position: absolute;
            left: 50%;
            width: 40px;
            height: 40px;
            background-color: #262e36;
            border: 2px solid #777;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            color: #ccc;
            transform: translateX(-50%);
            z-index: 1;
        }

        .stage:nth-child(odd) {
            flex-direction: row-reverse;
        }

        .stage:nth-child(odd) .stage-content {
            text-align: right;
        }

        .stage:nth-child(even) {
            flex-direction: row;
        }

        .stage:nth-child(even) .stage-content {
            text-align: left;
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

        @media (max-width: 768px) {
            header {
                padding: 10px 15px;
                height: auto;
                flex-direction: column;
                gap: 10px;
            }

            .logo h1 {
                font-size: 1.2rem;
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
            }

            .greeting {
                flex-direction: column;
                text-align: center;
                padding: 20px 15px;
            }

            .greeting h2 {
                font-size: 1.3rem;
                margin-bottom: 20px;
            }

            .greeting img {
                width: 100%;
                height: auto;
                border-radius: 10px;
            }

            #info,
            .designer,
            .portfolio-section,
            #explanation {
                padding: 30px 15px;
            }

            .info h2 {
                font-size: 1.1rem;
                line-height: 1.4;
            }

            .photo-container img {
                width: 100%;
                max-width: 300px;
                margin: 0 auto 20px;
            }

            .card,
            .card_2,
            .card_3 {
                width: 100%;
                margin-bottom: 20px;
                padding: 30px 20px;
            }

            .card-title,
            .card_2-title,
            .card_3-title {
                font-size: 24px;
            }

            .card-list li,
            .card_2-list li,
            .card_3-list li {
                font-size: 16px;
            }

            .more-btn,
            .more-btn_2,
            .more-btn_3 {
                font-size: 15px;
            }

            .extra-info,
            .extra-info_2,
            .extra-info_3 {
                font-size: 16px;
            }

            .portfolio-grid {
                grid-template-columns: 1fr !important;
                gap: 20px;
            }

            .p-img {
                width: 100% !important;
                height: auto !important;
            }

            .p-title {
                font-size: 18px;
            }

            .show-more-btn {
                width: 100%;
                text-align: center;
                box-sizing: border-box;
            }

            .timeline::before {
                left: 20px;
            }

            .stage {
                flex-direction: column !important;
                align-items: flex-start;
                margin-left: 40px;
            }

            .stage-content {
                width: 100%;
                text-align: left !important;
                padding-left: 20px;
                padding-right: 0;
            }

            .stage-number {
                left: 20px;
                transform: translateX(-50%);
            }

            .footer-container {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 30px;
                padding: 5%;
            }

            .footer-social {
                justify-content: center;
            }

            .footer-section h3::after {
                left: 50%;
                transform: translateX(-50%);
            }

            #explanation {
                margin: 5%;
            }

            .span h1 {
                font-size: 28px;
            }

            .stage-title {
                font-size: 1.2rem;
            }

            .stage-description {
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .greeting {
                margin-top: 100px;
            }

            .btn button {
                font-size: 18px;
                padding: 12px 20px;
            }

            .card,
            .card_2,
            .card_3 {
                padding: 25px 15px;
                min-height: auto;
            }

            .avatar img {
                height: 200px;
            }

            .card-title,
            .card_2-title,
            .card_3-title {
                font-size: 20px;
            }

            .span h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">
            <img src="img/logo.png" alt="logo">
            <h1>ЛинияСтиля</h1>
        </div>
        <nav>
            <a href="#info">О нас</a>
            <a href="services.php">Услуги</a>
            <a href="portfolio.php">Портфолио</a>
            <?php if ($is_logged): ?>
                <?php if ($user_role === 'designer'): ?>
                    <a href="php/designer_dashboard.php">Кабинет Дизайнера</a>
                <?php elseif ($user_role === 'user'): ?>
                    <a href="user.php">Личный кабинет</a>
                <?php endif; ?>
                <a href="php/logout.php">Выйти</a>
            <?php else: ?>
                <a href="auto.php">Вход</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="greeting">
        <div class="btn">
            <h2>Создаем уникальные интерьеры,<br> которые отражают ваш стиль и <br>делают ваш дом по-настоящему комфортным и красивым.</h2>
            <a href="consultation.php" style="text-decoration: none; color: #3e3e3f;"><button type="submit">Обсудить проект</button></a>
        </div>
        <div>
            <img src="img/главная 2.jpg" alt="Главная иллюстрация">
        </div>
    </div>

    <!-- краткая информация -->
    <section id="info">
        <div class="info">
            <div class="photo-container">
                <img src="img/дизайнер.jpeg" alt="дизайнер">
            </div>
            <h2>Меня зовут Виктория, и я верю, что дом — это не просто стены.<br><br> Это место, где рождаются воспоминания, где вы отдыхаете <br><br>и заряжаетесь энергией. Наша цель — создать для вас<br><br> не просто красивое, но и функциональное пространство,<br><br>которое будет отражать ваш характер и образ жизни.</h2>
        </div>
    </section>

    <section class="designer">
        <div class="card">
            <div class="avatar">
                <img src="img/дизайнеры/Алексей Волков.jpg" alt="Алексей Волков">
                <div class="card-title">Алексей Волков</div>
            </div>
            <div class="card-list">
                <ul>
                    <li>Специализация: Архитектурный дизайн, минимализм, хай-тек</li>
                    <li>Опыт работы: 12 лет</li>
                    <li>Девиз: "Функциональность - основа гармонии"</li>
                </ul>
            </div>
            <button class="more-btn" onclick="toggleInfo('info-1')">Подробнее</button>
            <div class="extra-info" id="info-1">
                <p>Алексей Владимирович специализируется на создании лаконичных, функциональных пространств в стиле современного минимализма. В своих проектах он делает акцент на чистоте линий, рациональном использовании площади и интеграции инновационных материалов: стекла, металла, бетона. Его подход основан на принципах эргономики и визуальной сдержанности, что позволяет создавать интерьеры, сочетающие эстетику и практическую ценность.</p>
            </div>
        </div>

        <div class="card_2">
            <div class="avatar">
                <img src="img/дизайнеры/Оливия Лоран.png" alt="Оливия Лоран">
                <div class="card-title">Оливия Лоран</div>
            </div>
            <div class="card-list">
                <ul>
                    <li>Специализация: Неоклассика, арт-деко, дизайн премиум-класса</li>
                    <li>Опыт работы: 9 лет</li>
                    <li>Девиз: "Элегантность - это когда красиво внутри и снаружи"</li>
                </ul>
            </div>
            <button class="more-btn_2" onclick="toggleInfo('info-2')">Подробнее</button>
            <div class="extra-info_2" id="info-2">
                <p>Оливия Лоран - признанный эксперт в создании изысканных интерьеров, объединяющих классические традиции с современными трендами. В своих проектах она мастерски работает с фактурами, сложными цветовыми палитрами и авторским декором, придая каждому пространству индивидуальность и статусность. Оливия уделяет особое внимание сценариям освещения, подбору мебели и текстиля, обеспечивая гармонию между эстетикой и комфортом. Её подход характеризуется вниманием к пожеланиям клиента и безупречным контролем качества на всех этапах реализации.</p>
            </div>
        </div>

        <div class="card_3">
            <div class="avatar">
                <img src="img/дизайнеры/Елена Соколова.jpg" alt="Елена Соколова">
                <div class="card-title">Елена Соколова</div>
            </div>
            <div class="card-list">
                <ul>
                    <li>Специализация: Эко-дизайн, бохо, интерьеры с акцентом на природные материалы</li>
                    <li>Опыт работы: 14 лет</li>
                    <li>Девиз: "Природа - лучший дизайнер"</li>
                </ul>
            </div>
            <button class="more-btn_3" onclick="toggleInfo('info-3')">Подробнее</button>
            <div class="extra-info_3" id="info-3">
                <p>Елена Сергеевна - эксперт в области создания уютных, экологичных интерьеров, вдохновлённых природой. В своих работах она использует натуральные материалы: дерево, лён, камень, живые растения, формируя тёплую и расслабляющую атмосферу. Елена уделяет особое внимание тактильным ощущениям, цветовому балансу и индивидуальному подходу к каждому клиенту, превращая пространство в отражение личности заказчика.</p>
            </div>
        </div>
    </section>

    <section class="portfolio-section">
        <div class="container" style="text-align: center;">
            <h2 style="color: #262e36; font-size: 36px; margin-bottom: 40px;">Примеры наших работ</h2>
            <div class="portfolio-grid">
                <div class="portfolio-item">
                    <div class="portfolio-img-wrapper">
                        <img src="img/Просторная комната с панорамными окнами.jpg" alt="Интерьер гостиной" class="p-img">
                    </div>
                    <div class="portfolio-content">
                        <h3 class="p-title">Гостиная в стиле Лофт</h3>
                        <p class="p-desc">Просторная комната с панорамными окнами.</p>
                        <a href="designer.php?id=1" class="p-designer">👤 Дизайнер: Алексей Волков</a>
                    </div>
                </div>
                <div class="portfolio-item">
                    <div class="portfolio-img-wrapper">
                        <img src="img/нео классика.jpg" alt="Спальня Неоклассика" class="p-img">
                    </div>
                    <div class="portfolio-content">
                        <h3 class="p-title">Спальня Неоклассика</h3>
                        <p class="p-desc">Изысканный интерьер с лепниной.</p>
                        <a href="designer.php?id=2" class="p-designer">👤 Дизайнер: Оливия Лоран</a>
                    </div>
                </div>
                <div class="portfolio-item">
                    <div class="portfolio-img-wrapper">
                        <img src="img/эко-кухня 2.jpg" alt="Кухня Эко-стиль" class="p-img">
                    </div>
                    <div class="portfolio-content">
                        <h3 class="p-title">Кухня Эко-стиль</h3>
                        <p class="p-desc">Натуральное дерево и живые растения.</p>
                        <a href="designer.php?id=3" class="p-designer">👤 Дизайнер: Елена Соколова</a>
                    </div>
                </div>
            </div>
            <a href="portfolio.php" class="show-more-btn">Показать ещё работы</a>
        </div>
    </section>

    <section id="explanation">
        <div class="explanation">
            <div class="span">
                <h1>Как мы работаем - от замера до готового интерьера</h1>
            </div>
            <div class="container">
                <div class="timeline">
                    <div class="stage">
                        <div class="stage-content">
                            <h2 class="stage-title">Обращение к нам</h2>
                            <p class="stage-description">Свяжитесь с нами удобным способом, мы предоставим всю необходимую информацию для начала разработки проекта, и ответим на все первостепенные вопросы.</p>
                        </div>
                        <div class="stage-number">1</div>
                    </div>
                    <div class="stage">
                        <div class="stage-content">
                            <h2 class="stage-title">Заключение договора</h2>
                            <p class="stage-description">Мы работаем официально и прозрачно, подкрепляем оформление проекта подписанием договора. В договоре отражается вся информация об оказываемой услуге, составе проекта, стоимости и сроках выполнения. После подписания договора, дизайнер составляет техническое задание. На данном этапе вносится 30% предоплата.</p>
                        </div>
                        <div class="stage-number">2</div>
                    </div>
                    <div class="stage">
                        <div class="stage-content">
                            <h2 class="stage-title">Замер помещения</h2>
                            <p class="stage-description">Выезд на объект, замер необходимых помещений и фотофиксация. Данный этап является основополагающим для старта разработки проекта и планировочного решения.</p>
                        </div>
                        <div class="stage-number">3</div>
                    </div>
                    <div class="stage">
                        <div class="stage-content">
                            <h2 class="stage-title">Планировочное решение</h2>
                            <p class="stage-description">На основе замеров объекта дизайнер создаёт планировочное решение с расстановкой мебели и сантехники (2-3 варианта). Заказчик выбирает понравившийся вариант или вносит корректировки.</p>
                        </div>
                        <div class="stage-number">4</div>
                    </div>
                    <div class="stage">
                        <div class="stage-content">
                            <h2 class="stage-title">3D визуализация</h2>
                            <p class="stage-description">До начала ремонта у вас есть возможность увидеть, как будет выглядеть интерьер. Для каждого помещения создаётся от 2 до 5 реалистичных изображений. Поэтапно высылаем каждое помещение на согласование. Вносится 30% предоплата.</p>
                        </div>
                        <div class="stage-number">5</div>
                    </div>
                    <div class="stage">
                        <div class="stage-content">
                            <h2 class="stage-title">Альбом чертежей</h2>
                            <p class="stage-description">Создаем подробные чертежи для строителей: расстановка розеток, высота смесителей, перегородки, освещение, тёплый пол и т.д. Также составляется ведомость по материалам и оборудованию. Заказчик оплачивает оставшиеся 40%.</p>
                        </div>
                        <div class="stage-number">6</div>
                    </div>
                    <div class="stage">
                        <div class="stage-content">
                            <h2 class="stage-title">Сдача проекта</h2>
                            <p class="stage-description">Передаём полный пакет документов: 3D визуализации, проектная документация, спецификации, эскизы. Документация предоставляется в печатном виде (А3/А4) и в электронном формате PDF.</p>
                        </div>
                        <div class="stage-number">7</div>
                    </div>
                    <div class="stage">
                        <div class="stage-content">
                            <h2 class="stage-title">Ремонт по проекту</h2>
                            <p class="stage-description">Строительная бригада приступает к работам, используя подготовленную документацию. Все этапы контролируются согласно дизайн-проекту.</p>
                        </div>
                        <div class="stage-number">8</div>
                    </div>
                    <div class="stage">
                        <div class="stage-content">
                            <h2 class="stage-title">Авторский надзор</h2>
                            <p class="stage-description">Дизайнер посещает объект, контролирует соответствие работ проекту, отвечает на вопросы строителей. Параллельно комплектуем объект материалами, светильниками, сантехникой и декором.</p>
                        </div>
                        <div class="stage-number">9</div>
                    </div>
                    <div class="stage">
                        <div class="stage-content">
                            <h2 class="stage-title">Сдача объекта</h2>
                            <p class="stage-description">По завершении отделочных работ и комплектации вы получаете готовый интерьер под ключ — точь-в-точь как на 3D визуализациях. Добро пожаловать домой! 🏡</p>
                        </div>
                        <div class="stage-number">10</div>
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
        function toggleInfo(id) {
            const element = document.getElementById(id);
            if (element.style.display === 'block') {
                element.style.display = 'none';
            } else {
                element.style.display = 'block';
            }
        }

        // Анимация появления фото
        const photoContainers = document.querySelectorAll('.photo-container');
        const photoObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        photoContainers.forEach(container => {
            photoObserver.observe(container);
        });

        // Анимация этапов таймлайна
        document.addEventListener('DOMContentLoaded', () => {
            const stages = document.querySelectorAll('.stage');
            const stageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.2
            });
            stages.forEach(stage => {
                stageObserver.observe(stage);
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