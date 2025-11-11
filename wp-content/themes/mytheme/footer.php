    <!-- подключение библиотеки jquery -->
    <script 
        src="https://code.jquery.com/jquery-3.7.1.js" 
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" 
        crossorigin="anonymous"> 
    </script>
    <?php wp_footer() //выводит доп скрипты, стили или html-разметку в нижнюю часть страницы ?> 
    <footer class="footer_section">
        <!-- Меню навигации -->
        <!-- Вывод ссылки на главную -->
        <a href="<?php echo home_url(); ?>" class="home_link">Главная</a>
        <!-- Вывод остальных пунктов -->
        <?php wp_nav_menu(array(
            'theme_location' => 'header_menu',
            'menu_class' => 'footer_nav',
        )); ?>
        <!-- Копирайт -->
        <div>
            © 2025 prostaya.kuhnya@mail.com. Все права защищены.
        </div>
    </footer>
</body>
</html>