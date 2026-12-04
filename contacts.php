

<?php
session_start();
require_once 'config/database.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        $error = 'Заполните все поля!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите правильный Email!';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO messages (name, email, subject, message)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([$name, $email, $subject, $message]);

        $success = 'Ваше сообщение успешно отправлено!';
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты — AutoMarket</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: white;
        }

        header {
            background: #1e293b;
            padding: 20px;
            text-align: center;
        }

        header h1 {
            color: #f97316;
        }

        nav {
            margin-top: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 12px;
        }

        nav a:hover {
            color: #f97316;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
        }

        .contact-box {
            background: #1e293b;
            padding: 35px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        h2 {
            color: #f97316;
            margin-bottom: 20px;
        }

        .contact-box p {
            margin: 15px 0;
            color: #cbd5e1;
            line-height: 1.6;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 13px;
            margin-bottom: 15px;
            border: none;
            border-radius: 6px;
            background: #334155;
            color: white;
            font-size: 15px;
        }

        .contact-form textarea {
            height: 130px;
            resize: vertical;
        }

        .contact-form button {
            background: #f97316;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .contact-form button:hover {
            background: #ea580c;
        }

        footer {
            background: #1e293b;
            text-align: center;
            padding: 20px;
            color: #94a3b8;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<header>
    <h1>AutoMarket</h1>

    <nav>
        <a href="index.php">Главная</a>
        <a href="catalog.php">Каталог</a>
        <a href="about.php">О нас</a>
        <a href="contacts.php">Контакты</a>
    </nav>
</header>

<div class="container">

    <div class="contact-box">
        <h2>Свяжитесь с нами</h2>
       
        <?php if ($success): ?>
    <p style="color: #22c55e; margin-bottom: 15px;">
        <?= htmlspecialchars($success) ?>
    </p>
<?php endif; ?>

<?php if ($error): ?>
    <p style="color: #ef4444; margin-bottom: 15px;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

        <p>
            Добро пожаловать на AutoMarket!
            Если у вас возникли вопросы или предложения,
            свяжитесь с нами.
        </p>

        <p><strong>Email:</strong> support@automarket.md</p>
        <p><strong>Телефон:</strong> +373 60 000 000</p>
        <p><strong>Адрес:</strong> Кишинёв, Республика Молдова</p>
    </div>

    <div class="contact-box">
        <h2>Напишите нам</h2>

        <form class="contact-form" action="#" method="POST">

            <input type="text" name="name"
                   placeholder="Ваше имя" required>

            <input type="email" name="email"
                   placeholder="Ваш Email" required>

            <input type="text" name="subject"
                   placeholder="Тема сообщения" required>

            <textarea name="message"
                      placeholder="Ваше сообщение..."
                      required></textarea>

            <button type="submit">Отправить сообщение</button>

        </form>
    </div>

</div>

<footer>
    © 2026 AutoMarket. Все права защищены.
</footer>

</body>
</html>
