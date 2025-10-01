<?php
require_once('config.php');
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