<?php

function mytheme_asset_ver(string $relative_path): string {
    $full_path = get_template_directory() . $relative_path;
    return file_exists($full_path) ? (string) filemtime($full_path) : '1.0.0';
}

function mytheme_assets(): void {
    $uri = get_template_directory_uri();

    // CSS (порядок как в верстке)
    wp_enqueue_style('mytheme-fancybox', $uri . '/assets/css/fancybox.css', [], mytheme_asset_ver('/assets/css/fancybox.css'));
    wp_enqueue_style('mytheme-jquerycss', $uri . '/assets/css/jquery.css', [], mytheme_asset_ver('/assets/css/jquery.css'));
    wp_enqueue_style('mytheme-lightbox',  $uri . '/assets/css/lightbox.min.css', [], mytheme_asset_ver('/assets/css/lightbox.min.css'));
    wp_enqueue_style('mytheme-second',    $uri . '/assets/css/second.css', [], mytheme_asset_ver('/assets/css/second.css'));
    wp_enqueue_style('mytheme-slick',     $uri . '/assets/css/slick.css', [], mytheme_asset_ver('/assets/css/slick.css'));
    wp_enqueue_style('mytheme-style',     $uri . '/assets/css/style.css', [], mytheme_asset_ver('/assets/css/style.css'));

    // JS
    // Берём jQuery, который поставляется WordPress'ом
    wp_enqueue_script('jquery');

    // Порядок: плагины -> твой script.js
    wp_enqueue_script('mytheme-slick',    $uri . '/assets/js/slick.min.js',   ['jquery'], mytheme_asset_ver('/assets/js/slick.min.js'), true);
    wp_enqueue_script('mytheme-fancybox', $uri . '/assets/js/fancybox.js',    ['jquery'], mytheme_asset_ver('/assets/js/fancybox.js'), true);
    wp_enqueue_script('mytheme-lightbox', $uri . '/assets/js/lightbox.min.js',['jquery'], mytheme_asset_ver('/assets/js/lightbox.min.js'), true);
    wp_enqueue_script(
        'mytheme-matter',
        $uri . '/assets/js/matter.min.js',
        array(), 
        mytheme_asset_ver('/assets/js/matter.min.js'),
        true
    );

    wp_enqueue_script(
        'mytheme-physics',
        $uri . '/assets/js/main-store-physics.js',
        array('mytheme-matter'), // ← зависимость!
        mytheme_asset_ver('/assets/js/main-store-physics.js'),
        true
    );
    // wp_enqueue_script('mytheme-jqueryjs', $uri . '/assets/js/jquery.js',['jquery'], mytheme_asset_ver('/assets/js/jquery.js'), true);

    // Твой основной скрипт — в самом конце
    wp_enqueue_script('mytheme-script',   $uri . '/assets/js/script.js',      ['jquery', 'mytheme-slick', 'mytheme-fancybox', 'mytheme-lightbox'], mytheme_asset_ver('/assets/js/script.js'), true);
    wp_localize_script('mytheme-script', 'PROMO_AJAX', [
        'url'   => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('promo_nonce'),
    ]);

    wp_enqueue_script(
        'service-tabs',
        get_template_directory_uri() . '/assets/js/service-tabs.js',
        array(),
        mytheme_asset_ver('/assets/js/service-tabs.js'),
        true
    );
}
add_action('wp_enqueue_scripts', 'mytheme_assets');

add_theme_support('title-tag');

function alter_get_settings_post_id(): int
{
	$ids = get_posts([
		'post_type'      => 'site_settings',
		'posts_per_page' => 1,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'ASC',
		'fields'         => 'ids',
	]);

	return !empty($ids) ? (int) $ids[0] : 0;
}

use Carbon_Fields\Carbon_Fields;

// подключаем ТОЛЬКО файлы с Container::make
require_once get_template_directory() . '/carbon-fields/blocks/about-clinic.php';
require_once get_template_directory() . '/carbon-fields/blocks/visit.php';
require_once get_template_directory() . '/carbon-fields/blocks/faq.php';
require_once get_template_directory() . '/carbon-fields/blocks/price.php';
require_once get_template_directory() . '/carbon-fields/blocks/doctor-why.php';
require_once get_template_directory() . '/carbon-fields/blocks/doctor-slider.php';
require_once get_template_directory() . '/carbon-fields/blocks/doctor-exp.php';
require_once get_template_directory() . '/carbon-fields/blocks/doctor-sert.php';
require_once get_template_directory() . '/carbon-fields/blocks/serv.php';
require_once get_template_directory() . '/carbon-fields/blocks/promo-why.php';
require_once get_template_directory() . '/carbon-fields/blocks/num-block.php';
require_once get_template_directory() . '/carbon-fields/blocks/about-princ.php';
require_once get_template_directory() . '/carbon-fields/blocks/about-history.php';
require_once get_template_directory() . '/carbon-fields/blocks/contacts-slider.php';
require_once get_template_directory() . '/carbon-fields/blocks/vet-adv.php';
require_once get_template_directory() . '/carbon-fields/blocks/service-when.php';

add_action('after_setup_theme', function () {
    Carbon_Fields::boot();
});

add_action('wp_enqueue_scripts', function () {
    $path = get_template_directory() . '/assets/js/promo-ajax.js';

    wp_enqueue_script(
        'promo-ajax',
        get_template_directory_uri() . '/assets/js/promo-ajax.js',
        [],
        file_exists($path) ? filemtime($path) : '1.0.0',
        true
    );

    wp_localize_script('promo-ajax', 'PROMO_AJAX', [
        'url'   => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('promo_ajax_nonce'),
    ]);
});

add_action('wp_ajax_promo_load', 'mytheme_promo_load_ajax');
add_action('wp_ajax_nopriv_promo_load', 'mytheme_promo_load_ajax');

function mytheme_promo_load_ajax(): void
{
    $nonce = isset($_POST['nonce']) ? (string) $_POST['nonce'] : '';
    if (!wp_verify_nonce($nonce, 'promo_ajax_nonce')) {
        wp_send_json_error(['message' => 'Bad nonce'], 403);
    }

    $post_type = isset($_POST['post_type']) ? sanitize_key((string) $_POST['post_type']) : 'promo';
    $ppp       = isset($_POST['ppp']) ? max(1, (int) $_POST['ppp']) : 6;
    $page      = isset($_POST['page']) ? max(1, (int) $_POST['page']) : 1;

    // base приходит с фронта: URL первой страницы раздела
    $base_raw = isset($_POST['base']) ? (string) $_POST['base'] : '';
    $base_raw = $base_raw ? esc_url_raw($base_raw) : esc_url_raw(home_url('/'));
    $base_raw = remove_query_arg(['paged', 'page'], $base_raw);

    $q = new WP_Query([
        'post_type'      => $post_type,
        'post_status'    => 'publish',
        'posts_per_page' => $ppp,
        'paged'          => $page,
        // ВАЖНО: то же условие, что и в первом рендере
        'meta_query'     => [
            [
                'key'     => 'promo_permanent',
                'value'   => '0',
                'compare' => '=',
            ],
        ],
    ]);

    // HTML карточек
    ob_start();
    if ($q->have_posts()) {
        while ($q->have_posts()) {
            $q->the_post();

            $text = get_field('promo_card_text');
            $img  = get_field('promo_pic');

            $img_url = '';
            if (is_array($img)) {
                $img_url = $img['url'] ?? '';
            } else {
                $img_url = (string) $img;
            }
            ?>
            <a href="<?php echo esc_url(get_permalink()); ?>" class="action-actual-item">
                <div class="action-actual-item-pic">
                    <?php if (!empty($img_url)) : ?>
                        <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                    <?php endif; ?>
                </div>

                <div class="action-actual-item-cont">
                    <div class="action-actual-item-title"><?php the_title(); ?></div>

                    <?php if (!empty($text)) : ?>
                        <div class="action-actual-item-text">
                            <p><?php echo esc_html($text); ?></p>
                        </div>
                    <?php endif; ?>

                    <span></span>
                </div>
            </a>
            <?php
        }
        wp_reset_postdata();
    }
    $items_html = ob_get_clean();

    // Пагинация (ВАЖНО: возвращаем ТОЛЬКО внутренности контейнера .js-promo-pagination)
    $pagination = paginate_links([
        'base'      => add_query_arg('paged', '%#%', $base_raw),
        'format'    => '',
        'total'     => (int) $q->max_num_pages,
        'current'   => $page,
        'type'      => 'array',
        'prev_text' => '',
        'next_text' => '',
    ]);

    ob_start();
    ?>
    <?php if ($page > 1) : ?>
        <a href="<?php echo esc_url(add_query_arg('paged', $page - 1, $base_raw)); ?>" class="article-cont-pag-arrow"></a>
    <?php else : ?>
        <a href="#" class="article-cont-pag-arrow" aria-disabled="true"></a>
    <?php endif; ?>

    <div class="article-cont-pag-row">
        <?php if (!empty($pagination) && is_array($pagination)) : ?>
            <?php foreach ($pagination as $link_html) : ?>
                <?php
                $link_html = str_replace('page-numbers current', 'active', $link_html);
                $link_html = str_replace('page-numbers', '', $link_html);
                echo $link_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php if ($page < (int) $q->max_num_pages) : ?>
        <a href="<?php echo esc_url(add_query_arg('paged', $page + 1, $base_raw)); ?>" class="article-cont-pag-arrow article-cont-pag-arrow_next"></a>
    <?php else : ?>
        <a href="#" class="article-cont-pag-arrow article-cont-pag-arrow_next" aria-disabled="true"></a>
    <?php endif; ?>
    <?php
    $pagination_inner_html = ob_get_clean();

    wp_send_json_success([
        'page'                 => $page,
        'max'                  => (int) $q->max_num_pages,
        'items_html'           => $items_html,
        'pagination_inner_html'=> $pagination_inner_html,
    ]);
}

add_action('wp_ajax_nopriv_blog_cont_filter', 'blog_cont_filter_ajax');
add_action('wp_ajax_blog_cont_filter', 'blog_cont_filter_ajax');

if (!function_exists('blog_cont_build_state_url')) {
    function blog_cont_build_state_url($cat, $page): string {
        $url = remove_query_arg(['bc_cat', 'bc_page']);
        $url = add_query_arg([
            'bc_cat'  => $cat,
            'bc_page' => $page,
        ], $url);
        return $url;
    }
}

if (!function_exists('blog_cont_render_bottom')) {
    function blog_cont_render_bottom(int $current_page, int $max_pages): string {
        if ($max_pages <= 1) return '';

        $pages = [1];
        for ($p = $current_page - 1; $p <= $current_page + 1; $p++) {
            if ($p > 1 && $p < $max_pages) $pages[] = $p;
        }
        $pages[] = $max_pages;

        $pages = array_values(array_unique($pages));
        sort($pages);

        $prev_page = max(1, $current_page - 1);
        $next_page = min($max_pages, $current_page + 1);

        ob_start();
        ?>
        <div class="article-cont-bot" data-max-pages="<?php echo esc_attr($max_pages); ?>">
            <div class="article-cont-pag">
                <a href="#" class="article-cont-pag-arrow" data-page="<?php echo esc_attr($prev_page); ?>" aria-disabled="<?php echo $current_page <= 1 ? 'true' : 'false'; ?>"></a>

                <div class="article-cont-pag-row">
                    <?php
                    $last_printed = null;
                    foreach ($pages as $p):
                        if ($last_printed !== null && $p - $last_printed > 1): ?>
                            <a href="#" class="ellipsis" data-ellipsis="1">...</a>
                        <?php endif; ?>

                        <a href="#"
                           class="<?php echo $p === $current_page ? 'active' : ''; ?>"
                           data-page="<?php echo esc_attr($p); ?>">
                            <?php echo esc_html($p); ?>
                        </a>

                        <?php $last_printed = $p; ?>
                    <?php endforeach; ?>
                </div>

                <a href="#" class="article-cont-pag-arrow article-cont-pag-arrow_next" data-page="<?php echo esc_attr($next_page); ?>" aria-disabled="<?php echo $current_page >= $max_pages ? 'true' : 'false'; ?>"></a>
            </div>

            <a href="#" class="main-services-more" data-more="1" <?php echo $current_page >= $max_pages ? 'style="display:none;"' : ''; ?>>
                больше статей
            </a>
        </div>
        <?php
        return ob_get_clean();
    }
}

if (!function_exists('blog_cont_render_card')) {
    function blog_cont_render_card(int $post_id): string {
        $title = get_the_title($post_id);
        $link  = get_permalink($post_id);

        $text = get_field('blog_card_text', $post_id);
        $img  = get_field('blog_pic', $post_id);
        $tax  = get_field('blog_taxonomy', $post_id);

        $img_url = '';
        if (is_array($img) && !empty($img['url'])) {
            $img_url = $img['url'];
        } elseif (is_string($img)) {
            $img_url = $img;
        }

        $text = is_string($text) ? trim($text) : '';
        $date = get_the_date('d.m.Y', $post_id);

        $terms = [];
        if (!empty($tax)) {
            if (is_array($tax)) {
                foreach ($tax as $t) {
                    if (is_object($t) && isset($t->term_id)) {
                        $terms[] = $t;
                    } else {
                        $term = get_term((int) $t);
                        if ($term && !is_wp_error($term)) $terms[] = $term;
                    }
                }
            } elseif (is_object($tax) && isset($tax->term_id)) {
                $terms[] = $tax;
            } else {
                $term = get_term((int) $tax);
                if ($term && !is_wp_error($term)) $terms[] = $term;
            }
        }

        ob_start();
        ?>
        <div class="article-cont-item">
            <a href="<?php echo esc_url($link); ?>" class="article-cont-item-top">
                <div class="article-cont-item-top-title">
                    <?php echo esc_html($title); ?>
                </div>
                <span></span>
            </a>

            <div class="article-cont-item-text">
                <?php echo $text !== '' ? wp_kses_post($text) : ''; ?>
            </div>

            <div class="article-cont-item-date">
                <?php echo esc_html($date); ?>
            </div>

            <div class="article-cont-item-add">
                <?php if (!empty($terms)): ?>
                    <?php foreach ($terms as $term): ?>
                        <?php $filter_url = blog_cont_build_state_url((int) $term->term_id, 1); ?>
                        <a
                            href="<?php echo esc_url($filter_url); ?>"
                            data-cat="<?php echo esc_attr((int) $term->term_id); ?>">
                            <?php echo esc_html($term->name); ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="article-cont-item-pic">
                <?php if ($img_url !== ''): ?>
                    <img src="<?php echo esc_url($img_url); ?>" alt="">
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}

function blog_cont_filter_ajax() {
    $cat      = isset($_POST['cat']) ? sanitize_text_field($_POST['cat']) : 'all';
    $per_page = isset($_POST['per_page']) ? (int) $_POST['per_page'] : 6;
    $page     = isset($_POST['page']) ? max(1, (int) $_POST['page']) : 1;

    $args = [
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => $per_page,
        'paged'          => $page,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ];

    if ($cat !== 'all') {
        $args['cat'] = (int) $cat;
    }

    $query = new WP_Query($args);

    $cards_html = '';
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $cards_html .= blog_cont_render_card(get_the_ID());
        }
        wp_reset_postdata();
    }

    $max_pages   = (int) $query->max_num_pages;
    $show_bottom = ($max_pages > 1);

    wp_send_json_success([
        'html'        => $cards_html,
        'bottom_html' => $show_bottom ? blog_cont_render_bottom($page, $max_pages) : '',
        'page'        => $page,
        'max_pages'   => $max_pages,
    ]);
}

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script(
        'blog-cont-filter',
        get_template_directory_uri() . '/assets/js/blog-cont-filter.js',
        [],
        '1.0.0',
        true
    );

    wp_localize_script('blog-cont-filter', 'BlogCont', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
    ]);
});

/* =========================
 * VET NEW (products) AJAX
 * Вставь этот блок в конец functions.php (после остальных add_action / функций).
 * ========================= */

/**
 * Подключаем JS для vet-new (НЕ трогаем твои существующие скрипты).
 * Файл должен лежать тут: /assets/js/vet-new-ajax.js
 */
add_action('wp_enqueue_scripts', function () {
    $path = get_template_directory() . '/assets/js/vet-new-ajax.js';

    wp_enqueue_script(
        'vet-new-ajax',
        get_template_directory_uri() . '/assets/js/vet-new-ajax.js',
        ['jquery'], // достаточно, остальное не нужно
        file_exists($path) ? (string) filemtime($path) : '1.0.0',
        true
    );

    wp_localize_script('vet-new-ajax', 'VET_NEW_AJAX', [
        'url'   => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('vet_new_nonce'),
    ]);
});

/**
 * Ajax endpoints
 */
add_action('wp_ajax_vet_new_load', 'vet_new_load_callback');
add_action('wp_ajax_nopriv_vet_new_load', 'vet_new_load_callback');

/**
 * Ajax callback: возвращает HTML карточек + HTML пагинации
 */
function vet_new_load_callback(): void
{
    // nonce приходит в POST['nonce']
    check_ajax_referer('vet_new_nonce', 'nonce');

    $paged = isset($_POST['paged']) ? max(1, (int) $_POST['paged']) : 1;
    $ppp   = isset($_POST['ppp']) ? max(1, (int) $_POST['ppp']) : 2; // по умолчанию 2 для теста

    $q = new WP_Query([
        'post_type'      => 'product',
        'posts_per_page' => $ppp,
        'post_status'    => 'publish',
        'paged'          => $paged,
    ]);

    // ===== HTML карточек =====
    ob_start();

    if ($q->have_posts()) :
        while ($q->have_posts()) : $q->the_post();

            $title = get_field('prodyc_title') ?: get_the_title();
            $text  = get_field('product_text');
            $pic   = get_field('product_pic');   // URL строка
            $link  = get_field('product_link') ?: get_permalink();
            $price = get_field('product_price');
            ?>
            <div class="vet-new-item">
                <div class="vet-new-item-top">
                    <div class="vet-new-item-top-title">
                        <?php echo esc_html($title); ?>
                    </div>
                    <?php if ($price) : ?>
                        <span><?php echo esc_html($price); ?></span>
                    <?php endif; ?>
                </div>

                <?php if ($text) : ?>
                    <div class="vet-new-item-text">
                        <p><?php echo esc_html($text); ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($pic) : ?>
                    <div class="vet-new-item-pic">
                        <img src="<?php echo esc_url($pic); ?>" alt="">
                    </div>
                <?php endif; ?>
            </div>
            <?php
        endwhile;
        wp_reset_postdata();
    endif;

    $items_html = ob_get_clean();

    // ===== HTML пагинации (твоя верстка) =====
    $total_pages = (int) $q->max_num_pages;

    ob_start();

    if ($total_pages > 1) :

        $links = paginate_links([
            'total'     => $total_pages,
            'current'   => $paged,
            'type'      => 'array',
            'mid_size'  => 2,
            'end_size'  => 1,
            'prev_next' => false,
        ]);

        $prev_url = ($paged > 1) ? get_pagenum_link($paged - 1) : '';
        $next_url = ($paged < $total_pages) ? get_pagenum_link($paged + 1) : '';
        ?>
        <div class="article-cont-bot">
            <div class="article-cont-pag">

                <?php if ($prev_url) : ?>
                    <a href="<?php echo esc_url($prev_url); ?>" class="article-cont-pag-arrow"></a>
                <?php else : ?>
                    <a href="#" class="article-cont-pag-arrow disabled" aria-disabled="true" onclick="return false;"></a>
                <?php endif; ?>

                <div class="article-cont-pag-row">
                    <?php if (!empty($links)) : ?>
                        <?php foreach ($links as $link_html) : ?>
                            <?php
                            if (strpos($link_html, 'current') !== false) {
                                $num = strip_tags($link_html);
                                echo '<a href="#" class="active" onclick="return false;">' . esc_html($num) . '</a>';
                                continue;
                            }

                            if (strpos($link_html, 'dots') !== false) {
                                echo '<a href="#" onclick="return false;">...</a>';
                                continue;
                            }

                            echo $link_html; // обычные ссылки <a>
                            ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?php if ($next_url) : ?>
                    <a href="<?php echo esc_url($next_url); ?>" class="article-cont-pag-arrow article-cont-pag-arrow_next"></a>
                <?php else : ?>
                    <a href="#" class="article-cont-pag-arrow article-cont-pag-arrow_next disabled" aria-disabled="true" onclick="return false;"></a>
                <?php endif; ?>

            </div>

            <button class="main-services-more">
                показать еще
            </button>
        </div>
        <?php
    endif;

    $pagination_html = ob_get_clean();

    wp_send_json_success([
        'items_html'      => $items_html,
        'pagination_html' => $pagination_html,
        'paged'           => $paged,
        'total_pages'     => $total_pages,
    ]);
}

add_action('wp_enqueue_scripts', function () {
    // Подключи файл JS (путь подстрой под свою тему)
    wp_enqueue_script(
        'doctors-ajax',
        get_template_directory_uri() . '/assets/js/doctors-ajax.js',
        [],
        '1.0.0',
        true
    );

    wp_localize_script('doctors-ajax', 'DoctorAjax', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('doctor_ajax_nonce'),
    ]);
});

add_action('wp_ajax_load_doctors', 'theme_ajax_load_doctors');
add_action('wp_ajax_nopriv_load_doctors', 'theme_ajax_load_doctors');

function theme_ajax_load_doctors() {
    check_ajax_referer('doctor_ajax_nonce', 'nonce');

    $page = isset($_POST['page']) ? max(1, (int) $_POST['page']) : 1;
    $ppp  = isset($_POST['ppp'])  ? max(1, (int) $_POST['ppp'])  : 6;

    $q = new WP_Query([
        'post_type'      => 'doctor',
        'posts_per_page' => $ppp,
        'post_status'    => 'publish',
        'paged'          => $page,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    ob_start();
    if ($q->have_posts()) :
        while ($q->have_posts()) : $q->the_post();

            $name = get_field('doctor_name') ?: get_the_title();
            $spec = get_field('doctor_spec');
            $text = get_field('doctor_card_text');
            $pic  = get_field('doctor_pic');

            $pic_url = '';
            $pic_alt = '';

            if (is_array($pic)) {
                $pic_url = $pic['url'] ?? '';
                $pic_alt = $pic['alt'] ?? '';
            } elseif (is_numeric($pic)) {
                $pic_url = wp_get_attachment_image_url((int) $pic, 'full') ?: '';
                $pic_alt = get_post_meta((int) $pic, '_wp_attachment_image_alt', true) ?: '';
            } elseif (is_string($pic)) {
                $pic_url = $pic;
            }
            ?>
            <div class="main-doctor-item">
                <div class="main-doctor-item-pic">
                    <?php if ($pic_url) : ?>
                        <img src="<?php echo esc_url($pic_url); ?>" alt="<?php echo esc_attr($pic_alt ?: $name); ?>">
                    <?php else : ?>
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/img/main-doctor/pic.png'); ?>" alt="">
                    <?php endif; ?>
                </div>

                <a href="<?php the_permalink(); ?>" class="main-doctor-item-name">
                    <?php echo esc_html($name); ?>
                </a>

                <div class="main-doctor-item-pos">
                    <?php echo esc_html($spec ?: ''); ?>
                </div>

                <div class="main-doctor-item-text">
                    <p><?php echo esc_html($text ?: ''); ?></p>
                </div>

                <a href="#appointment" class="main-banner-cont-btn">
                    <span></span>
                    Записаться на прием
                </a>
            </div>
            <?php
        endwhile;
        wp_reset_postdata();
    endif;

    $items_html = ob_get_clean();

    // Рендерим пагинацию (твоя разметка)
    $max = (int) $q->max_num_pages;

    ob_start();
    ?>
    <div class="article-cont-bot" id="doctor-pagination" data-current="<?php echo esc_attr($page); ?>" data-max="<?php echo esc_attr($max); ?>">
        <div class="article-cont-pag">
            <a href="#" class="article-cont-pag-arrow js-doctor-page" data-page="<?php echo esc_attr(max(1, $page - 1)); ?>"></a>

            <div class="article-cont-pag-row">
                <?php if ($max > 1) : ?>
                    <?php for ($i = 1; $i <= $max; $i++) : ?>
                        <a href="<?php echo esc_url(get_pagenum_link($i)); ?>"
                           class="js-doctor-page <?php echo esc_attr($i === $page ? 'active' : ''); ?>"
                           data-page="<?php echo esc_attr($i); ?>">
                            <?php echo esc_html($i); ?>
                        </a>
                    <?php endfor; ?>
                <?php endif; ?>
            </div>

            <a href="#" class="article-cont-pag-arrow article-cont-pag-arrow_next js-doctor-page" data-page="<?php echo esc_attr(min($max ?: 1, $page + 1)); ?>"></a>
        </div>

        <?php if ($max > $page) : ?>
            <a href="#" class="main-services-more" id="doctor-load-more">больше статей</a>
        <?php endif; ?>
    </div>
    <?php
    $pagination_html = ob_get_clean();

    wp_send_json_success([
        'items_html'      => $items_html,
        'pagination_html' => $pagination_html,
        'page'            => $page,
        'max'             => $max,
    ]);
}

function wp_simple_breadcrumbs() {
    if (is_front_page() || is_404()) {
        return;
    }

    // CPT => страница-обёртка (slug страницы)
    $wrap_pages = [
        'service' => 'services',
        'doctor'  => 'doctors',
        'promo'  => 'promos',
    ];

    // WordPress: Страница записей и Главная
    $blog_page_id  = (int) get_option('page_for_posts');
    $front_page_id = (int) get_option('page_on_front');

    // Если "страница записей" не назначена ИЛИ по ошибке равна главной — берём /blogs/
    if (!$blog_page_id || ($front_page_id && $blog_page_id === $front_page_id)) {
        $blogs_page   = get_page_by_path('blogs', OBJECT, 'page');
        $blog_page_id = $blogs_page ? (int) $blogs_page->ID : 0;
    }

    // --- /search (любая реализация: page, single, rewrite) => Главная → Поиск ---
    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    if ($path === 'search') {
        echo '<div class="chips"><div class="container">';
        echo '<a href="' . esc_url(home_url('/')) . '">Главная</a>';
        echo '<span>Поиск</span>';
        echo '</div></div>';
        return;
    }

    // Собираем крошки сюда: каждый элемент ['title' => ..., 'url' => ...]
    $crumbs = [];

    // Главная
    $crumbs[] = [
        'title' => 'Главная',
        'url'   => home_url('/'),
    ];

    /*
     * СТРАНИЦЫ (page) + иерархия
     */
    if (is_page()) {
        $parents = array_reverse(get_post_ancestors(get_queried_object_id()));

        foreach ($parents as $parent_id) {
            $crumbs[] = [
                'title' => get_the_title($parent_id),
                'url'   => get_permalink($parent_id),
            ];
        }

        $crumbs[] = [
            'title' => get_the_title(),
            'url'   => get_permalink(),
        ];
    }

    /*
     * ОДИНОЧНЫЕ ЗАПИСИ (post + CPT)
     */
    elseif (is_single()) {
        $post_type = get_post_type();

        // 1) Обычные статьи WordPress (post): Главная → Статьи(/blogs/) → Пост
        if ($post_type === 'post') {
            if ($blog_page_id) {
                $crumbs[] = [
                    'title' => get_the_title($blog_page_id),
                    'url'   => get_permalink($blog_page_id),
                ];
            }

            $crumbs[] = [
                'title' => get_the_title(),
                'url'   => get_permalink(),
            ];
        }

        // 2) CPT (service, doctor и т.п.)
        else {
            if (!empty($wrap_pages[$post_type])) {
                $wrap_page = get_page_by_path($wrap_pages[$post_type], OBJECT, 'page');

                if ($wrap_page) {
                    $crumbs[] = [
                        'title' => get_the_title($wrap_page->ID),
                        'url'   => get_permalink($wrap_page->ID),
                    ];
                }
            } else {
                // fallback — архив post type
                $pt_obj = get_post_type_object($post_type);
                if ($pt_obj) {
                    $crumbs[] = [
                        'title' => $pt_obj->labels->name,
                        'url'   => get_post_type_archive_link($pt_obj->name),
                    ];
                }
            }

            $crumbs[] = [
                'title' => get_the_title(),
                'url'   => get_permalink(),
            ];
        }
    }

    /*
     * АРХИВ CPT
     */
    elseif (is_post_type_archive()) {
        $pt = get_query_var('post_type');
        $pt = is_array($pt) ? reset($pt) : $pt;

        if (!empty($wrap_pages[$pt])) {
            $wrap_page = get_page_by_path($wrap_pages[$pt], OBJECT, 'page');

            if ($wrap_page) {
                $crumbs[] = [
                    'title' => get_the_title($wrap_page->ID),
                    'url'   => get_permalink($wrap_page->ID),
                ];
            }
        } else {
            $crumbs[] = [
                'title' => post_type_archive_title('', false),
                'url'   => get_post_type_archive_link($pt),
            ];
        }
    }

    /*
     * КАТЕГОРИИ
     */
    elseif (is_category()) {
        $cat_id = get_queried_object_id();

        $crumbs[] = [
            'title' => single_cat_title('', false),
            'url'   => get_category_link($cat_id),
        ];
    }

    // Рендер
    echo '<div class="chips"><div class="container">';

    $count = count($crumbs);
    $last_index = $count - 1;

    foreach ($crumbs as $i => $c) {
        $title = isset($c['title']) ? $c['title'] : '';
        $url   = isset($c['url']) ? $c['url'] : '';

        $is_last = ($i === $last_index);

        // Правило: если крошек больше 2 — последняя не ссылка
        if ($is_last && $count > 1) {
            echo '<span>' . esc_html($title) . '</span>';
        } else {
            echo '<a href="' . esc_url($url) . '">' . esc_html($title) . '</a>';
        }
    }

    echo '</div></div>';
}



add_action('after_setup_theme', function () {
    register_nav_menus([
        'header_menu' => __('Header menu', 'yourtheme'),
        'footer_menu' => __('Footer menu', 'yourtheme'),
    ]);
});

require_once get_template_directory() . '/inc/class-header-walker.php';

add_action('wp_enqueue_scripts', function () {
    if (!is_page('search')) {
        return;
    }

    $handle = 'search-ajax';
    $src    = get_template_directory_uri() . '/assets/js/search-ajax.js';

    wp_enqueue_script($handle, $src, [], null, true);

    wp_localize_script($handle, 'WP_SEARCH_AJAX', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('wp_search_nonce'),
    ]);
});

add_action('wp_ajax_wp_search_load', 'wp_search_load_ajax');
add_action('wp_ajax_nopriv_wp_search_load', 'wp_search_load_ajax');

function wp_search_load_ajax() {
    check_ajax_referer('wp_search_nonce', 'nonce');

    $q     = isset($_POST['s']) ? trim((string) wp_unslash($_POST['s'])) : '';
    $paged = isset($_POST['paged']) ? max(1, (int) $_POST['paged']) : 1;
    $type  = isset($_POST['type']) ? sanitize_text_field(wp_unslash($_POST['type'])) : 'all';

    if ($q === '') {
        wp_send_json_success([
            'html'       => '',
            'pagination' => '',
            'max_pages'  => 0,
            'counts'     => [
                'all'     => 0,
                'service' => 0,
                'article' => 0,
                'action'  => 0,
            ],
        ]);
    }

    // --- COUNTS для табов (точно по WP search) ---
    $counts = [
        'all'     => 0,
        'service' => 0,
        'article' => 0,
        'action'  => 0,
    ];

    // all
    $tmp = new WP_Query([
        's'              => $q,
        'post_type'      => ['service', 'post', 'promo'],
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'no_found_rows'  => false,
    ]);
    $counts['all'] = (int) $tmp->found_posts;

    // service
    $tmp = new WP_Query([
        's'              => $q,
        'post_type'      => 'service',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'no_found_rows'  => false,
    ]);
    $counts['service'] = (int) $tmp->found_posts;

    // article (post)
    $tmp = new WP_Query([
        's'              => $q,
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'no_found_rows'  => false,
    ]);
    $counts['article'] = (int) $tmp->found_posts;

    // action (promo)
    $tmp = new WP_Query([
        's'              => $q,
        'post_type'      => 'promo',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'no_found_rows'  => false,
    ]);
    $counts['action'] = (int) $tmp->found_posts;

    wp_reset_postdata();

    // --- type -> post_type для основного вывода ---
    $post_types = ['service', 'post', 'promo'];
    if ($type === 'service') {
        $post_types = ['service'];
    } elseif ($type === 'article') {
        $post_types = ['post'];
    } elseif ($type === 'action') {
        $post_types = ['promo'];
    }

    $query = new WP_Query([
        's'              => $q,
        'post_type'      => $post_types,
        'post_status'    => 'publish',
        'posts_per_page' => 6,
        'paged'          => $paged,
    ]);

    // --- HTML карточек ---
    ob_start();

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();

            $pt = get_post_type();

            if ($pt === 'service') {
                $cat  = 'service';
                $tag  = 'услуги';
                $text = (string) get_post_meta(get_the_ID(), 'desc_full', true);
            } elseif ($pt === 'promo') {
                $cat  = 'action';
                $tag  = 'акции';
                $text = (string) get_post_meta(get_the_ID(), 'promo_text', true);
            } else {
                $cat  = 'article';
                $tag  = 'статьи';
                $text = (string) get_the_excerpt();
            }

            // fallback если поле пустое
            if (trim($text) === '') {
                $text = (string) get_the_excerpt();
            }
            ?>
            <div class="search-res-item" data-category="<?php echo esc_attr($cat); ?>">
                <div class="search-res-item-tag"><?php echo esc_html($tag); ?></div>

                <a href="<?php the_permalink(); ?>" class="search-res-item-title">
                    <?php the_title(); ?>
                </a>

                <div class="search-res-item-bot">
                    <div class="search-res-item-text">
                        <?php echo wp_kses_post($text); ?>
                    </div>
                    <a href="<?php the_permalink(); ?>"></a>
                </div>
            </div>
            <?php
        }
    }

    $html = ob_get_clean();
    wp_reset_postdata();

    // --- Пагинация под твою разметку ---
    $max_pages = (int) $query->max_num_pages;

    ob_start();

    if ($max_pages > 1) {
        $links = paginate_links([
            'total'     => $max_pages,
            'current'   => $paged,
            'type'      => 'array',
            'add_args'  => ['s' => $q, 'type' => $type],
            'prev_next' => false,
        ]);

        ?>
        <a href="#"
           class="article-cont-pag-arrow<?php echo $paged <= 1 ? ' is-disabled' : ''; ?>"
           data-page="<?php echo esc_attr($paged - 1); ?>"></a>

        <div class="article-cont-pag-row">
            <?php
            if (!empty($links)) {
                foreach ($links as $link) {

                    if (stripos($link, 'dots') !== false) {
                        echo '<a href="#" class="">...</a>';
                        continue;
                    }

                    if (stripos($link, 'current') !== false) {
                        echo '<a href="#" class="active" data-page="' . esc_attr($paged) . '">' . esc_html($paged) . '</a>';
                        continue;
                    }

                    if (preg_match('/page\/(\d+)/', $link, $m)) {
                        $num = (int) $m[1];
                    } elseif (preg_match('/paged=(\d+)/', $link, $m)) {
                        $num = (int) $m[1];
                    } else {
                        $num = (int) preg_replace('/\D+/', '', wp_strip_all_tags($link));
                        if ($num < 1) $num = 1;
                    }

                    echo '<a href="#" data-page="' . esc_attr($num) . '">' . esc_html($num) . '</a>';
                }
            }
            ?>
        </div>

        <a href="#"
           class="article-cont-pag-arrow article-cont-pag-arrow_next<?php echo $paged >= $max_pages ? ' is-disabled' : ''; ?>"
           data-page="<?php echo esc_attr($paged + 1); ?>"></a>
        <?php
    }

    $pagination = ob_get_clean();

    wp_send_json_success([
        'html'       => $html,
        'pagination' => $pagination,
        'max_pages'  => $max_pages,
        'counts'     => $counts,
    ]);
}


add_action('wp_enqueue_scripts', function () {

    wp_enqueue_script(
        'popup-forms',
        get_template_directory_uri() . '/assets/js/popup-forms.js',
        [],
        '1.0',
        true // обязательно в футере
    );

});

add_action('init', function () {
    register_post_type('lead', [
        'labels' => [
            'name'               => 'Заявки',
            'singular_name'      => 'Заявка',
            'add_new'            => 'Добавить',
            'add_new_item'       => 'Добавить заявку',
            'edit_item'          => 'Редактировать заявку',
            'new_item'           => 'Новая заявка',
            'view_item'          => 'Просмотр заявки',
            'search_items'       => 'Поиск заявок',
            'not_found'          => 'Заявок не найдено',
            'not_found_in_trash' => 'В корзине не найдено',
            'menu_name'          => 'Заявки',
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 25,
        'menu_icon'           => 'dashicons-email-alt',
        'supports'            => ['title', 'editor'],
        'capability_type'     => 'post',
    ]);
});

add_action('wp_ajax_wp_send_popup_form', 'wp_send_popup_form_handler');
add_action('wp_ajax_nopriv_wp_send_popup_form', 'wp_send_popup_form_handler');

function wp_send_popup_form_handler() {
    // nonce
    $nonce = $_POST['nonce'] ?? '';
    if (!wp_verify_nonce($nonce, 'wp_send_popup_form')) {
        wp_send_json_error(['message' => 'Неверный nonce'], 403);
    }

    $form_type = sanitize_text_field($_POST['form_type'] ?? '');

    $name  = sanitize_text_field($_POST['name'] ?? '');
    $phone = sanitize_text_field($_POST['phone'] ?? '');

    // обязательно: чек согласия
    $agree = isset($_POST['agree']);
    if (!$agree) {
        wp_send_json_error(['message' => 'Нужно согласие на обработку данных'], 400);
    }

    if (!$name || !$phone) {
        wp_send_json_error(['message' => 'Заполните имя и телефон'], 400);
    }

    // дополнительные поля
    $message     = sanitize_textarea_field($_POST['message'] ?? '');
    $pet         = sanitize_text_field($_POST['pet'] ?? '');
    $service_raw = sanitize_text_field($_POST['service'] ?? '');
    $vacancy     = sanitize_text_field($_POST['vacancy'] ?? '');

    // врач (для visit)
    $doctor_id   = (int) ($_POST['doctor_id'] ?? 0);
    $doctor_name = sanitize_text_field($_POST['doctor_name'] ?? '');

    // человекочитаемый тип формы
    $type_map = [
        'cons'  => 'Консультация',
        'visit' => 'Запись на прием',
        'vac'   => 'Вакансия',
    ];
    $type_label = $type_map[$form_type] ?? 'Форма';

    // service: может быть ID (дефолтный список) или текст (услуги врача)
    $service_label = '';
    $service_id    = 0;

    if ($form_type === 'visit' && $service_raw !== '') {
        if (ctype_digit($service_raw)) {
            $service_id = (int) $service_raw;
            $title = get_the_title($service_id);
            $service_label = $title ? $title : $service_raw;
        } else {
            // текстовая услуга (из Carbon у врача)
            $service_label = $service_raw;
        }
    }

    // если пришёл doctor_id, но name пустой — подставим из поста doctor
    if ($form_type === 'visit' && $doctor_id && !$doctor_name) {
        $t = get_the_title($doctor_id);
        if ($t) {
            $doctor_name = $t;
        }
    }

    // --- EMAIL ---
    $to = get_option('admin_email');
    $subject = 'Заявка: ' . $type_label;

    $lines   = [];
    $lines[] = "Тип: {$type_label}";
    $lines[] = "Имя: {$name}";
    $lines[] = "Телефон: {$phone}";

    if ($form_type === 'visit') {
        if ($doctor_id || $doctor_name) {
            $doc_line = $doctor_name ? $doctor_name : ('ID ' . $doctor_id);
            if ($doctor_id) {
                $doc_line .= " (ID: {$doctor_id})";
            }
            $lines[] = "Врач: {$doc_line}";
        }
        if ($pet)           $lines[] = "Питомец: {$pet}";
        if ($service_label) $lines[] = "Услуга: {$service_label}";
    }

    if ($form_type === 'vac') {
        if ($vacancy) $lines[] = "Вакансия: {$vacancy}";
    }

    if ($message) $lines[] = "Сообщение: {$message}";

    $page = isset($_SERVER['HTTP_REFERER']) ? esc_url_raw($_SERVER['HTTP_REFERER']) : '';
    if ($page) $lines[] = "Страница: {$page}";

    $body = implode("\n", $lines);

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
    ];

    $sent = wp_mail($to, $subject, $body, $headers);
    if (!$sent) {
        wp_send_json_error(['message' => 'Не удалось отправить письмо (wp_mail)'], 500);
    }

    // --- СОХРАНЕНИЕ В WP (CPT lead) ---
    $lead_title = $type_label . ' — ' . $name . ' — ' . $phone;

    $lead_content_lines   = [];
    $lead_content_lines[] = "Тип: {$type_label}";
    $lead_content_lines[] = "Имя: {$name}";
    $lead_content_lines[] = "Телефон: {$phone}";

    if ($form_type === 'visit') {
        if ($doctor_id || $doctor_name) {
            $doc_line = $doctor_name ? $doctor_name : ('ID ' . $doctor_id);
            if ($doctor_id) {
                $doc_line .= " (ID: {$doctor_id})";
            }
            $lead_content_lines[] = "Врач: {$doc_line}";
        }
        if ($pet)           $lead_content_lines[] = "Питомец: {$pet}";
        if ($service_label) $lead_content_lines[] = "Услуга: {$service_label}";
    }

    if ($form_type === 'vac') {
        if ($vacancy) $lead_content_lines[] = "Вакансия: {$vacancy}";
    }

    if ($message) $lead_content_lines[] = "Сообщение: {$message}";
    if ($page)    $lead_content_lines[] = "Страница: {$page}";

    $lead_id = wp_insert_post([
        'post_type'    => 'lead',
        'post_status'  => 'publish',
        'post_title'   => $lead_title,
        'post_content' => implode("\n", $lead_content_lines),
    ]);

    if (is_wp_error($lead_id) || !$lead_id) {
        wp_send_json_error(['message' => 'Не удалось сохранить заявку'], 500);
    }

    update_post_meta($lead_id, 'lead_type', $form_type);
    update_post_meta($lead_id, 'lead_name', $name);
    update_post_meta($lead_id, 'lead_phone', $phone);
    update_post_meta($lead_id, 'lead_message', $message);
    update_post_meta($lead_id, 'lead_pet', $pet);

    // service: сохраняем и raw, и label, и id (если был)
    update_post_meta($lead_id, 'lead_service_raw', $service_raw);
    update_post_meta($lead_id, 'lead_service', $service_label);
    update_post_meta($lead_id, 'lead_service_id', $service_id);

    update_post_meta($lead_id, 'lead_vacancy', $vacancy);

    update_post_meta($lead_id, 'lead_doctor_id', $doctor_id);
    update_post_meta($lead_id, 'lead_doctor_name', $doctor_name);

    update_post_meta($lead_id, 'lead_page', $page);

    wp_send_json_success(['message' => 'OK']);
}
