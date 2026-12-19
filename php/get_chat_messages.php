<?php
session_start();
require_once 'db.php';

// Устанавливаем заголовок JSON в самом начале
header('Content-Type: application/json; charset=utf-8');

// 1. Проверка авторизации: если пользователя нет в сессии, сразу возвращаем пустой массив
if (!isset($_SESSION['user_id'])) {
    echo json_encode([], JSON_UNESCAPED_UNICODE);
    exit;
}

$user_id = $_SESSION['user_id'];
$req_id = intval($_GET['request_id'] ?? 0);

if ($req_id <= 0) {
    echo json_encode([], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // 2. Проверяем, что пользователь имеет доступ к этой заявке 
    // (он либо клиент, либо назначенный дизайнер этой заявки)
    $stmt = $pdo->prepare("
        SELECT id FROM service_requests 
        WHERE id = ? AND (client_id = ? OR designer_id = ?)
    ");
    $stmt->execute([$req_id, $user_id, $user_id]);

    if ($stmt->fetch()) {
        // 3. Если доступ есть, забираем сообщения
        $msgStmt = $pdo->prepare("
            SELECT id, sender_id, message, created_at 
            FROM chat_messages 
            WHERE request_id = ? 
            ORDER BY created_at ASC
        ");
        $msgStmt->execute([$req_id]);
        
        // Отдаем сообщения
        echo json_encode($msgStmt->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
    } else {
        // Доступа нет - отдаем пустой массив (безопасность)
        echo json_encode([], JSON_UNESCAPED_UNICODE);
    }
} catch (PDOException $e) {
    // В случае ошибки БД логируем её и отдаем безопасный пустой ответ, 
    // чтобы не "ронять" AJAX-запрос на фронтенде сырым текстом ошибки
    error_log("Ошибка получения сообщений чата: " . $e->getMessage());
    echo json_encode([], JSON_UNESCAPED_UNICODE);
}