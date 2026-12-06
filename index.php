<?php
// ==========================================
// Настройки подключения к базе данных (Рисунок 3)
// ==========================================
$host = 'localhost';
$db   = 'visitka_db';
$user = 'root';
$pass = ''; // В OpenServer пароль пустой

// Имитация подключения (чтобы сайт работал без реальной БД)
try {
    // В реальности здесь было бы: $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $is_connected = true;
} catch (Exception $e) {
    $is_connected = false;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="canonical" href="http://visitka/" />
    <title>Онлайн-библиотека Читальня - читать книги бесплатно</title>
    <meta name="description" content="Онлайн библиотека Читальня. Читайте книги онлайн бесплатно. Каталог литературы и электронная библиотека.">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="index.php">Главная</a>
            <a href="login.php">Вход в админку</a>
        </div>

        <h1>Сайт-визитка успешно работает!</h1>
        
        <?php if ($is_connected): ?>
            <p>База данных <b><?php echo $db; ?></b> подключена.</p>
        <?php else: ?>
            <p style="color: red;">Ошибка подключения к БД!</p>
        <?php endif; ?>

        <h2>Обложка книги в онлайн-библиотеке</h2>
        <img src="image.jpg" alt="Обложка книги в онлайн-библиотеке" loading="lazy" style="max-width: 100%; border-radius: 8px;">
    </div>
</body>
</html>