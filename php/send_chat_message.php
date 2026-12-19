<?php
session_start();
require_once 'db.php';

// Устанавливаем заголовок JSON в самом начале
header('Content-Type: application/json; charset=utf-8');

// 1. Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Необходима авторизация'], JSON_UNESCAPED_UNICODE);
    exit;
}

$user_id = $_SESSION['user_id'];
$req_id = intval($_POST['request_id'] ?? 0);
$message = trim($_POST['message'] ?? '');

// 2. Валидация входных данных
if ($req_id <= 0 || $message === '') {
    echo json_encode(['success' => false, 'message' => 'Некорректные данные'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // 3. Проверка прав: пользователь является либо клиентом, либо дизайнером этой заявки
    $stmt = $pdo->prepare("
        SELECT id FROM service_requests 
        WHERE id = ? AND (client_id = ? OR designer_id = ?)
    ");
    $stmt->execute([$req_id, $user_id, $user_id]);

    if ($stmt->fetch()) {
        // 4. Вставка сообщения (добавил явное указание created_at для надежности)
        $insertStmt = $pdo->prepare("
            INSERT INTO chat_messages (request_id, sender_id, message, created_at) 
            VALUES (?, ?, ?, NOW())
        ");
        $insertStmt->execute([$req_id, $user_id, $message]);
        
        echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['success' => false, 'message' => 'Нет доступа к этой заявке'], JSON_UNESCAPED_UNICODE);
    }
} catch (PDOException $e) {
    // Логируем ошибку на сервере, а клиенту отдаем безопасный ответ
    error_log("Ошибка отправки сообщения в чате: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера при отправке'], JSON_UNESCAPED_UNICODE);
}