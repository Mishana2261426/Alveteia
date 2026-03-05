<div class="main-articles">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title">
                Полезные <span>статьи</span>
            </div>
            <a href="<?php echo esc_url( get_permalink( get_page_by_path('blogs') ) ); ?>">
                больше статей
            </a>
        </div>
        <div class="main-articles-row">
        <?php
        // 3 последних поста (исключаем uncategorized + empty)
        $exclude_ids = [];

        $uncat = get_term_by('slug', 'uncategorized', 'category');
        if ($uncat && !is_wp_error($uncat)) $exclude_ids[] = (int) $uncat->term_id;

        $empty = get_term_by('slug', 'empty', 'category');
        if ($empty && !is_wp_error($empty)) $exclude_ids[] = (int) $empty->term_id;

        $latest = new WP_Query([
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => 3,
            'orderby'             => 'date',
            'order'               => 'DESC',
            'category__not_in'    => $exclude_ids,
            'ignore_sticky_posts' => true,
        ]);

        if ($latest->have_posts()) :
            while ($latest->have_posts()) : $latest->the_post();

                $post_id = get_the_ID();

                // ACF
                $text = get_field('blog_card_text', $post_id);
                $img  = get_field('blog_pic', $post_id);
                $tax  = get_field('blog_taxonomy', $post_id);

                // картинка ACF: array|string|id
                $img_url = '';
                if (is_array($img) && !empty($img['url'])) {
                    $img_url = $img['url'];
                } elseif (is_numeric($img)) {
                    $img_url = wp_get_attachment_image_url((int) $img, 'full') ?: '';
                } elseif (is_string($img)) {
                    $img_url = $img;
                }

                // текст
                $text = is_string($text) ? trim($text) : '';

                // дата
                $date = get_the_date('d.m.Y', $post_id);

                // таксономии из ACF (term object / ID / array)
                $terms = [];
                $blogs_page = get_permalink(get_page_by_path('blogs'));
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
        ?>
                <a href="<?php the_permalink(); ?>" class="main-articles-item">
                    <div class="main-articles-item-tags">
                        <?php if (!empty($terms)) : ?>
    <?php foreach ($terms as $term) : ?>
        <span class="blog-tag">
            <?php echo esc_html($term->name); ?>
        </span>
    <?php endforeach; ?>
<?php endif; ?>
                    </div>

                    <div class="main-articles-item-link"></div>

                    <div class="main-articles-item-date">
                        <?php echo esc_html($date); ?>
                    </div>

                    <div class="main-articles-item-title">
                        <?php the_title(); ?>
                            </div>

                    <div class="main-articles-item-text">
                        <?php echo $text !== '' ? wp_kses_post($text) : ''; ?>
                    </div>
                </a>
        <?php
            endwhile;
            wp_reset_postdata();
        endif;
        ?>
    </div>

    </div>
</div>