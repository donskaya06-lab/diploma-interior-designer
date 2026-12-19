<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/png" href="img/icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Авторизация и Регистрация | ЛинияСтиля</title>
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .toast {
            background: #262e36;
            color: #fff;
            padding: 16px 24px;
            border-radius: 8px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            font-family: 'Roboto', sans-serif;
            font-size: 15px;
            min-width: 250px;
            max-width: 400px;
            display: flex;
            align-items: center;
            opacity: 0;
            transform: translateY(-20px);
            animation: toastFadeIn 0.4s forwards;
            pointer-events: auto;
            border-left: 5px solid transparent;
        }

        .toast.success {
            border-left-color: #00b894;
        }

        .toast.error {
            border-left-color: #ff7675;
        }

        .toast-icon {
            font-size: 20px;
            margin-right: 12px;
            display: flex;
        }

        @keyframes toastFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .toast.hiding {
            animation: toastFadeOut 0.4s forwards;
        }

        @keyframes toastFadeOut {
            to {
                opacity: 0;
                transform: translateY(-20px);
            }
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

        .hero {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 120px 20px 40px;
        }

        .container {
            max-width: 900px;
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            flex-direction: column;
            align-items: center;
        }

        .tab-buttons {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .tab-button {
            background-color: #6c6d74;
            border: none;
            padding: 12px 30px;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.3s;
            font-family: "Playfair Display", serif;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
        }

        .tab-button.active,
        .tab-button:hover {
            background-color: #262e36;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .form-container {
            display: none;
            background-color: rgba(108, 109, 116, 0.27);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            flex: 1 1 300px;
            max-width: 400px;
            width: 100%;
            backdrop-filter: blur(10px);
        }

        .form-container.active {
            display: block;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #262e36;
            font-size: 24px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
            font-size: 14px;
        }

        input,
        select {
            margin-bottom: 15px;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-family: inherit;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #262e36;
        }

        button[type="submit"] {
            padding: 14px;
            background-color: #262e36;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: #6c6d74;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .footer {
            background: linear-gradient(135deg, #262e36df, #6c6d74ab);
            color: #d3d1ce;
            font-size: 15px;
            margin-top: auto;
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

            .hero {
                padding: 140px 15px 30px;
            }

            .form-container {
                padding: 25px 20px;
            }

            .form-container h2 {
                font-size: 20px;
            }

            .tab-button {
                padding: 10px 20px;
                font-size: 14px;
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
            .hero {
                padding: 150px 10px 20px;
            }

            .form-container {
                padding: 20px 15px;
            }

            .form-container h2 {
                font-size: 18px;
            }

            input,
            select {
                padding: 10px;
                font-size: 14px;
            }

            button[type="submit"] {
                padding: 12px;
                font-size: 15px;
            }

            #toast-container {
                left: 10px;
                right: 10px;
            }

            .toast {
                min-width: auto;
                max-width: none;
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
            <a href="main.php">Главная</a>
            <a href="services.php">Услуги</a>
            <a href="portfolio.php">Портфолио</a>
        </nav>
    </header>

    <div class="hero">
        <div class="container">
            <!-- Кнопки переключения между формами -->
            <div class="tab-buttons">
                <button class="tab-button active" onclick="showForm('login')">Войти</button>
                <button class="tab-button" onclick="showForm('register')">Регистрация</button>
            </div>

            <!-- Форма входа -->
            <div id="login" class="form-container active">
                <h2>Войти</h2>
                <form action="php/login.php" method="POST">
                    <label for="login-email">Электронная почта</label>
                    <input type="email" id="login-email" name="email" required />
                    <label for="login-password">Пароль</label>
                    <input type="password" id="login-password" name="password" required />
                    <button type="submit">Войти</button>
                </form>
            </div>

            <!-- Форма регистрации -->
            <div id="register" class="form-container">
                <h2>Регистрация</h2>
                <form action="php/register.php" method="POST">
                    <label for="reg-name">Имя</label>
                    <input type="text" id="reg-name" name="name" required />
                    <label for="reg-email">Электронная почта</label>
                    <input type="email" id="reg-email" name="email" required />
                    <label for="reg-password">Пароль</label>
                    <input type="password" id="reg-password" name="password" required />
                    <label for="reg-role">Выберите роль</label>
                    <select id="reg-role" name="role" required>
                        <option value="user">Пользователь</option>
                        <option value="designer">Дизайнер</option>
                    </select>
                    <button type="submit">Зарегистрироваться</button>
                </form>
            </div>
        </div>
    </div>

    <!-- подвал сайта -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3>Навигация</h3>
                <ul class="footer-nav">
                    <li><a href="main.php">Главная</a></li>
                    <li><a href="services.php">Услуги</a></li>
                    <li><a href="portfolio.php">Портфолио</a></li>
                    <li><a href="main.php#info">О нас</a></li>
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
                    <a href="https://vk.com/#" target="_blank" title="ВКонтакте">
                        <i class="fab fa-vk"></i>
                    </a>
                    <a href="https://ok.ru/#" target="_blank" title="Одноклассники">
                        <i class="fab fa-odnoklassniki"></i>
                    </a>
                    <a href="https://my.mail.ru/#" target="_blank" title="Мой Мир">
                        <!-- ИСПРАВЛЕНО: fa-square-odnoklassniki вместо fa-odnoklassniki-square -->
                        <i class="fab fa-square-odnoklassniki"></i>
                    </a>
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

    <div id="toast-container"></div>

    <script>
        function showForm(formId) {
            const forms = document.querySelectorAll('.form-container');
            const buttons = document.querySelectorAll('.tab-button');
            forms.forEach(form => {
                if (form.id === formId) {
                    form.classList.add('active');
                } else {
                    form.classList.remove('active');
                }
            });
            buttons.forEach(btn => {
                if (btn.textContent.trim() === (formId === 'login' ? 'Войти' : 'Регистрация')) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        }

        // уведомления
        if (!document.getElementById('toast-container')) {
            const c = document.createElement('div');
            c.id = 'toast-container';
            document.body.appendChild(c);
        }

        function showNotification(msg, type = 'success') {
            const c = document.getElementById('toast-container');
            const t = document.createElement('div');
            t.className = `toast ${type}`;
            t.innerHTML = `<span class="toast-icon">${type === 'success' ? '✅' : '❌'}</span><span>${msg}</span>`;
            c.appendChild(t);
            setTimeout(() => {
                t.classList.add('hiding');
                t.addEventListener('animationend', () => t.remove())
            }, 3000);
        }

        // Обработка форм через AJAX
        document.addEventListener('DOMContentLoaded', function() {
            // Форма регистрации
            const regForm = document.querySelector('#register form');
            if (regForm) {
                regForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    fetch('php/register.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            showNotification(data.message, data.success ? 'success' : 'error');
                            if (data.success) {
                                showForm('login');
                                regForm.reset();
                            }
                        })
                        .catch(err => {
                            showNotification('Ошибка соединения с сервером', 'error');
                            console.error(err);
                        });
                });
            }

            // Форма входа
            const loginForm = document.querySelector('#login form');
            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    fetch('php/login.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            showNotification(data.message, data.success ? 'success' : 'error');
                            if (data.success && data.redirect) {
                                setTimeout(() => {
                                    window.location.href = data.redirect;
                                }, 1500);
                            }
                        })
                        .catch(err => {
                            showNotification('Ошибка соединения с сервером', 'error');
                            console.error(err);
                        });
                });
            }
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