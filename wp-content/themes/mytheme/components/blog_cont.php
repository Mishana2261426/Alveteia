<?php
// blog_cont.php

$per_page = 6;

// --- Исключаем "Без рубрики" (uncategorized) и твой "empty" ---
$exclude_ids = [];

$uncat = get_term_by('slug', 'uncategorized', 'category');
if ($uncat && !is_wp_error($uncat)) {
    $exclude_ids[] = (int) $uncat->term_id;
}

$empty = get_term_by('slug', 'empty', 'category');
if ($empty && !is_wp_error($empty)) {
    $exclude_ids[] = (int) $empty->term_id;
}

// --- Рубрики для фильтра ---
$categories = get_categories([
    'taxonomy'   => 'category',
    'hide_empty' => false,
    'exclude'    => $exclude_ids,
]);

// --- Состояние из URL ---
$current_cat  = isset($_GET['bc_cat']) ? sanitize_text_field($_GET['bc_cat']) : 'all';
$current_page = isset($_GET['bc_page']) ? max(1, (int) $_GET['bc_page']) : 1;

if ($current_cat !== 'all') {
    $current_cat = (string) (int) $current_cat;
}

// --- Запрос ---
$args = [
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => $per_page,
    'paged'          => $current_page,
    'orderby'        => 'date',
    'order'          => 'DESC',
];

if ($current_cat !== 'all') {
    $args['cat'] = (int) $current_cat;
}

$query = new WP_Query($args);

$max_pages   = (int) $query->max_num_pages;
$show_bottom = ($max_pages > 1);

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

        // ACF
        $text = get_field('blog_card_text', $post_id);
        $img  = get_field('blog_pic', $post_id);
        $tax  = get_field('blog_taxonomy', $post_id);

        // Картинка: ACF image может быть массивом или строкой
        $img_url = '';
        if (is_array($img) && !empty($img['url'])) {
            $img_url = $img['url'];
        } elseif (is_string($img)) {
            $img_url = $img;
        }

        // Текст
        $text = is_string($text) ? trim($text) : '';
        if ($text === '') {
            $text = ''; // оставим пустым, если поля нет
        }

        // Дата создания поста
        $date = get_the_date('d.m.Y', $post_id);

        // Таксономии из ACF: term object / ID / array
        $terms = [];
        if (!empty($tax)) {
            if (is_array($tax)) {
                // может быть массив term-объектов или массив ID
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
                        <?php
                        // ссылка на фильтр этой же страницы
                        $filter_url = blog_cont_build_state_url((int) $term->term_id, 1);
                        ?>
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
?>

<div class="article-cont"
     data-per-page="<?php echo esc_attr($per_page); ?>"
     data-current-cat="<?php echo esc_attr($current_cat); ?>"
     data-current-page="<?php echo esc_attr($current_page); ?>">

    <div class="container">
        <div class="article-cont-nav">
            <button class="<?php echo $current_cat === 'all' ? 'active' : ''; ?>" type="button" data-cat="all">Все статьи</button>

            <?php foreach ($categories as $cat): ?>
                <button
                    type="button"
                    data-cat="<?php echo esc_attr($cat->term_id); ?>"
                    class="<?php echo ((string) $cat->term_id === (string) $current_cat) ? 'active' : ''; ?>">
                    <?php echo esc_html($cat->name); ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="article-cont-row" id="articles-grid">
            <?php
            if ($query->have_posts()):
                while ($query->have_posts()):
                    $query->the_post();
                    echo blog_cont_render_card(get_the_ID());
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>

        <?php
        if ($show_bottom) {
            echo blog_cont_render_bottom($current_page, $max_pages);
        }
        ?>
    </div>
</div>
