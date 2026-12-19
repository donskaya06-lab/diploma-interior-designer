<?php
session_start();
$_SESSION = [];       // Очищаем массив данных
session_destroy();   // Удаляем файл сессии
header('Location: ../auto.php');
exit;
?>