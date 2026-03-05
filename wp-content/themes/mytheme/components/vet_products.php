<?php
$ppp   = 3; // тест: по 2 товара на страницу
$paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));

$products = new WP_Query([
    'post_type'      => 'product',
    'posts_per_page' => $ppp,
    'post_status'    => 'publish',
    'paged'          => $paged,
]);
?>

<div class="vet-new"
     data-ppp="<?php echo esc_attr($ppp); ?>"
     data-current="<?php echo esc_attr($paged); ?>"
     data-max="<?php echo esc_attr((int) $products->max_num_pages); ?>">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title">
                Новинки и <br><span>спецпредложения</span>
            </div>
        </div>

        <div class="vet-new-row" id="vet-new-list">
            <?php if ($products->have_posts()) : ?>
                <?php while ($products->have_posts()) : $products->the_post(); ?>
                    <?php
                    $title = get_field('prodyc_title') ?: get_the_title();
                    $text  = get_field('product_text');
                    $pic   = get_field('product_pic');   // URL строкой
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
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <!-- если вдруг нет товаров -->
            <?php endif; ?>
        </div>

        <div id="vet-new-pagination">
            <?php
            $total_pages = (int) $products->max_num_pages;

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
                            <?php foreach ($links as $link_html) : ?>
                                <?php
                                if (strpos($link_html, 'current') !== false) {
                                    $num = strip_tags($link_html);
                                    echo '<a href="#" class="active" onclick="return false;">' . esc_html($num) . '</a>';
                                } elseif (strpos($link_html, 'dots') !== false) {
                                    echo '<a href="#" onclick="return false;">...</a>';
                                } else {
                                    echo $link_html;
                                }
                                ?>
                            <?php endforeach; ?>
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
            <?php endif; ?>
        </div>
    </div>
</div>
