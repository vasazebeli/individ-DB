
<?php
session_start();

require_once 'config/database.php';

// Проверяем, вошёл ли пользователь
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';

try {
    // Получаем список марок автомобилей
    $brands = $pdo->query(
        "SELECT id, name FROM brands ORDER BY name"
    )->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $user_id = $_SESSION['user_id'];

        $brand_id = $_POST['brand_id'];
        $model = trim($_POST['model']);
        $year = $_POST['year'];
        $price = $_POST['price'];
        $fuel_type = $_POST['fuel_type'];
        $transmission = $_POST['transmission'];
        $mileage = $_POST['mileage'];
        $description = trim($_POST['description']);
$image = null;

if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Ошибка загрузки фотографии.');
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $imageInfo = getimagesize($_FILES['image']['tmp_name']);

    if (!$imageInfo || !in_array($imageInfo['mime'], $allowedTypes, true)) {
        throw new Exception('Разрешены только JPG, PNG и WEBP фотографии.');
    }

    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
        throw new Exception('Размер фотографии не должен превышать 5 МБ.');
    }

    $extension = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ][$imageInfo['mime']];

    $fileName = bin2hex(random_bytes(16)) . '.' . $extension;
    $uploadPath = __DIR__ . '/uploads/' . $fileName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
        throw new Exception('Не удалось сохранить фотографию.');
    }

    $image = $fileName;
}
        
$sql = "INSERT INTO cars
(user_id, brand_id, model, year, price, fuel_type,
 transmission, mileage, description, image)
VALUES
(:user_id, :brand_id, :model, :year, :price,
 :fuel_type, :transmission, :mileage, :description, :image)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':user_id' => $user_id,
            ':brand_id' => $brand_id,
            ':model' => $model,
            ':year' => $year,
            ':price' => $price,
            ':fuel_type' => $fuel_type,
            ':transmission' => $transmission,
            ':mileage' => $mileage,
            ':description' => $description,
            ':image' => $image
        ]);

        header('Location: catalog.php');
        exit;
    }

} catch (Exception $e) {
    $message = 'Ошибка: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить автомобиль</title>
    <style>
        body {
            background: #101827;
            color: white;
            font-family: Arial;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: #1e293b;
            padding: 25px;
            border-radius: 12px;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin: 8px 0 15px;
            box-sizing: border-box;
            border-radius: 6px;
            border: none;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #f97316;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        a {
            color: #fb923c;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Добавить автомобиль</h1>

    <?php if ($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Марка автомобиля</label>
        <select name="brand_id" required>
            <option value="">Выберите марку</option>

            <?php foreach ($brands as $brand): ?>
                <option value="<?= $brand['id'] ?>">
                    <?= htmlspecialchars($brand['name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Модель</label>
        <input type="text" name="model" required>

        <label>Год выпуска</label>
        <input type="number" name="year" min="1900" max="2100" required>

        <label>Цена (€)</label>
        <input type="number" name="price" step="0.01" min="0" required>

        <label>Тип топлива</label>
        <select name="fuel_type" required>
            <option value="Бензин">Бензин</option>
            <option value="Дизель">Дизель</option>
            <option value="Газ">Газ</option>
            <option value="Гибрид">Гибрид</option>
            <option value="Электро">Электро</option>
        </select>

        <label>Коробка передач</label>
        <select name="transmission" required>
            <option value="Механика">Механика</option>
            <option value="Автомат">Автомат</option>
        </select>

        <label>Пробег (км)</label>
        <input type="number" name="mileage" min="0" required>

        <label>Описание</label>
        <textarea name="description" rows="4"></textarea>
        <label>Фотография автомобиля:</label>

<input type="file"
       name="image"
       accept="image/jpeg,image/png,image/webp">

        <button type="submit">Добавить автомобиль</button>

    </form>

    <p><a href="index.php">Вернуться на главную</a></p>

</div>

</body>
</html>
