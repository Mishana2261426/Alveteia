<div class="doctor-spec">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title">Наши <span class="bl">специалисты</span></div>
        </div>

        <?php
        $ppp   = 3; // сколько карточек на страницу
        $paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));

        $doctors = new WP_Query([
            'post_type'      => 'doctor',
            'posts_per_page' => $ppp,
            'post_status'    => 'publish',
            'paged'          => $paged,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
        ?>

        <div class="doctor-spec-row" id="doctor-list" data-ppp="<?php echo esc_attr($ppp); ?>">
            <?php if ($doctors->have_posts()) : ?>
                <?php while ($doctors->have_posts()) : $doctors->the_post();

                    $name = get_the_title();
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
                <?php endwhile; wp_reset_postdata(); ?>
            <?php endif; ?>
        </div>
        <?php if ((int) $doctors->found_posts > $ppp) : ?>
        <div class="article-cont-bot" id="doctor-pagination" data-current="<?php echo esc_attr($paged); ?>" data-max="<?php echo esc_attr((int) $doctors->max_num_pages); ?>">
            <div class="article-cont-pag">
                <a href="#" class="article-cont-pag-arrow js-doctor-page" data-page="<?php echo esc_attr(max(1, $paged - 1)); ?>"></a>

                <div class="article-cont-pag-row">
                    <?php
                    $max = (int) $doctors->max_num_pages;
                    if ($max > 1) :
                        for ($i = 1; $i <= $max; $i++) :
                            $active = ($i === $paged) ? 'active' : '';
                    ?>
                            <a href="<?php echo esc_url(get_pagenum_link($i)); ?>"
                               class="js-doctor-page <?php echo esc_attr($active); ?>"
                               data-page="<?php echo esc_attr($i); ?>">
                                <?php echo esc_html($i); ?>
                            </a>
                    <?php
                        endfor;
                    endif;
                    ?>
                </div>

                <a href="#" class="article-cont-pag-arrow article-cont-pag-arrow_next js-doctor-page" data-page="<?php echo esc_attr(min($max ?: 1, $paged + 1)); ?>"></a>
            </div>

            <?php if ((int) $doctors->max_num_pages > $paged) : ?>
                <a href="#" class="main-services-more" id="doctor-load-more">
                    больше статей
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
