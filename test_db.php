<?php

require_once 'config/database.php';

try {
    $pdo->query("SELECT 1");
    echo "Подключение к базе данных успешно!";
} catch (PDOException $e) {
    echo "Ошибка подключения: " . $e->getMessage();
}

?>