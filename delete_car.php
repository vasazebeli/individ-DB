
<?php
session_start();
require_once 'config/database.php';

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Проверяем, что ID автомобиля передан
if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !isset($_POST['car_id']) ||
    !is_numeric($_POST['car_id'])) {
    header('Location: catalog.php');
    exit;
}

$car_id = (int) $_POST['car_id'];

// Получаем информацию об автомобиле текущего пользователя
$stmt = $pdo->prepare("
    SELECT image FROM cars
    WHERE id = ? AND user_id = ?
");

$stmt->execute([$car_id, $_SESSION['user_id']]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

// Если автомобиль не найден или принадлежит другому пользователю
if (!$car) {
    header('Location: catalog.php');
    exit;
}

// Удаляем только автомобиль текущего пользователя
$stmt = $pdo->prepare("
    DELETE FROM cars
    WHERE id = ? AND user_id = ?
");

$stmt->execute([$car_id, $_SESSION['user_id']]);

// Удаляем фотографию автомобиля с сервера
if (!empty($car['image'])) {

    $imagePath = __DIR__ . '/uploads/' . basename($car['image']);

    if (is_file($imagePath)) {
        unlink($imagePath);
    }
}

header('Location: catalog.php');
exit;
