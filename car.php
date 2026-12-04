
<?php
session_start();
require_once 'config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Автомобиль не найден');
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("
    SELECT cars.*, brands.name AS brand_name, users.username
    FROM cars
    INNER JOIN brands ON cars.brand_id = brands.id
    INNER JOIN users ON cars.user_id = users.id
    WHERE cars.id = ?
");

$stmt->execute([$id]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    die('Автомобиль не найден');
}

$isOwner = isset($_SESSION['user_id'])
    && $_SESSION['user_id'] == $car['user_id'];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?> — AutoMarket</title>

    <style>
        body {
            background: #0f172a;
            color: white;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: 30px auto;
            background: #1e293b;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            color: #f97316;
        }

        .price {
            color: #f97316;
            font-size: 28px;
            font-weight: bold;
            margin: 20px 0;
        }

        .info {
            line-height: 2;
        }

        a {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 22px;
    background: #f97316;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
}

a:hover {
    background: #ea580c;
    transform: translateY(-2px);
}
    </style>
</head>
<body>

<div class="container">

    <h1>
        <?= htmlspecialchars($car['brand_name']) ?>
        <?= htmlspecialchars($car['model']) ?>
    </h1>

    <?php if (!empty($car['image']) && file_exists(__DIR__ . '/uploads/' . $car['image'])): ?>

        <img src="uploads/<?= htmlspecialchars($car['image']) ?>"
             alt="<?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?>"
             style="width: 100%; max-height: 450px;
                    object-fit: cover; border-radius: 12px;
                    margin: 20px 0;">

    <?php else: ?>

        <p style="color: #94a3b8; margin: 20px 0;">
            Фотография автомобиля отсутствует.
        </p>

    <?php endif; ?>

    <div class="price">
        <?= number_format((float)$car['price'], 0, '.', ' ') ?> €
    </div>

    <div class="info">
        <p><strong>Год выпуска:</strong> <?= htmlspecialchars($car['year']) ?></p>
        <p><strong>Топливо:</strong> <?= htmlspecialchars($car['fuel_type']) ?></p>
        <p><strong>Коробка передач:</strong> <?= htmlspecialchars($car['transmission']) ?></p>
        <p><strong>Пробег:</strong> <?= number_format((int)$car['mileage'], 0, '.', ' ') ?> км</p>
        <p><strong>Продавец:</strong> <?= htmlspecialchars($car['username']) ?></p>
        <p><strong>Описание:</strong> <?= nl2br(htmlspecialchars($car['description'] ?? 'Описание отсутствует')) ?></p>
    </div>

    <a href="catalog.php">← Вернуться в каталог</a>

    <?php if ($isOwner): ?>
        <a href="edit_car.php?id=<?= (int)$car['id'] ?>"
   style="
       background: #2563eb;
       color: white;
       padding: 12px 22px;
       border-radius: 8px;
       text-decoration: none;
       display: inline-block;
       margin-top: 15px;
   ">
    Редактировать объявление
</a>
    <form action="delete_car.php" method="POST"
          onsubmit="return confirm('Вы действительно хотите удалить объявление?');">

        <input type="hidden" name="car_id"
               value="<?= (int)$car['id'] ?>">

        <button type="submit" style="
            margin-top: 15px;
            padding: 12px 22px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        ">
            Удалить объявление
        </button>

    </form>
<?php endif; ?>
</div>

</body>
</html>
