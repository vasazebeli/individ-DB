
<?php
session_start();
require_once 'config/database.php';

// Проверяем права администратора
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die('Доступ запрещён!');
}

// Проверяем отправку формы
if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !isset($_POST['message_id']) ||
    !is_numeric($_POST['message_id'])) {
    header('Location: admin_messages.php');
    exit;
}

// Удаляем сообщение
$message_id = (int) $_POST['message_id'];

$stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
$stmt->execute([$message_id]);

header('Location: admin_messages.php');
exit;
