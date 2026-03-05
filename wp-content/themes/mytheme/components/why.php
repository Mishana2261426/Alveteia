<section class="main-why">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title">
                Почему <span class="bl">выбирают нас</span>
            </div>
        </div>
        <div class="main-why-row">
            <?php
                $query = new WP_Query([
                    'post_type'      => 'why',
                    'posts_per_page' => -1,
                ]);

                if ( $query->have_posts() ) :
                    while ( $query->have_posts() ) : $query->the_post();
                        $why_pic = get_field('why_pic');
                        ?>
                        <div class="main-why-item">
                            <div class="main-why-item-title">
                                <?php the_title(); ?>
                            </div>
                            <div class="main-why-item-text">
                                <?php the_content(); ?>
                            </div>
                            <?php if ( $why_pic ) : ?>
                                <div class="main-why-item-pic">
                                    <img src="<?php echo esc_url($why_pic); ?>" alt="<?php the_title_attribute(); ?>">
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
            ?>
            </ul>
        </div>
    </div>
</section>