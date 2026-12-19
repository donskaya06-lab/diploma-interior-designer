<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');
$response = ['success' => false, 'message' => '', 'redirect' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $response['message'] = 'Заполните все поля';
    } else {
        try {
            // Запрашиваем данные пользователя
            $stmt = $pdo->prepare("SELECT id, name, password, role FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Проверяем пароль
            if ($user && password_verify($password, $user['password'])) {
                
                // Проверяем роль перед созданием сессии
                $role = $user['role'];

                if ($role === 'designer') {
                    // это дизайнер — пускаем в кабинет дизайнера
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['role'] = $role;
                    
                    $response['success'] = true;
                    $response['message'] = 'Вход выполнен успешно';
                    $response['redirect'] = 'php/designer_dashboard.php';
                    
                } elseif ($role === 'user') {
                    // это пользователь — пускаем в личный кабинет заказчика
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['role'] = $role;
                    
                    $response['success'] = true;
                    $response['message'] = 'Вход выполнен успешно';
                    $response['redirect'] = 'user.php';
                    
                } else {
                    // Если роль неизвестна, то блокируем вход
                    $response['message'] = 'Доступ запрещен для этой учетной записи.';
                }

            } else {
                $response['message'] = 'Неверный email или пароль';
            }
        } catch (PDOException $e) {
            error_log("Login Error: " . $e->getMessage());
            $response['message'] = 'Ошибка сервера. Попробуйте позже.';
        }
    }
} else {
    $response['message'] = 'Доступ запрещен';
}

echo json_encode($response);
exit;
?>