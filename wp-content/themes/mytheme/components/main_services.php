<section class="main-services">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title">
                Наши <span>услуги</span>
            </div>
        </div>
        <ul class="main-services-row">
            <?php
            $query = new WP_Query([
                'post_type'      => 'service',
                'posts_per_page' => -1,
                'meta_query'     => [
                    [
                        'key'   => 'show_on_home_carousel',
                        'value' => '1',
                    ]
                ]
            ]);

            if ( $query->have_posts() ) :
                while ( $query->have_posts() ) : $query->the_post();
                    $services_img = get_field('main_pic');
                    ?>
                    <li>
                        <a href="<?php the_permalink(); ?>">
                            <?php if ( $services_img ) : ?>
                                <div class="main-services-pic">
                                    <img src="<?php echo esc_url($services_img); ?>" alt="<?php the_title_attribute(); ?>">
                                </div>
                            <?php endif; ?>
                            <?php the_title(); ?>
                            <span></span>
                        </a>
                    </li>
                    <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </ul>
        <a href="<?php echo esc_url( get_permalink( get_page_by_path('services') ) ); ?>" class="main-services-more">
            посмотреть все услуги
        </a>
    </div>
</section>