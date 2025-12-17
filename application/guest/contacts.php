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
    <meta name="description" content="Контакты DEKKO - свяжитесь с нами для заказа мебели. Телефон, адрес производства мебели в Находке, форма обратной связи.">
    <meta name="keywords" content="контакты мебель, заказать мебель контакты, производство мебели находка, купить мебель">
    <title>Контакты – DEKKO | Связаться с производством мебели</title>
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
                    <li class="nav_li"><a href="../guest/contacts.php" class="button_use">Контакты</a></li>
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
    <section class="contacts_section">
        <div class="contacts_container">
            <h2 class="contacts_title">Свяжитесь с нами</h2>
            <p class="contacts_voda_text">
                Если у вас возникли вопросы о производстве мебели на заказ, вы хотите узнать стоимость изготовления мебели 
                или обсудить свой проект – свяжитесь с нами удобным способом. Наша команда <b>DEKKO</b> готова проконсультировать 
                вас по всем вопросам, связанным с заказом мебели, и помочь воплотить ваши идеи в реальность.
            </p>
            <p class="contacts_voda_text">
                Вы можете позвонить нам, написать на электронную почту или посетить наше производство мебели лично. 
                Мы ценим каждого клиента и стремимся отвечать на все запросы по изготовлению мебели максимально оперативно.
            </p>

            <div class="contacts_content">
                <div class="contact_information">
                    <h3 class="contact_information_title">Наши контактные данные</h3>
                    <p class="contact_voda_text">
                        Выберите удобный способ связи с нашим производством мебели. 
                        Мы с радостью ответим на все ваши вопросы о заказе мебели.
                    </p>
                    <p><b>Компания:</b> ИП Фролкова Людмила Викторовна</p>
                    <p><b>Бренд:</b> DEKKO</p>
                    <p><b>Телефон:</b> +7 (4236) 68-34-34</p>
                    <p><b>Email:</b> dekko-mebel@gmail.com</p>
                    <p><b>Адрес производства:</b> г. Находка, ул. Сидоренко, д. 1с2</p>
                    <p><b>Время работы:</b> Пн-Пт: 10:00 - 18:00 (Сб-Вс: 10:00 - 17:00)</p>
                    <p class="contact_voda_text">
                        Если у вас срочный вопрос по заказу мебели в выходные, оставьте сообщение через форму, 
                        и мы свяжемся с вами в ближайшее рабочее время.
                    </p>
                </div>

                <?php if ($is_login): ?>
                <div class="contact_form">
                    <div class="container_form">
                        <h3 class="contact_form_title">Оставьте заявку на изготовление мебели</h3>
                        <p class="contact_voda_form">
                            Авторизованные пользователи могут создавать заявки в личном кабинете.
                        </p>
                        <a href="../user/profile.php#create_request" class="contact_form_button" style="display: inline-block; text-align: center; text-decoration: none;">
                            Перейти в личный кабинет
                        </a>
                    </div>
                </div>
                <?php else: ?>
                <div class="contact_form">
                    <div class="container_form">
                        <h3 class="contact_form_title">Заявка на изготовление мебели</h3>
                        <p class="contact_voda_form" style="text-align: center; padding: 40px 20px;">
                            Чтобы оставить заявку на заказ мебели, необходимо 
                            <a href="../auth/login.php" style="color: #3498db; font-weight: 600;">
                                войти в систему
                            </a> 
                            
                        </p>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="contact_map">
                <h3 class="contact_map_title">Наше производство мебели на карте</h3>
                <p class="contact_map_voda_text">
                    Посетите наше производство мебели в Находке, чтобы лично ознакомиться с образцами материалов 
                    и обсудить ваш проект по изготовлению мебели. Мы всегда рады видеть вас!
                </p>
                <div style="position:relative; overflow:hidden; border-radius: 10px;">
                    <iframe src="https://yandex.ru/map-widget/v1/org/dekko/117535632711/?ll=132.890942%2C42.848452&z=16"
                    width="100%" height="450" frameborder="0" allowfullscreen="true" style="position:relative; border-radius: 10px;">
                    </iframe>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../../components/footer.php'; ?>

</body>
</html>