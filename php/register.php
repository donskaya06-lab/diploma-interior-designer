<?php
require_once 'db.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user'; // Берем роль из формы

    // валидация
    if (empty($name) || empty($email) || empty($password)) {
        $response['message'] = 'Заполните все поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Некорректный email';
    } else {
        // Проверка email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $response['message'] = 'Пользователь с таким email уже существует';
        } else {
            // Хэшируем пароль и сохраняем
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            
            try {
                $stmt->execute([$name, $email, $hash, $role]);
                $response['success'] = true;
                $response['message'] = 'Регистрация успешна! Теперь вы можете войти.';
            } catch (PDOException $e) {
                $response['message'] = 'Ошибка базы данных';
            }
        }
    }
}

// Возвращаем ответ в формате JSON
header('Content-Type: application/json');
echo json_encode($response);
?>