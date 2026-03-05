<?php
$promos_page = get_page_by_path('promos', OBJECT, 'page');
$perm   = $promos_page ? (int) $promos_page->ID : 0;

$perm_title = get_field('perm_title', $perm);
$perm_subtitle = get_field('perm_subtitle', $perm);
$perm_perc = get_field('perm_perc', $perm);
$perm_text = get_field('perm_text', $perm);

?>
<div class="main-action">
    <div class="container">
        <div class="main-top">
            <div class="main-top-lt">
                <div class="main-top-title">
                    <?php if (!is_page('promos')) : ?>
                        <span>Акции</span>
                    <?php else : ?>
                        <?php echo wp_kses_post($perm_title); ?>
                    <?php endif; ?>
                </div>
                <p>
                    <?php echo esc_html($perm_subtitle) ?>
                </p>
            </div>
            <?php if ( ! is_page('promos') ) : ?>
                <a href="<?php echo esc_url( get_permalink( get_page_by_path('promos') ) ); ?>">
                    все акции
                </a>
            <?php endif; ?>
        </div>
        <div class="main-action-top">
            <div>
                <p>
                    выгода до 
                </p>
                <span>
                    <?php echo esc_html($perm_perc) ?>
                </span>
            </div>
            <div>
                <p>
                    <?php echo esc_html($perm_text) ?>
                </p>
            </div>
        </div>
        <?php
        $args = [
            'post_type'      => 'promo',
            'posts_per_page' => -1,
            'meta_query'     => [
                [
                    'key'     => 'promo_permanent',
                    'value'   => '1',
                    'compare' => '='
                ]
            ]
        ];
        $is_promos_page = is_page('promos');
        $promos_page    = get_page_by_path('promos', OBJECT, 'page');
        $promos_url     = $promos_page ? get_permalink($promos_page->ID) : home_url('/promos');

        $promo_q = new WP_Query($args);

        if ($promo_q->have_posts()) :
        ?>
        <div class="main-action-slider slider slider_f">

            <?php while ($promo_q->have_posts()) : $promo_q->the_post();

                $perc = get_field('promo_dis');
                $pic = get_field('promo_pic');
                $text = get_field('promo_card_text');
                $link = $is_promos_page ? get_permalink() : $promos_url;
            ?>
                <a href="<?php echo esc_url($link); ?>" class="main-action-slider-item">
                    <div class="main-action-slider-item-title">
                        -<?php echo esc_html($perc); ?>%
                    </div>

                    <div class="main-action-slider-item-text">
                        <?php the_title(); ?>
                    </div>

                    <div class="main-action-slider-item-pic">
                        <img src="<?php echo esc_url($pic); ?>" alt="">
                    </div>

                    <div class="main-action-slider-item-add">
                        <?php echo esc_html($text); ?>
                    </div>
                </a>
            <?php endwhile; ?>

        </div>
        <?php
        endif;
        wp_reset_postdata();
        ?>
    </div>
</div>