<?php
require_once '../auth/logic/check_auth.php';

$is_login = isLogin();
$is_admin = isAdmin();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Галерея мебели DEKKO - примеры готовых работ по производству мебели на заказ. Фото кухонной, спальной, офисной мебели.">
    <meta name="keywords" content="галерея мебели, фото мебели, примеры мебели, готовая мебель, мебель фото">
    <title>Галерея мебели – DEKKO | Примеры готовых работ</title>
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
                    <li class="nav_li"><a href="../guest/gallery.php" class="button_use">Галерея</a></li>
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
                <a href="../user/profile.php" class="button_nav">Личный кабинет</a>
                <a href="../auth/logout.php" class="button_nav">Выход</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main>
    <!-- Вводная секция -->
    <section class="gallery_section gallery_voda_section">
        <div class="gallery_page_container">
            <h2 class="gallery_page_title">Галерея нашей мебели</h2>
            <p class="gallery_page_voda_text">
                Добро пожаловать в галерею готовых работ компании DEKKO. Здесь представлены примеры мебели на заказ, 
                которую мы изготовили для наших клиентов. Каждый проект демонстрирует наше качество производства мебели, 
                внимание к деталям и профессиональный подход к изготовлению мебели любой сложности.
            </p>
            <p class="gallery_page_voda_text">
                В нашей галерее вы найдете фото мебели для разных помещений: кухонная мебель, спальная мебель, 
                мебель для гостиной, детская мебель и офисная мебель. Все проекты выполнены на нашем производстве 
                с использованием качественных материалов и современных технологий изготовления мебели.
            </p>
        </div>
    </section>

    <!-- Секция с фотографиями -->
    <section class="gallery_section gallery_images_section">
        <div class="gallery_page_container">
            <h3 class="gallery_images_title">Примеры нашей мебели на заказ</h3>
            <div class="gallery_page_list">
                <div class="gallery_page_card">
                    <img src="../photo/gallery/gallery-1.webp" loading="lazy" alt="Современная кухонная мебель в стиле минимализм">
                    <p class="gallery_page_comment">Современная кухонная мебель в стиле минимализм</p>
                </div>
                <div class="gallery_page_card">
                    <img src="../photo/gallery/gallery-2.webp" loading="lazy" alt="Спальная мебель с встроенным шкафом">
                    <p class="gallery_page_comment">Уютная спальная мебель с встроенным шкафом</p>
                </div>
                <div class="gallery_page_card">
                    <img src="../photo/gallery/gallery-3.webp" loading="lazy" alt="Мебель для спальни с дизайнерской стенкой">
                    <p class="gallery_page_comment">Мебель для спальни с дизайнерской стенкой</p>
                </div>
                <div class="gallery_page_card">
                    <img src="../photo/gallery/gallery-4.webp" loading="lazy" alt="Детская мебель с функциональным хранением">
                    <p class="gallery_page_comment">Детская мебель с функциональным хранением</p>
                </div>
                <div class="gallery_page_card">
                    <img src="../photo/gallery/gallery-5.webp" loading="lazy" alt="Мебель для молодежной комнаты">
                    <p class="gallery_page_comment">Современная мебель для молодежной комнаты</p>
                </div>
                <div class="gallery_page_card">
                    <img src="../photo/gallery/gallery-6.webp" loading="lazy" alt="Офисная мебель с эргономичным столом">
                    <p class="gallery_page_comment">Офисная мебель с эргономичным рабочим столом</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../../components/footer.php'; ?>

</body>
</html>