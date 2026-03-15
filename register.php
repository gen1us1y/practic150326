<?php
require 'db.php';
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $surname = trim($_POST['surname']);
    $name = trim($_POST['name']);
    $patronymic = trim($_POST['patronymic']);
    $passport = trim($_POST['passport']);
    $phone = trim($_POST['phone']);
    $birthdate = $_POST['birthdate'];
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if ($password !== $password_confirm) {
        $message = "Пароли не совпадают!";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->execute([$login]);
        if ($stmt->rowCount() > 0) {
            $message = "Такой логин уже занят!";
        } else {
            $sql = "INSERT INTO users (surname, name, patronymic, passport, phone, birthdate, login, password) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            try {
                $stmt->execute([$surname, $name, $patronymic, $passport, $phone, $birthdate, $login, $password]);
                header("Location: login.php?success=1");
                exit;
            } catch (PDOException $e) {
                $message = "Ошибка базы данных: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация - ООО «Вектор»</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="form-page">
    <div class="form-container">
        <h2>Регистрация в ЛК</h2>
        <?php if($message): ?>
            <p style="color: red; text-align: center;"><?php echo $message; ?></p>
        <?php endif; ?>
        
        <form action="" method="POST">
            <div class="form-group"><label>Фамилия</label><input type="text" name="surname" required></div>
            <div class="form-group"><label>Имя</label><input type="text" name="name" required></div>
            <div class="form-group"><label>Отчество</label><input type="text" name="patronymic"></div>
            <div class="form-group"><label>Паспортные данные</label><input type="text" name="passport" required></div>
            <div class="form-group"><label>Телефон</label><input type="tel" name="phone" required></div>
            <div class="form-group"><label>Дата рождения</label><input type="date" name="birthdate" required></div>
            <div class="form-group"><label>Логин</label><input type="text" name="login" required></div>
            <div class="form-group"><label>Пароль</label><input type="password" name="password" required></div>
            <div class="form-group"><label>Повтор пароля</label><input type="password" name="password_confirm" required></div>
            <button type="submit" class="btn-submit">Зарегистрироваться</button>
        </form>
        <p style="text-align: center; margin-top: 15px;">Есть аккаунт? <a href="login.php">Войти</a></p>
    </div>
</body>
</html>