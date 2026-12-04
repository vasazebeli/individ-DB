
<?php
session_start();
require_once 'config/database.php';
$totalCars = $pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

$totalBrands = $pdo->query("SELECT COUNT(*) FROM brands")->fetchColumn();

$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoMarket — Автомобильный портал</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            color: #222;
        }

        header {
            background: #101827;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #ff6b35;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        nav a:hover {
            color: #ff6b35;
        }

        .user {
            color: #ffb08d;
            margin-left: 20px;
        }

        .hero {
            background: linear-gradient(120deg, #101827, #263b59);
            color: white;
            padding: 100px 8%;
            text-align: center;
        }

        .hero h1 {
            font-size: 44px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            color: #d0d7e2;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            background: #ff6b35;
            color: white;
            padding: 15px 30px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            margin: 5px;
        }

        .btn:hover {
            background: #e65320;
        }

        .section {
            padding: 60px 8%;
            text-align: center;
        }

        .section h2 {
            font-size: 30px;
            margin-bottom: 35px;
        }

        .features {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .feature {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 260px;
            box-shadow: 0 3px 15px #00000010;
        }

        .feature h3 {
            margin-bottom: 15px;
            color: #ff6b35;
        }

        footer {
            background: #101827;
            color: white;
            text-align: center;
            padding: 25px;
        }
        .stats {
    max-width: 1100px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    padding: 0 20px;
}

.stat-card {
    background: #1e293b;
    padding: 30px;
    text-align: center;
    border-radius: 12px;
    border-bottom: 4px solid #f97316;
    transition: 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-card h2 {
    color: #f97316;
    font-size: 35px;
    margin-bottom: 10px;
}

.stat-card p {
    color: white;
    font-size: 16px;
}

@media (max-width: 600px) {
    .stats {
        grid-template-columns: 1fr;
    }
}
    </style>
</head>

<body>

<header>

    <div class="logo">AutoMarket</div>

    <nav>
        <a href="index.php">Главная</a>
        <a href="catalog.php">Каталог</a>
         <a href="contacts.php">Контакты</a>
        <a href="about.php">О нас</a>

        <?php if ($isLoggedIn): ?>

            <a href="add_car.php">Добавить автомобиль</a>

            <span class="user">
                Привет, <?= htmlspecialchars($_SESSION['username']) ?>!
            </span>

            <a href="my_cars.php">Мои объявления</a>
          
            <?php if ($_SESSION['role'] === 'admin'): ?>
    <a href="admin_messages.php">Сообщения пользователей</a>
<?php endif; ?>
          
<a href="logout.php">Выйти</a>

        <?php else: ?>

            <a href="login.php">Войти</a>
            <a href="register.php">Регистрация</a>

        <?php endif; ?>

    </nav>

</header>

<section class="hero">

    <h1>Найди автомобиль своей мечты!</h1>

    <p>
        Покупай, продавай и выбирай автомобили
        на удобной автомобильной платформе.
    </p>

    <a href="catalog.php" class="btn">Смотреть автомобили</a>

    <?php if ($isLoggedIn): ?>

        <a href="add_car.php" class="btn">Продать автомобиль</a>

    <?php else: ?>

        <a href="register.php" class="btn">Создать аккаунт</a>

    <?php endif; ?>

</section>

<section class="stats">

    <div class="stat-card">
        <h2><?= $totalCars ?></h2>
        <p>Автомобилей</p>
    </div>

    <div class="stat-card">
        <h2><?= $totalUsers ?></h2>
        <p>Пользователей</p>
    </div>

    <div class="stat-card">
        <h2><?= $totalBrands ?></h2>
        <p>Марок автомобилей</p>
    </div>

</section>

<section class="section">

    <h2>Почему AutoMarket?</h2>

    <div class="features">

        <div class="feature">
            <h3>Большой выбор</h3>
            <p>Разнообразные марки и модели автомобилей.</p>
        </div>

        <div class="feature">
            <h3>Удобный поиск</h3>
            <p>Быстрый поиск автомобиля по параметрам.</p>
        </div>

        <div class="feature">
            <h3>Личный кабинет</h3>
            <p>Управление собственными объявлениями.</p>
        </div>

    </div>

</section>

<footer>
    <p>© 2026 AutoMarket. Все права защищены.</p>
</footer>

</body>
</html>
