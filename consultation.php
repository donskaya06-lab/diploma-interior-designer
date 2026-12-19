<?php
// Обработка формы консультации
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'php/db.php';
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $success = false;
    $error_msg = '';

    if ($name && $email) {
        try {
            $stmt = $pdo->prepare("INSERT INTO consultations (name, email, phone, service, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $service, $message]);
            $success = true;
        } catch (PDOException $e) {
            $error_msg = 'Ошибка сохранения заявки. Попробуйте позже.';
        }
    } else {
        $error_msg = 'Заполните все обязательные поля.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            background-image: url('img/фон.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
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
        .form-container {
            width: 300px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .1);
            background-color: rgba(236, 230, 230, 0.479);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }
        input[type="text"],
        input[type="email"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #6c6d74;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #6c6d74;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #262e36;
        }
        .footer {
            background: linear-gradient(135deg, #262e36df, #6c6d74ab);
            color: #d3d1ce;
            font-size: 15px;
            margin-top: 50px;
        }
        .footer-container {
            max-width: 1200px;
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
        .footer-social a i {
            transition: transform 0.5s ease;
        }
        .footer-social a:hover i {
            transform: scale(1.2);
        }
        .footer-social a[href*="vk.com"] {
            background: linear-gradient(135deg, #4c75a8, #5d82b3);
        }
        .footer-social a[href*="vk.com"]:hover {
            background: linear-gradient(135deg, #3a5d8a, #4a6a9e);
            box-shadow: 0 0 15px rgba(76, 117, 168, 0.6);
        }
        .footer-social a[href*="ok.ru"] {
            background: linear-gradient(135deg, #ee8208, #f7a32e);
        }
        .footer-social a[href*="ok.ru"]:hover {
            background: linear-gradient(135deg, #d46a00, #e88a1a);
            box-shadow: 0 0 15px rgba(238, 130, 8, 0.6);
        }
        .contact-form input:focus,
        .contact-form textarea:focus {
            outline: 2px solid #262e36;
        }
        .contact-form button:hover {
            background: #6c6d74bb;
        }
    </style>
    <title>Консультация - ЛинияСтиля</title>
</head>
<body>
<header>
    <div class="logo">
        <a href="main.php"><img src="img/logo.png" alt="logo"></a>
        <h1>ЛинияСтиля</h1>
    </div>
    <nav>
        <a href="main.php">На главную</a>
    </nav>
</header>
<div class="form-container">
    <h2>Записаться на консультацию</h2>
    <form action="#" method="post">
        <label for="name">Ваше имя:</label>
        <input type="text" id="name" name="name" required placeholder="Иван Иванов">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required placeholder="example@example.com">
        <label for="phone">Телефон:</label>
        <input type="text" id="phone" name="phone" required placeholder="+7 (XXX) XXX XX XX">
        <label for="service">Выберите услугу:</label>
        <select id="service" name="service" required>
            <option value="">-- Выберите --</option>
            <option value="консультация">Консультация специалиста</option>
            <option value="анализ">Анализ ситуации</option>
            <option value="рекомендации">Получение рекомендаций</option>
        </select>
        <label for="message">Сообщение:</label>
        <textarea id="message" name="message" rows="4"></textarea>
        <button type="submit">Отправить заявку</button>
    </form>
</div>
</body>
</html>