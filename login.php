<?php
session_start();

// Если пользователь уже авторизован, отправляем его в профиль
if (isset($_SESSION['user'])) {
    header('Location: profile.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Простая проверка для теста (логин: admin, пароль: 123)
    if (isset($_POST['login']) && $_POST['login'] === 'admin' && isset($_POST['pass']) && $_POST['pass'] === '123') {
        // Записываем данные в сессию (как на Рисунке 1 в отчете)
        $_SESSION['user'] = ['id' => 1, 'name' => 'admin'];
        
        // Примечание: здесь специально НЕТ session_regenerate_id(true)
        
        header('Location: profile.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход в систему</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f0f2f5; margin: 0; }
        .login-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 300px; }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        .nav { text-align: center; margin-top: 15px; }
        .nav a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Вход в личный кабинет</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <input type="text" name="login" placeholder="Логин (admin)" required>
            </div>
            <div class="form-group">
                <input type="password" name="pass" placeholder="Пароль (123)" required>
            </div>
            <button type="submit">Войти</button>
        </form>
        <div class="nav">
            <a href="index.php">На главную</a>
        </div>
    </div>
</body>
</html>