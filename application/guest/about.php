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
    <meta name="description" content="О компании DEKKO - производство качественной мебели на заказ с 1992 года. Наша история, ценности и профессиональная команда.">
    <meta name="keywords" content="о компании мебель, производство мебели, фабрика мебели, мебельная компания">
    <title>О нас – DEKKO | Производство мебели на заказ</title>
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
                    <li class="nav_li"><a href="../guest/about.php" class="button_use">О нас</a></li>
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
                <a href="../user/profile.php" class="button_nav">Личный кабинет</a>
                <a href="../auth/logout.php" class="button_nav">Выход</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main>
    <!-- Миссия и ценности -->
    <section class="about about_section about_section_eee">
        <div class="about_container">
            <h2 class="about_title">О компании DEKKO</h2>
            <div class="about_mission">
                <h3>Наша миссия и ценности</h3>
                <p class="about_text_block">
                    В <b>DEKKO</b> мы занимаемся производством мебели на заказ, 
                    создавая функциональные и красивые решения для каждого дома. 
                    Наша миссия – предоставлять качественную мебель, 
                    которая служит долгие годы и радует своих владельцев. 
                    Мы стремимся к совершенству в каждом проекте, 
                    используя современные технологии производства мебели и проверенные материалы.
                </p>
                <p class="about_text_block">
                    Основные <b>ценности</b> нашей компании – это <b>честность</b>, <b>качество</b> и <b>ответственность</b> перед каждым клиентом. 
                    Мы строим долгосрочные отношения, основанные на доверии. При производстве мебели мы учитываем все пожелания заказчика 
                    и гарантируем точное соблюдение размеров и сроков изготовления мебели.
                </p>
                <p class="about_text_block">
                    Каждый элемент мебели, изготовленный в DEKKO, является результатом профессионального подхода нашей <b>команды</b>. 
                    Мы не просто производим мебель – мы создаем комфорт и уют в вашем доме.
                </p>
            </div>
        </div>
    </section>

    <!-- История компании -->
    <section class="about about_section about_section_white">
        <div class="about_container">
            <div class="about_history">
                <h3>Наша история: Путь к качеству</h3>
                <p class="about_text_block">
                    Компания DEKKO начала свою деятельность <b>в 1992 году</b> как небольшая мастерская по производству мебели, 
                    <b>основанная Фролковой Людмилой Викторовной</b>. Страсть к созданию качественной мебели на заказ стала 
                    фундаментом нашего дела. На первых этапах мы специализировались на изготовлении мебели для спален, 
                    работая по индивидуальным проектам и уделяя особое внимание качеству материалов.
                </p>
                <p class="about_text_block">
                    Постепенно наше производство мебели расширялось. Благодаря рекомендациям довольных клиентов, DEKKO увеличила 
                    ассортимент и начала изготовление мебели для гостиных, кухонь и офисов. Сегодня мы – надёжная фабрика мебели, 
                    которая работает с современным оборудованием и предлагает полный цикл услуг: от дизайна до установки готовой мебели.
                </p>
                <p class="about_text_block">
                    Мы постоянно совершенствуем технологии производства мебели, внедряем новые материалы и обучаем наших специалистов. 
                    Это позволяет нам предлагать клиентам современную мебель высокого качества по доступным ценам.
                </p>
            </div>
        </div>
    </section>

    <!-- Команда -->
    <section class="about about_section about_section_eee">
        <div class="about_container">
            <div class="about_team">
                <h3>Наша команда: Профессионалы производства мебели</h3>
                <p class="about_team_voda_text">
                    За каждым успешным проектом по изготовлению мебели стоит <b>команда профессионалов</b>. 
                    Мы собрали специалистов с большим опытом в производстве мебели, каждый из которых является экспертом в своей области. 
                    Наша команда — это основа качественной работы фабрики мебели DEKKO.
                </p>
                <div class="team_members">
                    <div class="team_member">
                        <img src="../photo/about/team-num1.webp" loading="lazy" alt="Фролкова Людмила - основатель">
                        <h4>Фролкова Людмила Викторовна</h4>
                        <p class="team_member_position">Основатель и руководитель</p>
                        <p class="team_member_description">
                            Более 30 лет опыта в производстве мебели. Под её руководством компания стала одной из 
                            ведущих фабрик мебели на заказ в регионе.
                        </p>
                    </div>
                    <div class="team_member">
                        <img src="../photo/about/team-num2.webp" loading="lazy" alt="Главный дизайнер">
                        <h4>Мария Иванова</h4>
                        <p class="team_member_position">Главный дизайнер</p>
                        <p class="team_member_description">
                            Автор уникальных проектов мебели на заказ. Создает дизайн мебели, сочетающий 
                            функциональность и современный стиль.
                        </p>
                    </div>
                    <div class="team_member">
                        <img src="../photo/about/team-num3.webp" loading="lazy" alt="Руководитель производства">
                        <h4>Андрей Кузнецов</h4>
                        <p class="team_member_position">Руководитель производства</p>
                        <p class="team_member_description">
                            Контролирует весь процесс производства мебели, гарантируя высокое качество 
                            изготовления и соблюдение всех стандартов.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../../components/footer.php'; ?>

</body>
</html>