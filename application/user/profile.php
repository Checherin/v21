<?php
// Временно включаем отображение ошибок для отладки (удалить после исправления!)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../../database/connect.php';
require_once '../auth/logic/check_auth.php';
require_once 'logic/validate_request.php';
require_once 'logic/request_process.php';

GoLogin(); // проверка авторизации пользователя

// Перенаправляем админа в админ–панель, чтобы он не мог попасть в юзерский профиль
if (isAdmin()) {
    header('Location: ../admin/index.php');
    exit();
}

$is_login = isLogin(); // Проверка авторизации
$is_admin = isAdmin(); // Проверка прав админа
$user_id = $_SESSION['user_id'];

// Получаем данные пользователя из сессии
$user_name = $_SESSION['user_name'];
$user_nickname = $_SESSION['user_nickname'];
$user_email = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет – DEKKO</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<header class="header">
    <div class="header_block">
        <!-- ЛЕВАЯ ЧАСТЬ: Логотип + основная навигация -->
        <div class="header_left">
            <h1 class="logo"><a href="../guest/index.php">DEKKO</a></h1>
            <nav class="nav_menu">
                <ul class="nav_spisok">
                    <li class="nav_li"><a href="../guest/index.php" class="button_nav">Главная</a></li>
                    <li class="nav_li"><a href="../guest/about.php" class="button_nav">О нас</a></li>
                    <li class="nav_li"><a href="../guest/gallery.php" class="button_nav">Галерея</a></li>
                    <li class="nav_li"><a href="../guest/services.php" class="button_nav">Услуги</a></li>
                    <li class="nav_li"><a href="../guest/contacts.php" class="button_nav">Контакты</a></li>
                </ul>
            </nav>
        </div>
        
        <!-- ПРАВАЯ ЧАСТЬ: Кнопки авторизации/профиля -->
        <div class="header_right">
            <?php if (!$is_login): ?>
                <a href="../auth/login.php" class="button_nav">Вход</a>
            <?php elseif ($is_admin): ?>
                <a href="../admin/index.php" class="button_nav">Админ-панель</a>
                <a href="../auth/logout.php" class="button_nav">Выход</a>
            <?php else: ?>
                <a href="../user/profile.php" class="button_use">Личный кабинет</a>
                <a href="../auth/logout.php" class="button_nav">Выход</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main>
    <section class="profile_section">
        <div class="profile_container">
            <h2 class="profile_title">Личный кабинет</h2>
            <!-- Верхний блок: слева инфо, справа форма -->
            <div class="profile_top_section">
                <!-- ЛЕВЫЙ БЛОК: информация о пользователе -->
                <?php include '../../components/forms/user/user_info_mini.php'; ?>

                <!-- ПРАВЫЙ БЛОК: форма создания заявки -->
                <div class="create_request_block">
                    <h3>Создать заявку на мебель</h3>
                    <p>
                        Заполните форму ниже, чтобы заказать мебель. Укажите название проекта и подробно опишите, 
                        какую мебель вы хотите: тип, размеры, материалы, цвет и другие пожелания.
                    </p>

                    <?php include '../../components/forms/user/form_for_profile.php'; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- НИЖНИЙ БЛОК: таблица своих заявок -->
    <section class="requests_section" id="my_requests" style="background-color: #f4f4f4; padding-top: 0;">
        <div class="requests_container">
            <?php include '../../components/forms/user/user_requests_table.php'; ?>
        </div>
    </section>
</main>

<?php include '../../components/footer.php'; ?>

</body>
</html>