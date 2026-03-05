<?php get_header(); ?>
<div class="chips chips_error">
    <div class="container">
        <a href="<?php echo esc_url( home_url('/') ); ?>">
            Ошибка 404
        </a>
    </div>
</div>
<div class="error-main">
    <div class="container">
        <div class="error-main-cont">
            <div class="error-main-title">
                <h1>
                    404
                </h1>
            </div>
            <h2>
                Упс! Страница не найдена
            </h2>
            <div class="error-main-text">
                <p>
                    К сожалению, такой страницы не существует или она была перемещена. Возможно, вы ошиблись адресом, или ссылка больше не актуальна. 
                </p>
            </div>
            <a href="<?php echo esc_url( home_url('/') ); ?>">
                вернуться на главную
            </a>
        </div>
    </div>
</div>
<div class="error-search">
    <div class="container">
        <div class="error-search-cont">
            <div class="error-search-cont-title">
                Найдите то, что вам нужно
            </div>
            <p>
                Воспользуйтесь поиском ниже или вернитесь на главную — так вы быстрее попадёте в нужный раздел.
            </p>
            <form class="error-search-block" role="search" method="get" action="<?php echo esc_url( home_url('/search') ); ?>">
    <input type="text" name="s" placeholder="Найти на сайте" value="<?php echo esc_attr( get_search_query() ); ?>">
    <input type="submit" value="">
</form>
        </div>
    </div>
</div>
<?php get_template_part('components/request'); ?>
<?php get_footer(); ?>