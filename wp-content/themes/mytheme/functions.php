<?php 
//создание функции
function theme_files() {
    //регистрация стилей с помощью функции(имя стиля, полный url-стиля, идентификаторы стилей, версия стилей, тип медиа для которого предназначен стиль)
    wp_register_style('theme_reset', get_template_directory_uri() . '/css/reset.css', array(), filemtime(get_template_directory() . '/css/reset.css'));
    wp_register_style('theme_main', get_template_directory_uri() . '/css/main.css', array('theme_reset'), filemtime(get_template_directory() . '/css/main.css'));
    //подключение стилей
    wp_enqueue_style('theme_reset');
    wp_enqueue_style('theme_main');
    //подключение js-файлов
    wp_register_script('theme_script', get_template_directory_uri() . '/js/main.js', array(), filemtime(get_template_directory() . '/js/main.js'));
    //подключение скриптов
    wp_enqueue_script('theme_script');
    //функция, которая привязывает пользовательскую функцию к определенному действию(имя действия, имя функции, приоритет выполения функции, кол-во аргументов)
}    
add_action('wp_enqueue_scripts', 'theme_files', 1); //wp_enqueue_scripts хук действие, которое позволяет контролировать загрузку скриптов и стилей страницы сайта

function custom_excerpt_length($length){
    return 20;
}
add_filter('ecxerpt_length', 'custom_excerpt_length', 999);