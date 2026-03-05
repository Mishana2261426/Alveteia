<?php
$taxonomy = 'service_category';

// Кнопки фильтра (термины)
$terms = get_terms([
    'taxonomy'   => $taxonomy,
    'hide_empty' => true,
]);

// Услуги (карточки)
$q = new WP_Query([
    'post_type'      => 'service',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC', // сначала свежие
]);
?>

<div class="service-our">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title">Наши <span>услуги</span></div>
        </div>

        <?php if (!is_wp_error($terms) && !empty($terms)) : ?>
            <div class="service-our-top">
                <?php foreach ($terms as $i => $term) : ?>
                    <button
                        type="button"
                        class="<?php echo $i === 0 ? 'active' : ''; ?>"
                        data-filter="<?php echo esc_attr($term->slug); ?>"
                    >
                        <?php echo esc_html($term->name); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="service-our-row">
            <?php if ($q->have_posts()) : ?>
                <?php while ($q->have_posts()) : $q->the_post(); ?>
                    <?php
                    $post_id = get_the_ID();

                    // ТЕРМИНЫ: теперь может быть несколько
                    $post_terms = get_the_terms($post_id, $taxonomy);
                    $slugs = [];

                    if (!is_wp_error($post_terms) && !empty($post_terms)) {
                        foreach ($post_terms as $t) {
                            $slugs[] = $t->slug;
                        }
                    }

                    // В data-category кладём строку "slug1 slug2 slug3"
                    $data_category = implode(' ', $slugs);

                    // Твои поля
                    $desc_card  = get_field('desc_card', $post_id);
                    $banner_pic = get_field('banner_pic', $post_id); // url строкой

                    // alt
                    $img_alt = get_the_title($post_id);
                    ?>

                    <div class="service-our-card" data-category="<?php echo esc_attr($data_category); ?>">
                        <a href="<?php the_permalink(); ?>" class="service-our-item">
                            <div class="service-our-item-inner">
                                <div class="service-our-item-cont">
                                    <div class="service-our-item-title">
                                        <?php the_title(); ?>
                                    </div>

                                    <?php if (!empty($desc_card)) : ?>
                                        <div class="service-our-item-text">
                                            <?php echo wp_kses_post($desc_card); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($banner_pic)) : ?>
                                    <div class="service-our-item-pic">
                                        <img src="<?php echo esc_url($banner_pic); ?>" alt="<?php echo esc_attr($img_alt); ?>">
                                    </div>
                                <?php endif; ?>

                                <div class="service-our-item-arrow"></div>
                            </div>
                        </a>
                    </div>

                <?php endwhile; wp_reset_postdata(); ?>
            <?php endif; ?>
        </div>
    </div>
</div>
