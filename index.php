<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>ООО «Вектор» - Главная</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="container header-content">
            <div class="logo">ООО «Вектор»</div>
            <nav class="nav-menu">
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="training.php">Обучение</a></li>
                    <?php if($is_logged_in): ?>
                        <li><span style="color: #3498db;">Привет, <?php echo $user_name; ?></span></li>
                        <li><a href="logout.php" style="color: #e74c3c;">Выход</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Вход</a></li>
                        <li><a href="register.php">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <section class="about-section">
        <div class="container">
            <h1>Добро пожаловать в ООО «Вектор»</h1>
            <p>Мы предоставляем образовательные услуги в сфере IT, администрируем сети, разрабатываем ПО и создаем графический дизайн.</p>
        </div>
    </section>

    <section class="news-section">
        <div class="container">
            <h2>Новости компании</h2>
            <div class="news-grid">
                <article class="news-card">
                    <img src="https://python-scripts.com/wp-content/uploads/2018/07/kursy-python-dlja-novichkov-i-ne-tolko-1.jpg" alt="Обучение">
                    <div class="news-content">
                        <h3>Новый курс по Python</h3>
                        <p>Открыт набор сотрудников на базовый курс программирования.</p>
                        <a href="#" class="btn-more">Подробнее &rarr;</a>
                    </div>
                </article>
                <article class="news-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQu3rFVuG7EpnHgrQGd1TEMrfL82oDx1gS0jQ&s" alt="Сети">
                    <div class="news-content">
                        <h3>Обновление серверов</h3>
                        <p>Плановое техническое обслуживание состоится в выходные.</p>
                        <a href="#" class="btn-more">Подробнее &rarr;</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <footer>
        <div class="container footer-content">
            <div class="footer-col">
                <h3>Контакты</h3>
                <p>Телефон: +7 (999) 000-00-00</p>
                <p>Email: info@vector-it.ru</p>
            </div>
            <div class="footer-col">
                <h3>Меню</h3>
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="training.php">Заявка на обучение</a></li>
                    <?php if($is_logged_in): ?>
                        <li><a href="logout.php">Выход</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Вход</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </footer>

</body>
</html>