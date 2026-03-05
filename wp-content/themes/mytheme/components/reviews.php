<div class="main-review">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title">
                <span class="bl">Отзывы</span> о нас
            </div>
        </div>

        <div class="main-review-slider slider slider_f">
            <?php
            $reviews = new WP_Query([
                'post_type'      => 'review',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
            ]);

            if ($reviews->have_posts()) :
                while ($reviews->have_posts()) : $reviews->the_post();

                    $text   = get_field('review_text');
                    $author = get_field('review_author');

                    $pic  = $author['review_author_pic'] ?? null;
                    $name = $author['review_author_name'] ?? '';

                    $date = get_the_date('d.m.Y');
            ?>
                <div class="main-review-item">
                    <div class="main-review-item-text">
                        <?= esc_html($text); ?>
                    </div>

                    <div class="main-review-item-add">
                        <?php if ($pic) : ?>
                            <?php if (!empty($pic)) : ?>
                                <div class="main-review-item-add-pic">
                                    <img
                                        src="<?= esc_url($pic); ?>"
                                        alt="<?= esc_attr($name); ?>"
                                    >
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <div class="main-review-item-add-cont">
                            <div class="main-review-item-name">
                                <?= esc_html($name); ?>,
                            </div>
                            <div class="main-review-item-date">
                                <?= esc_html($date); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</div>
