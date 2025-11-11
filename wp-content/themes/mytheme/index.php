<?php get_header() //подключение файл шаблона заголовка из текущей темы ?> 
<main class="main">
    <section class="categories">
        <div class="categories_div">
            <!-- Заголовок -->
            <h2 class="categories_title">Категории</h2>
            <!-- Список рубрик -->
            <ul class="categories_list">
                <?php $args = array(    
                    'orderby' => 'name',
                    'order' => 'ASC',
                    'hide_empty' => 0
                ); ?>
                <?php $categories = get_categories($args); ?>
                <?php foreach ($categories as $category){
                echo '<div class="list">' ;
                echo '<li><a href="' . get_category_link($category->term_id) . '">' . $category->name . '</a></li>';
                echo '</div>';
                } ?>
            </ul>
        </div>
    </section>
    <section class="content">
        <?php if (have_posts()) : while(have_posts()) : the_post(); ?>
        <div class="content_item">
                <!-- Заголовок -->
                <h2 class="content_item_title"><a href="<?php the_permalink(); ?>"><?php the_title(); //выводит постоянный адрес страницы или записи, к которой относится ссылка ?></a></h2>
                <!-- Информация поста -->
                <p>Опубликовано <?php the_time('F jS, Y'); ?></p>
                <p>Автор: <?php the_author(); ?></p>
                <p>Категория: <?php the_category(' '); ?></p>
                <!-- Контент -->
                <?php the_excerpt(); //краткое описание?>
        </div>
        <?php endwhile; else : ?>
            <p class="post">Записи отсутствуют.</p>
        <?php endif; ?> 
    </section>
</main>
<?php get_footer() //подключение файл шаблона подвала сайта ?> 