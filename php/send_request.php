<?php
// Убираем вывод ошибок в браузер для безопасности и чистоты JSON
// ini_set('display_errors', 1); 
// error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
session_start();

try {
    require_once 'db.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Недопустимый метод запроса.');
    }

    // Проверка авторизации
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Вы не авторизованы.');
    }

    $designer_id = intval($_POST['designer_id'] ?? 0);
    $message = trim($_POST['message'] ?? '');
    
    // Дополнительные поля из формы (если они есть)
    $client_phone = trim($_POST['client_phone'] ?? ''); 

    if (!$designer_id || !$message) {
        throw new Exception('Заполните ID дизайнера и сообщение.');
    }

    // Берем данные из сессии авторизованного пользователя
    $client_id = $_SESSION['user_id'];
    $client_name = $_SESSION['name'] ?? 'Гость';
    $client_email = ''; 

    // Получить email из базы для текущего пользователя
    $stmtUser = $pdo->prepare("SELECT email FROM users WHERE id = ?");
    $stmtUser->execute([$client_id]);
    $userData = $stmtUser->fetch();
    
    if ($userData && !empty($userData['email'])) {
        $client_email = $userData['email'];
    } else {
        // Если email не найден, используем заглушку, чтобы не нарушать целостность БД, 
        // но лучше бы такая ситуация не возникала при правильной регистрации
        $client_email = 'unknown@example.com'; 
    }

    // Проверка дизайнера
    $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'designer'");
    $stmt->execute([$designer_id]);
    if (!$stmt->fetch()) {
        throw new Exception('Выбранный дизайнер не найден.');
    }

    // Создание заявки
    $stmt = $pdo->prepare("
        INSERT INTO service_requests
        (client_id, designer_id, client_name, client_email, client_phone, message, status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, 'new', NOW())
    ");

    $stmt->execute([$client_id, $designer_id, $client_name, $client_email, $client_phone, $message]);

    echo json_encode(['success' => true, 'message' => 'Заявка успешно отправлена!'], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    // Логируем реальную ошибку на сервере (видит только админ/разработчик)
    error_log("Ошибка в send_request.php: " . $e->getMessage());
    
    // Пользователю отдаем безопасное сообщение без технических деталей
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Произошла ошибка при отправке заявки. Попробуйте позже.'], JSON_UNESCAPED_UNICODE);
}