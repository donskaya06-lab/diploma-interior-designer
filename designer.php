<?php
require_once 'php/db.php';
// Получаем ID дизайнера из URL
$designer_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$designer_id) {
    header('Location: main.php');
    exit;
}

// 1. Получаем информацию о дизайнере
$stmt = $pdo->prepare("
    SELECT u.name, u.email, dp.bio, dp.education, dp.contacts, dp.avatar
    FROM users u
    LEFT JOIN designer_profiles dp ON u.id = dp.user_id
    WHERE u.id = ? AND u.role = 'designer'
");
$stmt->execute([$designer_id]);
$designer = $stmt->fetch();

if (!$designer) {
    echo "<div style='text-align:center; padding:50px; font-family:sans-serif;'><h1>Дизайнер не найден 😔</h1><a href='main.php'>На главную</a></div>";
    exit;
}

// 2. Получаем портфолио дизайнера
$stmt = $pdo->prepare("SELECT * FROM portfolio_items WHERE designer_id = ? ORDER BY created_at DESC");
$stmt->execute([$designer_id]);
$works = $stmt->fetchAll();

$bio = $designer['bio'] ?: "Создаю уникальные интерьеры, отражающие ваш стиль.";
$education = $designer['education'] ?: "Профильное образование";
$avatar = $designer['avatar'] ?: "img/avatars/default.jpg";
$name = $designer['name'];
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($name) ?> | Дизайнер интерьера - ЛинияСтиля</title>
    <link rel="icon" type="image/png" href="img/icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>

        :root {
            --primary-dark: #262e36;
            --primary-accent: #6c6d74;
            --bg-color: #cecece;
            --text-light: #cecece;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Playfair Display", serif;
            background-color: var(--bg-color);
            color: var(--primary-dark);
            font-size: 16px;
            line-height: 1.6;
        }

        /* TOAST STYLES */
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

        header.site-header {
            background-color: #6c6d7489;
            position: fixed;
            top: 0;
            left: 0;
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
            color: var(--primary-dark);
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
            margin: 0 auto;
            padding: 100px 15px 40px;
        }

        .profile-header {
            background: var(--primary-dark);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 30px;
            color: var(--text-light);
            position: relative;
        }

        .cover-photo {
            height: 150px;
            background: linear-gradient(135deg, #6c6d74, #262e36);
        }

        .profile-content {
            display: flex;
            padding: 0 20px 20px;
            position: relative;
            flex-wrap: wrap;
            background: var(--primary-dark);
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 10px;
            border: 4px solid var(--primary-accent);
            background: #cecece;
            position: absolute;
            top: -60px;
            left: 20px;
            object-fit: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--primary-dark);
            z-index: 10;
        }

        .profile-info {
            margin-left: 150px;
            flex: 1;
            padding-top: 20px;
            min-width: 0;
        }

        .profile-name {
            font-size: 24px;
            margin: 0 0 10px;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .verified-badge {
            background: var(--primary-accent);
            color: var(--text-light);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            border: 1px solid var(--text-light);
            white-space: nowrap;
        }

        .profile-meta {
            color: var(--text-light);
            margin-bottom: 15px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            font-size: 14px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .rating-stars {
            color: #d4af37;
        }

        .profile-info>p {
            color: var(--text-light);
            line-height: 1.6;
            margin: 0 0 20px;
            font-size: 15px;
        }

        .profile-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
            border: 2px solid var(--primary-accent);
            background-color: transparent;
            color: var(--text-light);
        }

        .btn-primary {
            background: var(--primary-accent);
            color: var(--text-light);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            box-shadow: 0 0 20px #6c6d74;
        }

        .btn-secondary {
            background: transparent;
            color: var(--text-light);
        }

        .btn-secondary:hover {
            background: var(--primary-accent);
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .card {
            background: var(--primary-dark);
            color: var(--text-light);
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .card h3 {
            margin: 0 0 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-accent);
            color: var(--text-light);
            font-size: 20px;
            text-align: center;
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }

        .portfolio-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            aspect-ratio: 4/3;
            background: var(--primary-accent);
            cursor: pointer;
            transition: transform 0.3s;
        }

        .portfolio-item:hover {
            transform: translateY(-5px);
        }

        .portfolio-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .portfolio-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(38, 46, 54, 0.95));
            padding: 15px;
            color: var(--text-light);
            opacity: 0;
            transition: 0.3s;
            text-align: center;
        }

        .portfolio-item:hover .portfolio-overlay {
            opacity: 1;
        }

        .portfolio-overlay strong {
            display: block;
            margin-bottom: 5px;
            font-size: 15px;
        }

        .portfolio-overlay small {
            font-size: 12px;
            opacity: 0.9;
        }

        .sidebar-info {
            position: sticky;
            top: 80px;
            height: fit-content;
        }

        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .info-list li {
            padding: 10px 0;
            border-bottom: 1px solid var(--primary-accent);
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            flex-wrap: wrap;
            gap: 5px;
        }

        .info-list li:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-light);
            opacity: 0.9;
        }

        .info-value {
            font-weight: 600;
            color: var(--text-light);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 15px;
        }

        .stat-box {
            background: var(--primary-accent);
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            color: var(--text-light);
        }

        .stat-number {
            font-size: 20px;
            font-weight: bold;
        }

        .skills-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 15px;
        }

        .skill-tag {
            background: var(--primary-accent);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            color: var(--text-light);
            border: 1px solid var(--text-light);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(38, 46, 54, 0.9);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-content {
            background: var(--primary-dark);
            color: var(--text-light);
            padding: 25px;
            border-radius: 10px;
            max-width: 450px;
            width: 100%;
            position: relative;
            border: 2px solid var(--primary-accent);
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 28px;
            cursor: pointer;
            color: var(--text-light);
            line-height: 1;
        }

        .contact-form .form-group {
            margin-bottom: 15px;
        }

        .contact-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: var(--text-light);
            font-size: 14px;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid var(--primary-accent);
            border-radius: 8px;
            font-size: 14px;
            background: #cecece;
            color: var(--primary-dark);
            font-family: "Playfair Display", serif;
        }

        .contact-form textarea {
            height: 80px;
            resize: vertical;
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
            color: #d3d1ce;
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

        .contact-form-footer {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .contact-form-footer input,
        .contact-form-footer textarea,
        .contact-form-footer button {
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

        .footer-social a[href*="vk.com"] {
            background: linear-gradient(135deg, #4c75a8, #5d82b3);
        }

        .footer-social a[href*="ok.ru"] {
            background: linear-gradient(135deg, #ee8208, #f7a32e);
        }

        /* АДАПТИВНОСТЬ */
        @media (max-width: 900px) {
            header.site-header {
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
                padding: 130px 15px 20px;
            }

            .profile-content {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 0 15px 20px;
            }

            .profile-avatar {
                position: relative;
                top: 0;
                left: 0;
                margin: 0 auto 15px;
                width: 100px;
                height: 100px;
            }

            .profile-info {
                margin-left: 0;
                width: 100%;
                padding-top: 0;
            }

            .profile-name {
                font-size: 20px;
                justify-content: center;
            }

            .profile-meta {
                justify-content: center;
                font-size: 13px;
            }

            .profile-actions {
                justify-content: center;
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }

            .content-grid {
                display: flex;
                flex-direction: column;
                gap: 20px;
            }

            .sidebar-info {
                position: static !important;
                width: 100%;
            }

            .portfolio-grid {
                grid-template-columns: repeat(2, 1fr);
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
            .portfolio-grid {
                grid-template-columns: 1fr;
            }

            .profile-meta {
                flex-direction: column;
                gap: 5px;
            }

            .container {
                padding: 140px 10px 20px;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <div class="logo">
            <img src="img/logo.png" alt="logo">
            <h1>ЛинияСтиля</h1>
        </div>
        <nav>
            <a href="main.php">Главная</a>
            <a href="portfolio.php">Портфолио</a>
            <a href="services.php">Услуги</a>
            <a href="auto.php">Вход</a>
        </nav>
    </header>

    <div class="container">
        <div class="profile-header">
            <div class="cover-photo"></div>
            <div class="profile-content">
                <img src="<?= htmlspecialchars($avatar) ?>" alt="<?= htmlspecialchars($name) ?>" class="profile-avatar"
                    onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22120%22%3E%3Crect fill=%22%23cecece%22 width=%22120%22 height=%22120%22/%3E%3Ctext fill=%22%23262e36%22 font-size=%2260%22 x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22%3E👩‍🎨%3C/text%3E%3C/svg%3E'">
                <div class="profile-info">
                    <h1 class="profile-name">
                        <?= htmlspecialchars($name) ?>
                        <span class="verified-badge">✓ Проверена</span>
                    </h1>
                    <div class="profile-meta">
                        <span class="meta-item"> Москва, Россия</span>
                        <span class="meta-item">🎓 Опыт: 7 лет</span>
                        <span class="meta-item rating-stars">★ 4.9 (124 отзыва)</span>
                    </div>
                    <p><?= nl2br(htmlspecialchars($bio)) ?></p>
                    <div class="profile-actions">
                        <button class="btn btn-primary" onclick="openModal()">📩 Написать сообщение</button>
                        <button class="btn btn-secondary">📞 Показать телефон</button>
                        <button class="btn btn-secondary">❤️ В избранное</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-grid">
            <main>
                <section class="card">
                    <h3>🖼️ Портфолио работ</h3>
                    <?php if (empty($works)): ?>
                        <p style="text-align:center; opacity:0.7;">Пока нет работ в портфолио.</p>
                    <?php else: ?>
                        <div class="portfolio-grid">
                            <?php foreach ($works as $work): ?>
                                <?php
                                $images = json_decode($work['image'], true);
                                if (!is_array($images)) {
                                    $images = [$work['image']];
                                }
                                $mainImage = $images[0];
                                ?>
                                <div class="portfolio-item">
                                    <img src="<?= htmlspecialchars($mainImage) ?>" alt="<?= htmlspecialchars($work['title']) ?>">
                                    <div class="portfolio-overlay">
                                        <strong><?= htmlspecialchars($work['title']) ?></strong>
                                        <small><?= htmlspecialchars($work['category']) ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

            </main>

            <aside class="sidebar-info">
                <section class="card">
                    <h3>💰 Услуги и цены</h3>
                    <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--primary-accent);flex-wrap:wrap;gap:10px;">
                        <div>
                            <div style="font-weight:600;color:var(--text-light);font-size:15px;">Планировочное решение</div>
                        </div>
                        <div style="font-weight:bold;color:var(--text-light);font-size:15px;">от 500 ₽/м²</div>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--primary-accent);flex-wrap:wrap;gap:10px;">
                        <div>
                            <div style="font-weight:600;color:var(--text-light);font-size:15px;">Полный дизайн-проект</div>
                        </div>
                        <div style="font-weight:bold;color:var(--text-light);font-size:15px;">от 2 500 ₽/м²</div>
                    </div>
                    <button class="btn btn-primary" style="width:100%;margin-top:20px;" onclick="openModal()">Заказать проект</button>
                </section>

                <section class="card">
                    <h3>ℹ️ Информация</h3>
                    <ul class="info-list">
                        <li><span class="info-label">Статус</span><span class="info-value" style="color:#00b894;">● Свободен</span></li>
                        <li><span class="info-label">Образование</span><span class="info-value"><?= htmlspecialchars($education) ?></span></li>
                    </ul>
                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-number"><?= count($works) ?></div>
                            <div class="stat-label">Работ</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number">7</div>
                            <div class="stat-label">Лет опыта</div>
                        </div>
                    </div>
                    <div class="skills-tags">
                        <span class="skill-tag">3D Max</span>
                        <span class="skill-tag">AutoCAD</span>
                        <span class="skill-tag">SketchUp</span>
                    </div>
                </section>
            </aside>
        </div>
    </div>

    <!-- МОДАЛЬНОЕ ОКНО -->
    <div class="modal" id="contactModal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal()">&times;</span>
            <h3 style="margin:0 0 20px;text-align:center;color:var(--text-light);font-size:20px;">📩 Связаться с дизайнером</h3>
            <form class="contact-form" id="contactForm">
                <input type="hidden" name="designer_id" value="<?= (int)$designer_id ?>">
                <div class="form-group">
                    <label>Ваше имя</label>
                    <input type="text" name="client_name" placeholder="Ваше имя" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="client_email" placeholder="Эл.почта" required>
                </div>
                <div class="form-group">
                    <label>Сообщение</label>
                    <textarea name="message" placeholder="Расскажите о вашем проекте..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Отправить заявку</button>
            </form>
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
                </div>
            </div>
            <div class="footer-section">
                <h3>Обратная связь</h3>
                <form class="contact-form-footer" action="consultation.php" method="POST">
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
        function openModal() {
            document.getElementById('contactModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('contactModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('contactModal')) {
                closeModal();
            }
        }

        if (!document.getElementById('toast-container')) {
            const c = document.createElement('div');
            c.id = 'toast-container';
            document.body.appendChild(c);
        }
        // toast-уведомления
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

        // Обработка формы через AJAX с toast-уведомлениями
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('#contactForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    const btn = this.querySelector('button[type="submit"]');
                    btn.disabled = true;
                    btn.innerText = 'Отправка...';

                    fetch('php/send_request.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(r => r.json())
                        .then(data => {
                            showNotification(data.message, data.success ? 'success' : 'error');
                            if (data.success) {
                                this.reset();
                                closeModal();
                            }
                        })
                        .catch(() => showNotification('Ошибка сети', 'error'))
                        .finally(() => {
                            btn.disabled = false;
                            btn.innerText = 'Отправить заявку';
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