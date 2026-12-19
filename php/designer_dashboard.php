<?php
session_start();
require_once 'db.php';

// Проверка: только для дизайнеров
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'designer') {
    header('Location: ../auto.php');
    exit;
}

$designer_id = $_SESSION['user_id'];
$designer_name = $_SESSION['name'] ?? 'Дизайнер';
$new_requests_count = 0;
$requests = [];
$error_message = null;

// Обработка POST-запросов (Смена статуса заявки)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['request_id'])) {
    $request_id = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
    $action = $_POST['action'];

    if ($request_id && in_array($action, ['accept', 'reject'])) {
        $new_status = ($action === 'accept') ? 'accepted' : 'rejected';

        try {
            $updateStmt = $pdo->prepare("UPDATE service_requests SET status = ? WHERE id = ? AND designer_id = ?");
            $updateStmt->execute([$new_status, $request_id, $designer_id]);
        } catch (PDOException $e) {
            error_log("Ошибка обновления статуса: " . $e->getMessage());
            $error_message = "Произошла ошибка при обновлении заявки.";
        }

        // Безопасный и явный редирект на текущую страницу
        header('Location: designer_dashboard.php');
        exit;
    }
}

// Получение данных для отображения
try {
    // счётчик новых заявок
    $stmtCount = $pdo->prepare("SELECT COUNT(*) as count FROM service_requests WHERE designer_id = ? AND status = 'new'");
    $stmtCount->execute([$designer_id]);
    $new_requests_count = $stmtCount->fetch()['count'];

    // Получаем список всех заявок
    $stmtList = $pdo->prepare("
        SELECT r.*, u.name as client_name_from_db 
        FROM service_requests r 
        LEFT JOIN users u ON r.client_id = u.id 
        WHERE r.designer_id = ? 
        ORDER BY r.created_at DESC
    ");
    $stmtList->execute([$designer_id]);
    $requests = $stmtList->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Ошибка получения данных: " . $e->getMessage());
    $error_message = "Не удалось загрузить данные из базы данных.";
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Кабинет Дизайнера - ЛинияСтиля</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-dark: #262e36;
            --primary-accent: #6c6d74;
            --bg-color: #cecece;
            --white: #ffffff;
            --success: #00b894;
            --danger: #ff7675;
            --warning: #fdcb6e;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Roboto", "Playfair Display", serif;
            background: var(--bg-color);
            color: var(--primary-dark);
            line-height: 1.6;
        }

        h1,
        h2,
        .logo,
        .dash-title {
            font-family: "Playfair Display", serif;
        }

        header {
            background: rgba(108, 109, 116, 0.54);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--primary-accent);
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            max-height: 40px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--primary-dark);
            font-weight: 600;
            transition: 0.3s;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .nav-links a:hover {
            background: rgba(38, 46, 54, 0.1);
        }

        .btn-logout {
            background: var(--danger);
            color: white !important;
            padding: 8px 15px;
            border-radius: 5px;
        }

        .btn-logout:hover {
            background: #d63031 !important;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .page-title {
            font-size: 32px;
            margin-bottom: 30px;
            color: var(--primary-dark);
            border-bottom: 2px solid var(--primary-accent);
            padding-bottom: 15px;
        }

        /* ошибка alert */
        .error-alert {
            background: var(--danger);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .dash-card {
            background: var(--primary-dark);
            color: var(--white);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            display: block;
        }

        .dash-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .dash-icon {
            font-size: 40px;
            margin-bottom: 15px;
            color: var(--primary-accent);
        }

        .dash-title {
            font-size: 22px;
            margin-bottom: 10px;
            font-weight: bold;
            color: var(--white);
        }

        .dash-count {
            font-size: 48px;
            font-weight: bold;
            color: var(--success);
            margin-bottom: 5px;
        }

        .dash-desc {
            font-size: 14px;
            opacity: 0.9;
        }

        .section-title {
            font-size: 28px;
            margin-bottom: 25px;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .request-item {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 5px solid var(--primary-accent);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .request-item:hover {
            transform: translateX(5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .request-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
        }

        .client-info strong {
            display: block;
            font-size: 20px;
            margin-bottom: 5px;
            color: var(--primary-dark);
        }

        .req-date {
            font-size: 13px;
            color: #777;
        }

        .req-msg {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            font-size: 15px;
            line-height: 1.6;
        }

        .contact-info {
            font-size: 14px;
            color: #555;
            margin-top: 10px;
        }

        .contact-info i {
            margin-right: 5px;
            color: var(--primary-accent);
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
            white-space: nowrap;
        }

        .status-new {
            background: var(--warning);
            color: #2d3436;
        }

        .status-accepted {
            background: var(--success);
            color: white;
        }

        .status-rejected {
            background: var(--danger);
            color: white;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 150px;
        }

        .actions form {
            margin: 0;
        }

        .btn-action {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            color: white;
            transition: all 0.2s;
            width: 100%;
            font-size: 14px;
        }

        .btn-action:hover {
            opacity: 0.9;
            transform: scale(1.02);
        }

        .btn-accept {
            background: var(--success);
        }

        .btn-reject {
            background: var(--danger);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #777;
            font-size: 18px;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        @media (max-width: 768px) {
            header {
                padding: 12px 15px;
                flex-direction: column;
                gap: 15px;
            }

            .logo {
                font-size: 20px;
            }

            .logo img {
                max-height: 35px;
            }

            .nav-links {
                width: 100%;
                justify-content: center;
            }

            .nav-links a {
                font-size: 14px;
                padding: 6px 12px;
            }

            .container {
                padding: 20px 15px;
            }

            .page-title {
                font-size: 24px;
                margin-bottom: 20px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .dash-card {
                padding: 25px;
            }

            .dash-icon {
                font-size: 35px;
            }

            .dash-title {
                font-size: 20px;
            }

            .dash-count {
                font-size: 40px;
            }

            .section-title {
                font-size: 22px;
            }

            .request-item {
                padding: 20px 15px;
            }

            .request-header {
                flex-direction: column;
            }

            .client-info strong {
                font-size: 18px;
            }

            .actions {
                width: 100%;
                flex-direction: row;
                margin-top: 15px;
            }

            .btn-action {
                flex: 1;
                padding: 12px;
            }

            .status-badge {
                align-self: flex-start;
            }
        }

        @media (max-width: 480px) {
            .logo {
                font-size: 18px;
            }

            .nav-links a {
                font-size: 13px;
                padding: 5px 10px;
            }

            .page-title {
                font-size: 20px;
            }

            .dash-card {
                padding: 20px 15px;
            }

            .dash-count {
                font-size: 36px;
            }

            .request-item {
                padding: 15px 12px;
            }

            .client-info strong {
                font-size: 16px;
            }

            .req-msg {
                padding: 12px;
                font-size: 14px;
            }

            .actions {
                flex-direction: column;
            }

            .btn-action {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <header>
        <a href="../main.php" class="logo">
            <img src="../img/logo.png" alt="Логотип">
            ЛинияСтиля
        </a>
        <div class="nav-links">
            <span>Здравствуйте, <?= htmlspecialchars($designer_name) ?>!</span>
            <a href="designer_portfolio_admin.php">Моё портфолио</a>
            <a href="logout.php" class="btn-logout">Выйти</a>
        </div>
    </header>

    <div class="container">
        <?php if ($error_message): ?>
            <div class="error-alert"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <h1 class="page-title">Кабинет дизайнера</h1>

        <div class="dashboard-grid">
            <a href="designer_portfolio_admin.php" class="dash-card">
                <div class="dash-icon"><i class="fas fa-images"></i></div>
                <div class="dash-title">Управление портфолио</div>
                <div class="dash-desc">Добавлять и удалять работы</div>
            </a>
            <div class="dash-card">
                <div class="dash-icon"><i class="fas fa-envelope-open-text"></i></div>
                <div class="dash-title">Новые заявки</div>
                <div class="dash-count"><?= (int)$new_requests_count ?></div>
                <div class="dash-desc">Ожидают вашего ответа</div>
            </div>
        </div>

        <h2 class="section-title">
            <i class="fas fa-inbox"></i>
            Все заявки
        </h2>

        <?php if (empty($requests)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Заявок пока нет</p>
            </div>
        <?php else: ?>
            <?php foreach ($requests as $req): ?>
                <div class="request-item">
                    <div class="request-header">
                        <div class="client-info">
                            <!-- Безопасный вывод имени из JOIN-запроса -->
                            <strong><?= htmlspecialchars($req['client_name_from_db'] ?: 'Гость') ?></strong>
                            <span class="req-date">
                                <i class="far fa-clock"></i>
                                <?= date('d.m.Y H:i', strtotime($req['created_at'])) ?>
                            </span>
                        </div>
                        <!-- Безопасный маппинг статусов для совместимости с PHP 7.4+ -->
                        <?php 
                        $status_map = [
                            'new' => 'Новая',
                            'accepted' => 'Принята',
                            'rejected' => 'Отклонена'
                        ];
                        $status_display = $status_map[$req['status']] ?? ucfirst(htmlspecialchars($req['status']));
                        ?>
                        <span class="status-badge status-<?= htmlspecialchars($req['status']) ?>">
                            <?= $status_display ?>
                        </span>
                    </div>

                    <div class="req-msg">
                        <?= nl2br(htmlspecialchars($req['message'])) ?>
                    </div>

                    <div class="contact-info">
                        <div>
                            <i class="fas fa-envelope"></i>
                            <?= htmlspecialchars($req['client_email'] ?? 'Не указан') ?>
                        </div>
                        <?php if (!empty($req['client_phone'])): ?>
                            <div>
                                <i class="fas fa-phone"></i>
                                <?= htmlspecialchars($req['client_phone']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($req['status'] === 'new'): ?>
                        <div class="actions">
                            <form method="POST" onsubmit="return confirm('Вы уверены, что хотите принять эту заявку?');">
                                <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                                <input type="hidden" name="action" value="accept">
                                <button type="submit" class="btn-action btn-accept">
                                    <i class="fas fa-check"></i> Принять
                                </button>
                            </form>
                            <form method="POST" onsubmit="return confirm('Вы уверены, что хотите отклонить эту заявку?');">
                                <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="btn-action btn-reject">
                                    <i class="fas fa-times"></i> Отклонить
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>

</html>