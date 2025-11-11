<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri() ?>/style.css?v=<?php echo time();//создает динамическую ссылку на каталог темы?>"> 
    <?php wp_head() ?>
</head>
<body>
    <header class="header_section">
        <div class="header_up">
            <!-- Заголовок -->
            <img class="header_logo" src="<?php echo get_template_directory_uri();?>/image/5403020.png" alt="logo">
            <div class="header_menu">
                <!-- Вывод ссылки на главную -->
                <a href="<?php echo home_url(); //возвращает url главной страницы сайта?>">Главная</a>
                <!-- Вывод остальных пунктов меню -->
                <?php wp_nav_menu(array( //отображает меню
                    'theme_location' => 'header-menu',
                    'menu_class' => 'header_nav',
                )); ?>
                <!-- Форма поиска -->
                <div class="search">
                    <?php get_search_form(); //выводит html-код формы поиска на сайт?> 
                </div>

            </div>
        </div>
        <div class="header_center">
            <h2>Простая кухня</h2>
            <p>Каждый рецепт на нашем сайте — это не просто список ингредиентов. Это история, простая инструкция и уверенность в том, что у вас всё получится. Мы верим, что лучшие блюда рождаются из желания порадовать себя и близких. Не важно, опытный вы шеф или новичок на кухне — здесь вы найдете вдохновение.</p>
        </div>
    </header>