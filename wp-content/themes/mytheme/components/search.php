<?php
$q = isset($_GET['s']) ? trim((string) wp_unslash($_GET['s'])) : '';
$type = isset($_GET['type']) ? sanitize_text_field(wp_unslash($_GET['type'])) : 'all';

if ($q === '') {
    get_footer();
    return;
}
?>

<div class="search-res"
    id="searchRes"
    data-s="<?php echo esc_attr($q); ?>"
    data-type="<?php echo esc_attr($type); ?>"
>
    <div class="container">
        <div class="search-res-nav" id="searchTabs">
            <button class="active" data-filter="all">Все результаты</button>
            <button data-filter="service">услуги</button>
            <button data-filter="article">статьи</button>
            <button data-filter="action">акции</button>
        </div>

        <div class="search-res-row" id="searchList"></div>

        <div class="article-cont-bot" id="searchBottom" style="display:none;">
            <div class="article-cont-pag" id="searchPagination"></div>

            <a href="#" class="main-services-more" id="searchMore">
                показать еще
            </a>
        </div>
    </div>
</div>