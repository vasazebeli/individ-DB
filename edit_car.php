
<?php
session_start();
require_once 'config/database.php';

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Получаем ID автомобиля
$id = $_GET['id'] ?? $_POST['id'] ?? 0;

if (!is_numeric($id) || (int)$id <= 0) {
    die('Неверный ID автомобиля');
}

$id = (int)$id;

// Получаем автомобиль только текущего пользователя
$stmt = $pdo->prepare("
    SELECT * FROM cars
    WHERE id = ? AND user_id = ?
");
$stmt->execute([$id, $_SESSION['user_id']]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    die('Автомобиль не найден или у вас нет прав на его редактирование');
}

// Получаем список марок
$brands = $pdo->query(
    "SELECT id, name FROM brands ORDER BY name"
)->fetchAll(PDO::FETCH_ASSOC);

// Сохраняем изменения
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $brand_id = (int)$_POST['brand_id'];
    $model = trim($_POST['model']);
    $year = (int)$_POST['year'];
    $price = (float)$_POST['price'];
    $fuel_type = $_POST['fuel_type'];
    $transmission = $_POST['transmission'];
    $mileage = (int)$_POST['mileage'];
    $description = trim($_POST['description']);
// Сохраняем старую фотографию
    $oldImage = $car['image'];
    $image = $oldImage;

// Если пользователь выбрал новую фотографию
if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        die('Ошибка загрузки фотографии');
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $imageInfo = getimagesize($_FILES['image']['tmp_name']);

    if (!$imageInfo || !in_array($imageInfo['mime'], $allowedTypes, true)) {
        die('Разрешены только JPG, PNG и WEBP фотографии');
    }

    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
        die('Размер фотографии не должен превышать 5 МБ');
    }

    $extension = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ][$imageInfo['mime']];

    $fileName = bin2hex(random_bytes(16)) . '.' . $extension;
    $uploadPath = __DIR__ . '/uploads/' . $fileName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
        die('Не удалось сохранить фотографию');
    }

    $image = $fileName;
}
    if ($model === '' || $year <= 0 || $price <= 0 || $mileage < 0) {
        die('Проверьте правильность заполнения полей');
    }

    $update = $pdo->prepare("
    UPDATE cars SET
        brand_id = ?,
        model = ?,
        year = ?,
        price = ?,
        fuel_type = ?,
        transmission = ?,
        mileage = ?,
        description = ?,
        image = ?
    WHERE id = ? AND user_id = ?
");

    $update->execute([
    $brand_id,
    $model,
    $year,
    $price,
    $fuel_type,
    $transmission,
    $mileage,
    $description,
    $image,
    $id,
    $_SESSION['user_id']
]);
// Удаляем старую фотографию, если она была заменена
if (!empty($oldImage) && $oldImage !== $image) {

    $oldImagePath = __DIR__ . '/uploads/' . basename($oldImage);

    if (is_file($oldImagePath)) {
        unlink($oldImagePath);
    }
}
    header("Location: car.php?id=" . $id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование автомобиля — AutoMarket</title>

    <style>
        body {
            background: #0f172a;
            color: white;
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: 30px auto;
            background: #1e293b;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            color: #f97316;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            box-sizing: border-box;
            border: none;
            border-radius: 6px;
        }

        button {
            margin-top: 25px;
            padding: 13px 22px;
            background: #f97316;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Редактирование автомобиля</h1>

    <form method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $id ?>">

        <label>Марка автомобиля:</label>
        <select name="brand_id" required>
            <?php foreach ($brands as $brand): ?>
                <option value="<?= $brand['id'] ?>"
                    <?= $brand['id'] == $car['brand_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($brand['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Модель:</label>
        <input type="text" name="model"
               value="<?= htmlspecialchars($car['model']) ?>" required>

        <label>Год выпуска:</label>
        <input type="number" name="year"
               value="<?= $car['year'] ?>" required>

        <label>Цена (€):</label>
        <input type="number" step="0.01" name="price"
               value="<?= $car['price'] ?>" required>

        <label>Тип топлива:</label>
        <select name="fuel_type" required>
            <?php foreach (['Бензин', 'Дизель', 'Газ', 'Гибрид', 'Электро'] as $fuel): ?>
                <option value="<?= $fuel ?>"
                    <?= $fuel == $car['fuel_type'] ? 'selected' : '' ?>>
                    <?= $fuel ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Коробка передач:</label>
        <select name="transmission" required>
            <?php foreach (['Механика', 'Автомат', 'Робот', 'Вариатор'] as $gear): ?>
                <option value="<?= $gear ?>"
                    <?= $gear == $car['transmission'] ? 'selected' : '' ?>>
                    <?= $gear ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Пробег (км):</label>
        <input type="number" name="mileage"
               value="<?= $car['mileage'] ?>" required>

        <label>Описание:</label>
<textarea name="description" rows="5"><?= htmlspecialchars($car['description'] ?? '') ?></textarea>

<label>Текущая фотография:</label>

<?php if (!empty($car['image']) && file_exists(__DIR__ . '/uploads/' . $car['image'])): ?>

    <img src="uploads/<?= htmlspecialchars($car['image']) ?>"
         alt="Фотография автомобиля"
         style="width: 100%; max-height: 250px;
                object-fit: cover; border-radius: 10px;
                margin-top: 10px;">

<?php else: ?>

    <p>Фотография отсутствует</p>

<?php endif; ?>

<label>Выбрать новую фотографию:</label>
<input type="file" name="image" accept="image/jpeg,image/png,image/webp">

<button type="submit">Сохранить изменения</button>

    </form>

</div>

</body>
</html>
