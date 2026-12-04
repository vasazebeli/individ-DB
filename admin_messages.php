
<?php
session_start();
require_once 'config/database.php';

// Проверяем, вошёл ли пользователь как администратор
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die('Доступ запрещён! Эта страница доступна только администратору.');
}

// Получаем все сообщения
$stmt = $pdo->query("
    SELECT * FROM messages
    ORDER BY created_at DESC
");

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сообщения — AutoMarket</title>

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
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #f97316;
            margin-bottom: 30px;
        }

        .message-card {
            background: #1e293b;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #f97316;
        }

        .message-card h2 {
            color: #f97316;
            margin-bottom: 15px;
        }

        .message-card p {
            margin-bottom: 10px;
            line-height: 1.5;
            color: #cbd5e1;
        }

        .date {
            color: #94a3b8;
            font-size: 13px;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: white;
            background: #f97316;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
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

    <a href="index.php" class="back">На главную</a>

    <h1>Сообщения пользователей (<?= count($messages) ?>)</h1>

    <?php if (count($messages) > 0): ?>

        <?php foreach ($messages as $msg): ?>

            <div class="message-card">

                <h2><?= htmlspecialchars($msg['subject']) ?></h2>

                <p>
                    <strong>Имя:</strong>
                    <?= htmlspecialchars($msg['name']) ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?= htmlspecialchars($msg['email']) ?>
                </p>

                <p>
                    <strong>Сообщение:</strong>
                    <?= nl2br(htmlspecialchars($msg['message'])) ?>
                </p>

                <p class="date">
                    <?= htmlspecialchars($msg['created_at']) ?>
                </p>

                <form action="delete_message.php" method="POST"
      onsubmit="return confirm('Вы действительно хотите удалить это сообщение?');">

    <input type="hidden" name="message_id"
           value="<?= (int)$msg['id'] ?>">

    <button type="submit"
            style="background: #ef4444; color: white;
                   border: none; padding: 10px 18px;
                   border-radius: 6px; cursor: pointer;">
        Удалить сообщение
    </button>

</form>
            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty">
            Пока сообщений нет.
        </div>

    <?php endif; ?>

</div>

</body>
</html>
