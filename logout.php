
<?php
session_start();

// Удаляем все данные сессии
$_SESSION = [];

// Уничтожаем сессию
session_destroy();

// Возвращаем пользователя на главную
header('Location: index.php');
exit;
