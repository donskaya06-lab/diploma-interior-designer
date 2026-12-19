<?php
session_start();
require_once 'db.php';

// проверка прав
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'designer' && $_SESSION['role'] !== 'admin')) {
    header('Location: ../auto.php');
    exit;
}

$designer_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// добавление работы (1-6 фото)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_work'])) {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($title)) {
        $error_msg = "Введите название работы.";
    } elseif (!isset($_FILES['images']) || empty(array_filter($_FILES['images']['name']))) {
        $error_msg = "Пожалуйста, выберите хотя бы одно изображение.";
    } else {
        $uploadDir = __DIR__ . '/../uploads/portfolio/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $uploadedPaths = [];
        $fileCount = min(count($_FILES['images']['name']), 6);

        for ($i = 0; $i < $fileCount; $i++) {
            if (
                $_FILES['images']['error'][$i] === UPLOAD_ERR_OK &&
                in_array($_FILES['images']['type'][$i], $allowedTypes)
            ) {
                $fileExt = strtolower(pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION));
                $newFileName = uniqid('work_', true) . '.' . $fileExt;
                $targetPath = $uploadDir . $newFileName;
                
                if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $targetPath)) {
                    $uploadedPaths[] = 'uploads/portfolio/' . $newFileName;
                } else {
                    $error_msg = "Ошибка при сохранении файла. Проверьте права доступа.";
                }
            } else {
                $error_msg = "Неподдерживаемый формат файла: " . $_FILES['images']['type'][$i];
            }
        }

        if (empty($uploadedPaths)) {
            if (empty($error_msg)) {
                $error_msg = "Не удалось загрузить изображения. Проверьте формат и размер файлов.";
            }
        } else {
            $imagesJson = json_encode($uploadedPaths, JSON_UNESCAPED_UNICODE);
            $stmt = $pdo->prepare("INSERT INTO portfolio_items (designer_id, title, category, description, image, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            try {
                $stmt->execute([$designer_id, $title, $category, $description, $imagesJson]);
                header('Location: designer_portfolio_admin.php?success=added');
                exit;
            } catch (PDOException $e) {
                $error_msg = "Ошибка БД: " . $e->getMessage();
                // Откат загрузки файлов при ошибке БД
                foreach ($uploadedPaths as $path) {
                    $fullPath = $uploadDir . basename($path);
                    if (file_exists($fullPath)) {
                        unlink($fullPath);
                    }
                }
            }
        }
    }
}

// удаление работы
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    
    // Проверяем, что работа принадлежит именно этому дизайнеру
    $stmt = $pdo->prepare("SELECT image FROM portfolio_items WHERE id = ? AND designer_id = ?");
    $stmt->execute([$delete_id, $designer_id]);
    $item = $stmt->fetch();

    if ($item) {
        $images = json_decode($item['image'], true);
        if (is_array($images)) {
            foreach ($images as $imgPath) {
                $fullPath = __DIR__ . '/../' . $imgPath;
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
        }
        
        $stmt = $pdo->prepare("DELETE FROM portfolio_items WHERE id = ? AND designer_id = ?");
        $stmt->execute([$delete_id, $designer_id]);
        
        header('Location: designer_portfolio_admin.php?success=deleted');
        exit;
    }
}

// вывод списка работ
$stmt = $pdo->prepare("SELECT * FROM portfolio_items WHERE designer_id = ? ORDER BY created_at DESC");
$stmt->execute([$designer_id]);
$works = $stmt->fetchAll();

if (isset($_GET['success'])) {
    if ($_GET['success'] === 'added') $success_msg = "✅ Работа успешно добавлена!";
    if ($_GET['success'] === 'deleted') $success_msg = "🗑️ Работа удалена.";
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление портфолио - ЛинияСтиля</title>
    <link rel="icon" type="image/png" href="../img/icon.png">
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
            color: #262e36;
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
            height: 60px;
        }

        .logo {
            display: flex;
            align-items: center;
            color: #262e36;
        }

        .logo img {
            max-height: 40px;
            margin-right: 10px;
        }

        .logo h1 {
            margin: 0;
            font-size: 1.3rem;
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
            max-width: 1000px;
            margin: 80px auto 40px;
            padding: 0 20px;
        }

        h1 {
            text-align: center;
            color: #262e36;
            margin-bottom: 30px;
            font-size: 2rem;
        }

        .msg {
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .msg-success {
            background: #00b894;
            color: white;
        }

        .msg-error {
            background: #ff7675;
            color: white;
        }

        .add-form-card {
            background: #262e36;
            color: #cecece;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .add-form-card h3 {
            margin-top: 0;
            border-bottom: 1px solid #6c6d74;
            padding-bottom: 10px;
            color: #cecece;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #cecece;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #6c6d74;
            background: #cecece;
            color: #262e36;
            font-family: inherit;
            font-size: 15px;
        }

        .form-group textarea {
            height: 100px;
            resize: vertical;
        }

        .form-group small {
            color: #aaa;
            display: block;
            margin-top: 5px;
        }

        .btn-submit {
            background: #00b894;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            width: 100%;
            font-family: inherit;
            transition: background 0.3s;
        }

        .btn-submit:hover {
            background: #00a884;
        }

        .works-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }

        .work-card {
            background: #262e36;
            color: #cecece;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .work-card:hover {
            transform: translateY(-5px);
        }

        .work-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .work-card img:hover {
            transform: scale(1.05);
        }

        .work-info {
            padding: 15px;
        }

        .work-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 5px;
            color: #cecece;
        }

        .work-cat {
            font-size: 13px;
            color: #cecece;
            opacity: 0.7;
            margin-bottom: 10px;
            display: block;
        }

        .work-desc {
            font-size: 14px;
            line-height: 1.4;
            color: #cecece;
        }

        .btn-delete {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ff7675;
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
            z-index: 2;
        }

        .btn-delete:hover {
            background: #d63031;
            transform: scale(1.1);
        }

        .gallery-indicator {
            color: #00b894;
            display: block;
            margin-top: 8px;
            font-size: 13px;
        }

        #galleryModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 20px;
            box-sizing: border-box;
        }

        #galleryImages {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            max-width: 100%;
            align-items: center;
            scroll-snap-type: x mandatory;
            padding: 20px 0;
        }

        #galleryImages img {
            max-height: 80vh;
            max-width: 400px;
            object-fit: contain;
            border-radius: 8px;
            scroll-snap-align: center;
            flex-shrink: 0;
        }

        #galleryTitle {
            color: white;
            margin-bottom: 30px;
            font-size: 24px;
            text-align: center;
        }

        .close-gallery {
            position: absolute;
            top: 20px;
            right: 30px;
            background: none;
            border: none;
            color: white;
            font-size: 40px;
            cursor: pointer;
            z-index: 2001;
        }

        .gallery-hint {
            color: #aaa;
            margin-top: 20px;
            font-size: 14px;
            text-align: center;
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
                max-height: 35px;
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
                margin-top: 110px;
                padding: 0 15px;
            }

            h1 {
                font-size: 1.5rem;
                margin-bottom: 20px;
            }

            .add-form-card {
                padding: 20px;
            }

            .add-form-card h3 {
                font-size: 1.1rem;
            }

            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 10px;
                font-size: 14px;
            }

            .btn-submit {
                padding: 12px;
                font-size: 15px;
            }

            .works-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 15px;
            }

            .work-card img {
                height: 180px;
            }

            .work-title {
                font-size: 16px;
            }

            .work-desc {
                font-size: 13px;
            }

            #galleryTitle {
                font-size: 18px;
                margin-bottom: 20px;
            }

            #galleryImages img {
                max-width: 90vw;
                max-height: 60vh;
            }

            .close-gallery {
                top: 10px;
                right: 15px;
                font-size: 30px;
            }
        }

        @media (max-width: 480px) {
            .container {
                margin-top: 120px;
                padding: 0 10px;
            }

            h1 {
                font-size: 1.3rem;
            }

            .add-form-card {
                padding: 15px;
            }

            .works-grid {
                grid-template-columns: 1fr;
            }

            .work-card img {
                height: 200px;
            }

            .btn-delete {
                width: 32px;
                height: 32px;
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">
            <img src="../img/logo.png" alt="logo">
            <h1>ЛинияСтиля | Портфолио</h1>
        </div>
        <nav>
            <a href="designer_dashboard.php">Заявки</a>
            <a href="../main.php">На главную</a>
            <a href="logout.php">Выйти</a>
        </nav>
    </header>

    <div class="container">
        <h1>🖼️ Управление портфолио</h1>

        <?php if ($success_msg): ?>
            <div class="msg msg-success"><?= htmlspecialchars($success_msg) ?></div>
        <?php endif; ?>

        <?php if ($error_msg): ?>
            <div class="msg msg-error"><?= htmlspecialchars($error_msg) ?></div>
        <?php endif; ?>

        <div class="add-form-card">
            <h3>➕ Добавить новую работу</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Название работы</label>
                    <input type="text" name="title" placeholder="Например: Квартира в стиле Лофт" required>
                </div>
                <div class="form-group">
                    <label>Категория</label>
                    <select name="category">
                        <option value="Квартира">Квартира</option>
                        <option value="Дом">Дом</option>
                        <option value="Офис">Офис</option>
                        <option value="Коммерция">Коммерция</option>
                        <option value="Другое">Другое</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Описание</label>
                    <textarea name="description" placeholder="Краткое описание материалов и стиля..."></textarea>
                </div>
                <div class="form-group">
                    <label>Фотографии работы (можно выбрать несколько)</label>
                    <input type="file" name="images[]" accept="image/*" multiple required>
                    <small>Первое фото будет обложкой. Максимум 6 файлов.</small>
                </div>
                <button type="submit" name="add_work" class="btn-submit">Добавить в портфолио</button>
            </form>
        </div>

        <h3 style="color:#262e36; margin-bottom: 20px; text-align: center;">Мои работы (<?= count($works) ?>)</h3>

        <?php if (empty($works)): ?>
            <p style="text-align:center; color:#555; font-style:italic;">У вас пока нет работ. Добавьте первую!</p>
        <?php else: ?>
            <div class="works-grid">
                <?php foreach ($works as $work): ?>
                    <?php
                    $images = json_decode($work['image'], true);
                    if (!is_array($images)) {
                        $images = [$work['image']];
                    }
                    $mainImage = $images[0];
                    ?>
                    <div class="work-card">
                        <form method="POST" style="position:absolute; top:10px; right:10px; z-index:2; margin:0;">
                            <input type="hidden" name="delete_id" value="<?= (int)$work['id'] ?>">
                            <button type="submit" class="btn-delete" onclick="return confirm('Удалить эту работу?');">×</button>
                        </form>
                        
                        <!-- ИСПРАВЛЕНО: безопасный вывод JSON для JS без htmlspecialchars, который ломает синтаксис -->
                        <img src="../<?= htmlspecialchars($mainImage) ?>"
                            alt="<?= htmlspecialchars($work['title']) ?>"
                            onclick="openGallery(<?= json_encode($images, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>, <?= json_encode($work['title'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>)">
                            
                        <div class="work-info">
                            <div class="work-title"><?= htmlspecialchars($work['title']) ?></div>
                            <span class="work-cat"><?= htmlspecialchars($work['category']) ?></span>
                            <div class="work-desc"><?= nl2br(htmlspecialchars(mb_substr($work['description'] ?? '', 0, 80))) ?>...</div>
                            <?php if (count($images) > 1): ?>
                                <span class="gallery-indicator">
                                    <i class="fas fa-images"></i> Ещё фото: <?= count($images) - 1 ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Модальное окно галереи -->
    <div id="galleryModal">
        <button class="close-gallery" onclick="closeGallery()">&times;</button>
        <h3 id="galleryTitle"></h3>
        <div id="galleryImages"></div>
        <p class="gallery-hint">← → Листайте, кликните вне области или нажмите ESC для закрытия</p>
    </div>

    <script>
        function openGallery(images, title) {
            const modal = document.getElementById('galleryModal');
            const container = document.getElementById('galleryImages');
            const titleEl = document.getElementById('galleryTitle');
            
            titleEl.textContent = title;
            container.innerHTML = '';
            
            images.forEach(src => {
                const img = document.createElement('img');
                img.src = '../' + src;
                img.alt = title;
                container.appendChild(img);
            });
            
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeGallery() {
            document.getElementById('galleryModal').style.display = 'none';
            document.body.style.overflow = '';
        }

        document.getElementById('galleryModal').addEventListener('click', function(e) {
            if (e.target === this) closeGallery();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeGallery();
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