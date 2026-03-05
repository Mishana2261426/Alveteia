<?php
$post_type = 'promo';

$paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
$ppp   = 6;

// Базовый URL текущей страницы (для ajax, чтобы пагинация строилась корректно)
$base_url = get_pagenum_link(1);

$args = [
    'post_type'      => $post_type,
    'post_status'    => 'publish',
    'posts_per_page' => $ppp,
    'paged'          => $paged,
    'meta_query'     => [
        [
            'key'     => 'promo_permanent',
            'value'   => '0',
            'compare' => '=',
        ],
    ],
];

$q = new WP_Query($args);
?>

<?php if ($q->have_posts()) : ?>
    <div class="action-actual">
        <div class="container">
            <div class="main-top">
                <div class="main-top-title">
                    Актуальные<br> <span class="bl">предложения</span>
                </div>
            </div>

            <div class="action-actual-row js-promo-list"
                data-post-type="<?php echo esc_attr($post_type); ?>"
                data-ppp="<?php echo esc_attr($ppp); ?>"
                data-page="<?php echo esc_attr($paged); ?>"
                data-max="<?php echo esc_attr((int) $q->max_num_pages); ?>"
                data-base="<?php echo esc_url($base_url); ?>">
                <?php while ($q->have_posts()) : $q->the_post();
                    $text = get_field('promo_card_text');
                    $img  = get_field('promo_pic'); // URL или массив — зависит от ACF настроек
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
                <?php endwhile; wp_reset_postdata(); ?>
            </div>

            <?php
            $pagination = paginate_links([
                'total'     => (int) $q->max_num_pages,
                'current'   => $paged,
                'type'      => 'array',
                'prev_text' => '',
                'next_text' => '',
            ]);
            ?>

            <?php if (!empty($pagination) && is_array($pagination)) : ?>
                <div class="article-cont-bot">
                    <!-- ВАЖНО: js-promo-pagination стоит ТОЛЬКО НА КОНТЕЙНЕРЕ, без вложенных таких же -->
                    <div class="article-cont-pag js-promo-pagination">
                        <?php if ($paged > 1) : ?>
                            <a href="<?php echo esc_url(get_pagenum_link($paged - 1)); ?>" class="article-cont-pag-arrow"></a>
                        <?php else : ?>
                            <a href="#" class="article-cont-pag-arrow" aria-disabled="true"></a>
                        <?php endif; ?>

                        <div class="article-cont-pag-row">
                            <?php foreach ($pagination as $link_html) : ?>
                                <?php
                                $link_html = str_replace('page-numbers current', 'active', $link_html);
                                $link_html = str_replace('page-numbers', '', $link_html);
                                echo $link_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                ?>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($paged < (int) $q->max_num_pages) : ?>
                            <a href="<?php echo esc_url(get_pagenum_link($paged + 1)); ?>" class="article-cont-pag-arrow article-cont-pag-arrow_next"></a>
                        <?php else : ?>
                            <a href="#" class="article-cont-pag-arrow article-cont-pag-arrow_next" aria-disabled="true"></a>
                        <?php endif; ?>
                    </div>

                    <a href="#" class="main-services-more js-promo-loadmore">
                        больше акций
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
