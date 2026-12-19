<?php
require_once 'php/db.php';
// Получаем работы из базы
try {
    $stmt = $pdo->query("
        SELECT p.*, u.name as designer_name
        FROM portfolio_items p
        JOIN users u ON p.designer_id = u.id
        ORDER BY p.created_at DESC
    ");
    $works = $stmt->fetchAll();
} catch (PDOException $e) {
    $works = [];
}

// группировка работ по дизайнерам
$groupedWorks = [];
foreach ($works as $work) {
    $designerId = $work['designer_id'];
    if (!isset($groupedWorks[$designerId])) {
        $groupedWorks[$designerId] = [
            'designer_name' => $work['designer_name'],
            'designer_id' => $work['designer_id'],
            'items' => []
        ];
    }
    $groupedWorks[$designerId]['items'][] = $work;
}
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
    <title>Портфолио - ЛинияСтиля</title>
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

        .portfolio-wrapper {
            max-width: 1200px;
            margin: 130px auto 40px;
            padding: 0 30px;
        }

        .page-title {
            text-align: center;
            color: #262e36;
            font-size: 36px;
            margin-bottom: 10px;
        }

        .page-subtitle {
            text-align: center;
            color: #555;
            font-size: 16px;
            margin-bottom: 40px;
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .portfolio-card {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .portfolio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .card-image-wrapper {
            position: relative;
            height: 240px;
            overflow: hidden;
            cursor: pointer;
        }

        .card-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .portfolio-card:hover .card-image-wrapper img {
            transform: scale(1.05);
        }

        .gallery-count {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(38, 46, 54, 0.85);
            color: #fff;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .card-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-category {
            display: inline-block;
            background: #6c6d74;
            color: #fff;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
            width: fit-content;
        }

        .card-title {
            margin: 0 0 10px;
            color: #262e36;
            font-size: 20px;
            font-weight: bold;
            line-height: 1.3;
        }

        .card-description {
            margin: 0 0 15px;
            color: #555;
            font-size: 14px;
            line-height: 1.5;
            flex-grow: 1;
        }

        .card-designer {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6c6d74;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 15px;
            transition: color 0.3s;
        }

        .card-designer:hover {
            color: #262e36;
        }

        .card-actions {
            display: flex;
            gap: 10px;
        }

        .btn-gallery {
            flex: 1;
            background: #262e36;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: background 0.3s;
            font-family: inherit;
        }

        .btn-gallery:hover {
            background: #6c6d74;
        }

        .btn-profile {
            background: transparent;
            color: #262e36;
            border: 1px solid #262e36;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s;
            font-family: inherit;
        }

        .btn-profile:hover {
            background: #262e36;
            color: #fff;
        }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: #666;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        #modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        #modal.show {
            display: flex;
        }

        #modal-img {
            max-height: 80vh;
            max-width: 90vw;
            border-radius: 5px;
        }

        .modal-nav button {
            background: none;
            border: none;
            color: white;
            font-size: 40px;
            cursor: pointer;
            padding: 0 20px;
        }

        #close-modal {
            position: absolute;
            top: 20px;
            right: 30px;
            background: none;
            border: none;
            color: white;
            font-size: 40px;
            cursor: pointer;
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

        .footer-social a[href*="vk.com"] {
            background: linear-gradient(135deg, #4c75a8, #5d82b3);
        }

        .footer-social a[href*="ok.ru"] {
            background: linear-gradient(135deg, #ee8208, #f7a32e);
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

            .portfolio-wrapper {
                margin-top: 130px;
                padding: 0 15px;
            }

            .page-title {
                font-size: 28px;
            }

            .page-subtitle {
                font-size: 14px;
            }

            .portfolio-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .card-image-wrapper {
                height: 200px;
            }

            .card-title {
                font-size: 18px;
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
            .portfolio-wrapper {
                margin-top: 140px;
            }

            .page-title {
                font-size: 24px;
            }

            .card-image-wrapper {
                height: 180px;
            }

            .card-body {
                padding: 15px;
            }

            .card-actions {
                flex-direction: column;
            }

            .btn-profile {
                text-align: center;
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
            <a href="main.php">О нас</a>
            <a href="services.php">Услуги</a>
            <a href="portfolio.php">Портфолио</a>
            <a href="auto.php">Вход</a>
        </nav>
    </header>

    <div class="portfolio-wrapper">
        <h1 class="page-title">Портфолио работ</h1>
        <p class="page-subtitle">Реализованные проекты наших дизайнеров</p>

        <?php if (empty($groupedWorks)): ?>
            <div class="empty-state">
                <i class="fas fa-images"></i>
                <h2>Портфолио пока пустое</h2>
                <p>Работы будут добавлены скоро</p>
            </div>
        <?php else: ?>
            <div class="portfolio-grid">
                <?php
                $projectIndex = 1;
                foreach ($groupedWorks as $designerId => $designerData):
                    $firstWork = $designerData['items'][0];
                    $allImages = json_decode($firstWork['image'], true);
                    if (!is_array($allImages)) {
                        $allImages = [$firstWork['image']];
                    }
                    $mainImage = $allImages[0];
                    $imagesCount = count($allImages);
                ?>
                    <div class="portfolio-card">
                        <div class="card-image-wrapper" onclick="openModal(<?= $projectIndex ?>, 0)">
                            <img src="<?= htmlspecialchars($mainImage) ?>" alt="<?= htmlspecialchars($firstWork['title']) ?>">
                            <?php if ($imagesCount > 1): ?>
                                <span class="gallery-count">
                                    <i class="fas fa-images"></i> <?= $imagesCount ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <span class="card-category"><?= htmlspecialchars($firstWork['category'] ?: 'Интерьер') ?></span>
                            <h2 class="card-title"><?= htmlspecialchars($firstWork['title']) ?></h2>
                            <p class="card-description">
                                <?= nl2br(htmlspecialchars(mb_substr($firstWork['description'] ?: 'Описание проекта', 0, 120))) ?>
                                <?= mb_strlen($firstWork['description'] ?? '') > 120 ? '...' : '' ?>
                            </p>
                            <a href="designer.php?id=<?= (int)$designerData['designer_id'] ?>" class="card-designer">
                                <i class="fas fa-user"></i>
                                <?= htmlspecialchars($designerData['designer_name']) ?>
                            </a>
                            <div class="card-actions">
                                <button class="btn-gallery" onclick="openModal(<?= $projectIndex ?>, 0)">
                                    <i class="fas fa-expand"></i> Смотреть фото
                                </button>
                                <a href="designer.php?id=<?= (int)$designerData['designer_id'] ?>" class="btn-profile">
                                    Профиль
                                </a>
                            </div>
                        </div>
                    </div>
                    <script>
                        window.galleryData<?= $projectIndex ?> = <?= json_encode($allImages) ?>;
                    </script>
                <?php
                    $projectIndex++;
                endforeach;
                ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Модальное окно -->
    <div id="modal">
        <button id="close-modal">×</button>
        <img id="modal-img" src="" alt="Увеличенное фото">
        <div class="modal-nav">
            <button id="prev-btn">❮</button>
            <button id="next-btn">❯</button>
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
        // Логика модального окна
        const modal = document.getElementById('modal');
        const modalImg = document.getElementById('modal-img');
        let currentGalleryId = null;
        let currentIndex = 0;

        function openModal(galleryId, imageIndex) {
            currentGalleryId = galleryId;
            currentIndex = imageIndex;
            updateModalImage();
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function updateModalImage() {
            if (currentGalleryId && window['galleryData' + currentGalleryId]) {
                const images = window['galleryData' + currentGalleryId];
                modalImg.src = images[currentIndex];
            }
        }

        function closeModal() {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }

        document.getElementById('close-modal').addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        document.getElementById('prev-btn').addEventListener('click', () => {
            if (!currentGalleryId) return;
            const images = window['galleryData' + currentGalleryId];
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            updateModalImage();
        });

        document.getElementById('next-btn').addEventListener('click', () => {
            if (!currentGalleryId) return;
            const images = window['galleryData' + currentGalleryId];
            currentIndex = (currentIndex + 1) % images.length;
            updateModalImage();
        });

        document.addEventListener('keydown', (e) => {
            if (!modal.classList.contains('show')) return;
            if (e.key === 'Escape') closeModal();
            if (e.key === 'ArrowLeft') document.getElementById('prev-btn').click();
            if (e.key === 'ArrowRight') document.getElementById('next-btn').click();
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