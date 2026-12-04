
<?php
require_once 'config/database.php';


$sql = "SELECT
            cars.*,
            brands.name AS brand_name
        FROM cars
        INNER JOIN brands ON cars.brand_id = brands.id
        WHERE 1=1";

$params = [];

if (!empty($_GET['brand_id'])) {
    $sql .= " AND cars.brand_id = ?";
    $params[] = $_GET['brand_id'];
}

if (!empty($_GET['model'])) {
    $sql .= " AND cars.model LIKE ?";
    $params[] = '%' . $_GET['model'] . '%';
}

if (!empty($_GET['min_price'])) {
    $sql .= " AND cars.price >= ?";
    $params[] = $_GET['min_price'];
}

if (!empty($_GET['max_price'])) {
    $sql .= " AND cars.price <= ?";
    $params[] = $_GET['max_price'];
}

if (!empty($_GET['year'])) {
    $sql .= " AND cars.year = ?";
    $params[] = $_GET['year'];
}

if (!empty($_GET['fuel_type'])) {
    $sql .= " AND cars.fuel_type = ?";
    $params[] = $_GET['fuel_type'];
}

$sort = $_GET['sort'] ?? 'newest';

switch ($sort) {
    case 'price_asc':
        $sql .= " ORDER BY cars.price ASC";
        break;

    case 'price_desc':
        $sql .= " ORDER BY cars.price DESC";
        break;

    case 'year_desc':
        $sql .= " ORDER BY cars.year DESC";
        break;

    default:
        $sql .= " ORDER BY cars.id DESC";
        break;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Получаем марки для фильтра
$brands = $pdo->query(
    "SELECT id, name FROM brands ORDER BY name"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог автомобилей — AutoMarket</title>

    <style>
        body {
            background: #101827;
            color: white;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #f97316;
        }

        .top {
            text-align: center;
            margin: 25px;
        }

        a {
            color: #fb923c;
            text-decoration: none;
        }

        .button {
            background: #f97316;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
        }

        .cars {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            max-width: 1100px;
            margin: 30px auto;
        }

        .car {
            background: #1e293b;
            padding: 20px;
            border-radius: 12px;
        }

        .price {
            color: #fb923c;
            font-size: 22px;
            font-weight: bold;
        }

        .info {
            color: #cbd5e1;
            line-height: 1.8;
        }

.search-box {
    max-width: 1100px;
    margin: 30px auto;
    padding: 25px;
    background: #1e293b;
    border-radius: 12px;
}

.search-box h2 {
    color: #f97316;
    margin-bottom: 20px;
}

.search-box form {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 12px;
    align-items: end;
}

.search-box label {
    color: white;
    display: block;
}

.search-box input,
.search-box select {
    width: 100%;
    padding: 11px;
    border-radius: 6px;
    border: none;
}

.search-box button {
    padding: 12px;
    background: #f97316;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.search-box a {
    color: #fb923c;
    text-align: center;
    padding: 12px;
}

    </style>
</head>

<body>

<h1>Каталог автомобилей AutoMarket</h1>

<div class="top">
    <a class="button" href="add_car.php">+ Добавить автомобиль</a>
    <a href="index.php" style="margin-left: 15px;">На главную</a>
</div>

<div class="search-box">

    <h2>Поиск автомобиля</h2>

    <form method="GET">

        <label>Марка автомобиля</label>
        <select name="brand_id">
            <option value="">Все марки</option>

            <?php foreach ($brands as $brand): ?>
                <option value="<?= $brand['id'] ?>"
                    <?= (($_GET['brand_id'] ?? '') == $brand['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($brand['name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Модель</label>
        <input type="text" name="model"
               placeholder="Например, A4"
               value="<?= htmlspecialchars($_GET['model'] ?? '') ?>">

        <label>Минимальная цена (€)</label>
        <input type="number" name="min_price" min="0"
               value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>">

        <label>Максимальная цена (€)</label>
        <input type="number" name="max_price" min="0"
               value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>">

        <label>Год выпуска</label>
        <input type="number" name="year" min="1900" max="2100"
               value="<?= htmlspecialchars($_GET['year'] ?? '') ?>">

        <label>Тип топлива</label>
        <select name="fuel_type">
            <option value="">Любое</option>
            <?php
            $fuelTypes = ['Бензин', 'Дизель', 'Газ', 'Гибрид', 'Электро'];
            foreach ($fuelTypes as $fuel):
            ?>
                <option value="<?= $fuel ?>"
                    <?= (($_GET['fuel_type'] ?? '') === $fuel) ? 'selected' : '' ?>>
                    <?= $fuel ?>
                </option>
            <?php endforeach; ?>
        </select>
<div>
    <label>Сортировка:</label>
    <select name="sort">
        <option value="newest">Сначала новые объявления</option>
        <option value="price_asc">Сначала дешевле</option>
        <option value="price_desc">Сначала дороже</option>
        <option value="year_desc">Сначала новее по году</option>
    </select>
</div>

        <button type="submit">Найти автомобиль</button>

        <a href="catalog.php">Сбросить фильтры</a>

    </form>

</div>

<div class="car">

    <?php if (count($cars) > 0): ?>

        <?php foreach ($cars as $car): ?>

            <div class="car">

            <?php if (!empty($car['image']) && file_exists(__DIR__ . '/uploads/' . $car['image'])): ?>

    <img src="uploads/<?= htmlspecialchars($car['image']) ?>"
         alt="<?= htmlspecialchars($car['brand_name'] . ' ' . $car['model']) ?>"
         style="width: 100%; height: 220px; object-fit: cover; border-radius: 10px;">

<?php else: ?>

    <div style="width: 100%; height: 220px; background: #334155;
                display: flex; align-items: center; justify-content: center;
                color: white; border-radius: 10px;">
        Фото отсутствует
    </div>

<?php endif; ?>
                <h2>
                    <?= htmlspecialchars($car['brand_name']) ?>
                    <?= htmlspecialchars($car['model']) ?>
                </h2>

                <p class="price">
                    <?= number_format((float)$car['price'], 2, '.', ' ') ?> €
                </p>

                <div class="info">
                    <p>Год: <?= htmlspecialchars($car['year']) ?></p>
                    <p>Топливо: <?= htmlspecialchars($car['fuel_type']) ?></p>
                    <p>Коробка: <?= htmlspecialchars($car['transmission']) ?></p>
                    <p>Пробег: <?= number_format((int)$car['mileage'], 0, '.', ' ') ?> км</p>
                </div>

                <a href="car.php?id=<?= $car['id'] ?>" class="car-link">
        Подробнее об автомобиле
    </a>
                <p>
                    <?= nl2br(htmlspecialchars($car['description'] ?? '')) ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Пока автомобилей нет.</p>

    <?php endif; ?>

</div>

</body>
</html>
