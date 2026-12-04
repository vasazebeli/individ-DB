
<?php
session_start();
require_once 'config/database.php';

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Получаем объявления текущего пользователя
$stmt = $pdo->prepare("
    SELECT cars.*, brands.name AS brand_name
    FROM cars
    INNER JOIN brands ON cars.brand_id = brands.id
    WHERE cars.user_id = ?
    ORDER BY cars.id DESC
");

$stmt->execute([$_SESSION['user_id']]);
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои объявления — AutoMarket</title>

    <style>
        body {
            background: #0f172a;
            color: white;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
        }

        h1 {
            color: #f97316;
            margin-bottom: 25px;
        }

        .cars {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .car {
            background: #1e293b;
            padding: 22px;
            border-radius: 12px;
        }

        .car h2 {
            color: #f97316;
        }

        .price {
            font-size: 23px;
            font-weight: bold;
        }

        .info {
            line-height: 1.8;
            color: #cbd5e1;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 16px;
            background: #f97316;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .empty {
            background: #1e293b;
            padding: 25px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Мои объявления (<?= count($cars) ?>)</h1>

    <?php if (count($cars) > 0): ?>

        <div class="cars">

            <?php foreach ($cars as $car): ?>

                <div class="car">

                    <h2>
                        <?= htmlspecialchars($car['brand_name']) ?>
                        <?= htmlspecialchars($car['model']) ?>
                    </h2>

<?php if (!empty($car['image']) && file_exists(__DIR__ . '/uploads/' . $car['image'])): ?>

    <img src="uploads/<?= htmlspecialchars($car['image']) ?>"
         alt="<?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?>"
         style="width: 100%; height: 220px;
                object-fit: cover; border-radius: 10px;
                margin: 10px 0;">

<?php else: ?>

    <div style="height: 220px; background: #334155;
                display: flex; align-items: center;
                justify-content: center; color: white;
                border-radius: 10px; margin: 10px 0;">
        Фото отсутствует
    </div>

<?php endif; ?>

                    <p class="price">
                        <?= number_format((float)$car['price'], 0, '.', ' ') ?> €
                    </p>

                    <div class="info">
                        <p>Год: <?= htmlspecialchars($car['year']) ?></p>
                        <p>Топливо: <?= htmlspecialchars($car['fuel_type']) ?></p>
                        <p>Пробег: <?= number_format((int)$car['mileage'], 0, '.', ' ') ?> км</p>
                    </div>

                    <a href="car.php?id=<?= (int)$car['id'] ?>">
                        Подробнее
                    </a>

                    <a href="edit_car.php?id=<?= (int)$car['id'] ?>">
                        Редактировать
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty">
            У вас пока нет объявлений.
        </div>

    <?php endif; ?>

    <a href="index.php">← На главную</a>

</div>

</body>
</html>
