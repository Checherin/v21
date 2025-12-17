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
<meta name="description" content="Услуги DEKKO - полный цикл производства мебели на заказ: дизайн, изготовление, доставка и монтаж мебели. Инструкция по оформлению заказа.">
<meta name="keywords" content="услуги по изготовлению мебели, заказать мебель, производство мебели услуги, монтаж мебели">
    <title>Услуги – DEKKO | Изготовление и установка мебели на заказ</title>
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
                    <li class="nav_li"><a href="../guest/services.php" class="button_use">Услуги</a></li>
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
    <section class="services_section">
        <div class="services_container">
            <h2 class="services_title">Наши услуги по производству мебели</h2>
            <p class="services_voda_text">
                В <b>DEKKO</b> мы предлагаем полный спектр услуг по изготовлению мебели на заказ – от первого эскиза 
                до установки готового изделия в вашем доме. Наша компания работает на собственном производстве мебели, 
                что позволяет контролировать качество на каждом этапе и предлагать справедливые цены без наценок посредников.
            </p>
            <p class="services_voda_text">
                Мы понимаем, что <b>каждый проект уникален</b>, поэтому готовы воплотить в жизнь любые идеи по изготовлению мебели. 
                От небольших элементов интерьера до комплексных решений для всего дома – DEKKO ваш надёжный партнёр в производстве 
                качественной и стильной мебели на заказ.
            </p>

            <!-- Карточки услуг -->
            <div class="services_list">
                <div class="service_card">
                    <img src="../photo/services/design-icon.webp" loading="lazy" alt="Дизайн мебели" class="service_icon">
                    <h3 class="service_name">Индивидуальный дизайн мебели</h3>
                    <p class="service_comment">
                        Наши дизайнеры разработают уникальный проект мебели, который идеально впишется в ваш интерьер. 
                        Предоставим 3D–визуализацию, чтобы вы могли представить будущую мебель до начала производства.
                    </p>
                </div>
                <div class="service_card">
                    <img src="../photo/services/create-icon.webp" loading="lazy" alt="Производство мебели" class="service_icon">
                    <h3 class="service_name">Производство мебели</h3>
                    <p class="service_comment">
                        Изготовление мебели на современном оборудовании с использованием качественных материалов. 
                        Каждый этап производства мебели контролируется для гарантии долговечности и надёжности изделий.
                    </p>
                </div>
                <div class="service_card">
                    <img src="../photo/services/transport-icon.webp" loading="lazy" alt="Доставка мебели" class="service_icon">
                    <h3 class="service_name">Доставка мебели</h3>
                    <p class="service_comment">
                        Обеспечиваем аккуратную и своевременную доставку готовой мебели прямо к вашему дому. 
                        Наши специалисты бережно обращаются с каждым элементом при транспортировке.
                    </p>
                </div>
                <div class="service_card">
                    <img src="../photo/services/installation-icon.webp" loading="lazy" alt="Монтаж мебели" class="service_icon">
                    <h3 class="service_name">Монтаж и установка мебели</h3>
                    <p class="service_comment">
                        Профессиональная сборка и установка мебели на дому. Наши мастера быстро и качественно соберут 
                        все элементы, обеспечив идеальную функциональность готовой мебели.
                    </p>
                </div>
            </div>

            <!-- Инструкция по заказу -->
            <h3 class="services_instruction_title">Как заказать мебель в DEKKO</h3>

            <div class="list_process">
                <h3 class="list_process_title">Порядок оформления заказа на изготовление мебели</h3>
                <p class="process_voda_text">
                    Следуйте этим простым шагам, чтобы заказать качественную мебель от производства DEKKO. 
                    Мы сделали процесс максимально понятным и удобным для наших клиентов.
                </p>
                <ol class="process_list">
                    <li><b>Шаг 1: Свяжитесь с нами.</b> 
                        Обсудите ваши идеи по изготовлению мебели с нашими специалистами. 
                        Вы можете позвонить, написать на почту или заполнить форму на странице контактов. 
                        Мы ответим на все вопросы о производстве мебели и поможем сформировать проект.
                    </li>
                    <li><b>Шаг 2: Разработка дизайна мебели.</b> 
                        Наш дизайнер приедет для замеров, разработает индивидуальный проект мебели с учетом 
                        всех особенностей помещения и предоставит 3D–модель. Вы увидите, как будет выглядеть 
                        готовая мебель в вашем интерьере.
                    </li>
                    <li><b>Шаг 3: Производство мебели.</b> 
                        После согласования проекта и выбора материалов мы приступим к изготовлению мебели на нашем производстве. 
                        Строго соблюдаем технологии и сроки, информируя вас о ходе работы над мебелью.
                    </li>
                    <li><b>Шаг 4: Доставка и установка.</b> 
                        Аккуратно доставим и профессионально установим вашу новую мебель в удобное время. 
                        Наши специалисты позаботятся о чистоте и оставят после себя безупречно собранную мебель.
                    </li>
                </ol>
                <p class="process_voda_text">
                    Свяжитесь с нами сегодня, чтобы начать работу над вашим проектом по изготовлению мебели. 
                    Мы готовы ответить на любые вопросы о производстве мебели на заказ!
                </p>
                <div class="process_button_in_contact">
                    <a href="contacts.php" class="contact_button">Связаться с нами</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../../components/footer.php'; ?>

</body>
</html>