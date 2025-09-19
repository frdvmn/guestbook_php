<?php
// Подключаем файл с базой данных
global $pdo;
require_once 'config.php';

// Если форма отправлена — сохраняем данные
if ($_POST) {
    $name = trim($_POST['name']);
    $message = trim($_POST['message']);

    if ($name && $message) {
        // Подготавливаем запрос — это защищает от SQL-инъекций!
        $stmt = $pdo->prepare("INSERT INTO messages (name, message) VALUES (?, ?)");
        $stmt->execute([$name, $message]);

        // Перезагружаем страницу, чтобы избежать повторной отправки
        header('Location: index.php');
        exit;
    } else {
        $error = "Пожалуйста, заполните все поля.";
    }
}

// Получаем все сообщения из базы
$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Гостевая книга</title>
    <style>
        body { font-family: Arial; margin: 40px; background: #f0f0f0; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; }
        .message { padding: 15px; border-bottom: 1px solid #eee; }
        .name { font-weight: bold; color: #333; }
        .date { font-size: 0.8em; color: #888; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0 15px; }
        button { padding: 10px 20px; background: #007BFF; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="container">
    <h1>Гостевая книга</h1>

    <!-- Форма для добавления сообщения -->
    <form method="POST">
        <?php if (isset($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <input type="text" name="name" placeholder="Ваше имя" required>
        <textarea name="message" rows="4" placeholder="Ваше сообщение" required></textarea>
        <button type="submit">Отправить</button>
    </form>

    <hr>

    <!-- Выводим все сообщения -->
    <h3>Сообщения (<?= count($messages) ?>):</h3>
    <?php if (empty($messages)): ?>
        <p>Пока нет сообщений. Будьте первым!</p>
    <?php else: ?>
        <?php foreach ($messages as $msg): ?>
            <div class="message">
                <div class="name"><?= htmlspecialchars($msg['name']) ?></div>
                <div><?= htmlspecialchars($msg['message']) ?></div>
                <div class="date"> <?= $msg['created_at'] ?></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>