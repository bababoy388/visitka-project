<?php
session_start();

// Защита страницы: если пользователя нет в сессии, выкидываем на вход (как в Рисунке 2)
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .btn { display: inline-block; padding: 10px 20px; background: #dc3545; color: white; text-decoration: none; border-radius: 4px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Личный кабинет</h1>
        <p>Добро пожаловать, <b><?php echo htmlspecialchars($user['name']); ?></b>!</p>
        <p>Ваш ID в системе: <?php echo $user['id']; ?></p>
        <p>Это защищенная страница. Гости сюда попасть не могут.</p>
        
        <!-- Кнопка выхода (как в Рисунке 4) -->
        <a href="logout.php" class="btn">Выйти</a>
    </div>
</body>
</html>