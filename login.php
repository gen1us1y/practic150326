<?php
require 'db.php';
session_start();

$message = '';

// Если пользователь уже вошел, перенаправляем на главную
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();

    // Прямое сравнение паролей (без password_verify)
    if ($user && $password === $user['password']) {
        // Успешный вход
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'] . ' ' . $user['surname'];
        header("Location: index.php");
        exit;
    } else {
        $message = "Неверный логин или пароль";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход - ООО «Вектор»</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="form-page">
    <div class="form-container">
        <h2>Авторизация</h2>
        <?php if(isset($_GET['success'])): ?>
            <p style="color: green; text-align: center;">Регистрация успешна! Войдите.</p>
        <?php endif; ?>
        <?php if($message): ?>
            <p style="color: red; text-align: center;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Логин</label>
                <input type="text" name="login" required>
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-submit">Войти</button>
        </form>
        <p style="text-align: center; margin-top: 15px;">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
    </div>
</body>
</html>