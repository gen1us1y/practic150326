<?php
require 'db.php';
session_start();

$message = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $employee_name = trim($_POST['employee_name']);
    $course = $_POST['course'];
    $dates = trim($_POST['dates']);
    $comment = trim($_POST['comment']);
    
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

    $sql = "INSERT INTO training_requests (user_id, employee_name, course, dates, comment) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    try {
        $stmt->execute([$user_id, $employee_name, $course, $dates, $comment]);
        $success = "Ваша заявка успешно отправлена!";
    } catch (PDOException $e) {
        $message = "Ошибка: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заявка на обучение</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="form-page">
    <div class="form-container">
        <h2>Заявка на обучение</h2>
        
        <?php if($success): ?>
            <p style="color: green; text-align: center;"><?php echo $success; ?></p>
        <?php endif; ?>
        <?php if($message): ?>
            <p style="color: red; text-align: center;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>ФИО Сотрудника</label>
                <input type="text" name="employee_name" required value="<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>">
            </div>
            <div class="form-group">
                <label>Курс</label>
                <select name="course" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd;">
                    <option value="admin">Администрирование сетей</option>
                    <option value="dev">Разработка ПО</option>
                    <option value="design">Графический дизайн</option>
                    <option value="basic">Базовые навыки работы с ПК</option>
                </select>
            </div>
            <div class="form-group">
                <label>Желаемые даты</label>
                <input type="text" name="dates" placeholder="ДД.ММ.ГГГГ - ДД.ММ.ГГГГ">
            </div>
            <div class="form-group">
                <label>Комментарий</label>
                <textarea name="comment" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd; height: 80px;"></textarea>
            </div>
            <button type="submit" class="btn-submit">Отправить заявку</button>
        </form>
    </div>
</body>
</html>