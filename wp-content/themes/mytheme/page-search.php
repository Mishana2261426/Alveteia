<?php get_header(); ?>
<?php
// берём поисковую строку из URL: /search/?q=кастрация (или ?s=кастрация — см. ниже)
$q = isset($_GET['q']) ? sanitize_text_field($_GET['q']) : '';
if ($q === '' && isset($_GET['s'])) {
    $q = sanitize_text_field($_GET['s']);
}

$found_posts = 0;

if ($q !== '') {
    // делаем реальный поиск, чтобы получить found_posts
    $search_query = new WP_Query([
        'post_type'      => 'any',
        'post_status'    => 'publish',
        's'              => $q,
        'posts_per_page' => 1,     // нам не нужно грузить всё, только количество
        'fields'         => 'ids', // ускоряем
    ]);

    $found_posts = (int) $search_query->found_posts;
    wp_reset_postdata();
}

$result_text = '';
if ($q !== '') {
    $result_text = sprintf(
        'По запросу «%s» найдено %d %s:',
        esc_html($q),
        $found_posts,
        _n('результат', 'результата', $found_posts)
    );
}

get_template_part(
    'components/banner_solo_service',
    null,
    [
        'full'   => true,
        'result' => $result_text,
    ]
);
?>
<?php get_template_part('components/search'); ?>
<?php get_template_part('components/request'); ?>
<?php get_footer(); ?>
