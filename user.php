<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: auto.php');
    exit;
}
$user_name = $_SESSION['name'] ?? 'Заказчик';
require_once 'php/db.php';

$stmt = $pdo->prepare("SELECT * FROM service_requests WHERE client_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$my_requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет | ЛинияСтиля</title>
    <link rel="icon" type="image/png" href="img/icon.png">
    <link rel="stylesheet" href="css/user.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <header>
        <div class="logo">
            <img src="img/logo.png" alt="logo">
            <h1>ЛинияСтиля</h1>
        </div>
        <nav>
            <a href="main.php">Главная</a>
            <a href="portfolio.php">Портфолио</a>
            <a href="services.php">Услуги</a>
            <a href="php/logout.php" class="btn-logout">Выйти</a>
        </nav>
    </header>

    <div class="container">
        <div class="page-header">
            <div>
                <h1>Кабинет заказчика</h1>
                <p class="subtitle">Добро пожаловать, <?= htmlspecialchars($user_name) ?></p>
            </div>
            <div>
                <span class="status-badge-top">
                    <i class="fas fa-check-circle"></i> Активный клиент
                </span>
            </div>
        </div>

        <div class="dashboard-grid">
            <section class="card">
                <h3>📝 Оставить новую заявку</h3>
                <form id="requestForm" onsubmit="submitRequest(event)">
                    <div class="form-group">
                        <label>Дизайнер (ID)</label>
                        <input type="number" name="designer_id" placeholder="Например: 1" required>
                        <small>Укажите ID дизайнера, чьё портфолио вам понравилось</small>
                    </div>
                    <div class="form-group">
                        <label>Сообщение</label>
                        <textarea name="message" rows="4" placeholder="Опишите вашу задачу..." required></textarea>
                    </div>
                    <button type="submit" class="btn-primary" id="submitBtn">Отправить</button>
                </form>
            </section>

            <section class="card">
                <h3>📋 Мои заявки и чат</h3>
                <?php if (empty($my_requests)): ?>
                    <p style="color:#555;">У вас пока нет заявок.</p>
                <?php else: ?>
                    <?php foreach ($my_requests as $req): ?>
                        <div class="request-item">
                            <div class="request-header">
                                <strong>Заявка #<?= (int)$req['id'] ?></strong>
                                <span class="status-badge status-<?= htmlspecialchars($req['status']) ?>">
                                    <?= $req['status'] === 'new' ? 'Новая' : ($req['status'] === 'accepted' ? 'Принята' : 'Отклонена') ?>
                                </span>
                            </div>
                            <p class="request-message"><?= htmlspecialchars($req['message']) ?></p>
                            <button onclick="toggleChat(<?= (int)$req['id'] ?>)" class="chat-toggle-btn">
                                💬 Открыть чат
                            </button>
                            <div id="chat-<?= (int)$req['id'] ?>" class="chat-box">
                                <div id="messages-<?= (int)$req['id'] ?>" class="chat-messages">Загрузка...</div>
                                <div class="chat-input">
                                    <input type="text" id="input-<?= (int)$req['id'] ?>" placeholder="Введите сообщение...">
                                    <button onclick="sendMessage(<?= (int)$req['id'] ?>)">➤</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </div>
    </div>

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
                    <a href="https://vk.com/#" target="_blank" title="ВКонтакте"><i class="fab fa-vk"></i></a>
                    <a href="https://ok.ru/#" target="_blank" title="Одноклассники"><i class="fab fa-odnoklassniki"></i></a>
                    <!-- ДОБАВЛЕНО для единообразия с другими страницами (с исправленным классом) -->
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
        // Функции чата
        function toggleChat(reqId) {
            const box = document.getElementById('chat-' + reqId);
            box.style.display = box.style.display === 'block' ? 'none' : 'block';
            if (box.style.display === 'block') loadMessages(reqId);
        }

        function loadMessages(reqId) {
            fetch('php/get_chat_messages.php?request_id=' + reqId)
                .then(res => res.json())
                .then(data => {
                    const container = document.getElementById('messages-' + reqId);
                    container.innerHTML = '';
                    data.forEach(msg => {
                        const div = document.createElement('div');
                        // Безопасное сравнение ID отправителя
                        div.className = 'chat-msg ' + (msg.sender_id == <?= (int)$_SESSION['user_id'] ?> ? 'me' : 'other');
                        div.textContent = msg.message;
                        container.appendChild(div);
                    });
                    container.scrollTop = container.scrollHeight;
                })
                .catch(err => {
                    console.error('Ошибка загрузки сообщений:', err);
                    document.getElementById('messages-' + reqId).innerHTML = 'Ошибка загрузки';
                });
        }

        function sendMessage(reqId) {
            const input = document.getElementById('input-' + reqId);
            const msg = input.value.trim();
            if (!msg) return;

            fetch('php/send_chat_message.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'request_id=' + reqId + '&message=' + encodeURIComponent(msg)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        input.value = '';
                        loadMessages(reqId);
                    } else {
                        alert('Ошибка отправки: ' + (data.message || 'Неизвестная ошибка'));
                    }
                })
                .catch(err => {
                    console.error('Ошибка сети:', err);
                    alert('Ошибка сети');
                });
        }

        // Отправка заявки через AJAX
        function submitRequest(event) {
            event.preventDefault();
            const form = event.target;
            const btn = document.getElementById('submitBtn');
            const formData = new FormData(form);
            btn.disabled = true;
            btn.innerText = 'Отправка...';

            fetch('php/send_request.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        form.reset();
                        setTimeout(() => location.reload(), 1000);
                    }
                })
                .catch(error => {
                    console.error(error);
                    alert('Ошибка сети');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerText = 'Отправить';
                });
        }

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