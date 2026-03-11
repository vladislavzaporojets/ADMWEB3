<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'u82276');
define('DB_PASS', 'ваш_реальный_пароль'); // вставьте ваш пароль
define('DB_NAME', 'u82276');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>