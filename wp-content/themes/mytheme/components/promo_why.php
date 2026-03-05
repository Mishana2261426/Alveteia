<?php
$why_title = carbon_get_post_meta(get_the_ID(), 'promo_why_title');
$why_text  = carbon_get_post_meta(get_the_ID(), 'promo_why_text');
$why_items = carbon_get_post_meta(get_the_ID(), 'promo_why_items');

if ($why_title || $why_text || !empty($why_items)) :
?>
<div class="action-why">
    <div class="container">
        <div class="action-why-block">

            <?php if (!empty($why_items)) : ?>
            <div class="action-why-row">
                <?php foreach ($why_items as $item) :

                    $img_id  = $item['image'] ?? 0;
                    $img_url = $img_id ? wp_get_attachment_image_url($img_id, 'full') : '';
                ?>
                    <div class="action-why-item">
                        <?php if ($img_url) : ?>
                        <div class="action-why-item-pic">
                            <img src="<?php echo esc_url($img_url); ?>" alt="">
                        </div>
                        <?php endif; ?>

                        <div class="action-why-item-cont">
                            <?php if (!empty($item['title'])) : ?>
                            <div class="action-why-item-cont-title">
                                <?php echo esc_html($item['title']); ?>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($item['text'])) : ?>
                            <div class="action-why-item-cont-text">
                                <?php echo esc_html($item['text']); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if ($why_title || $why_text) : ?>
            <div class="action-why-cont">
                <?php if ($why_title) : ?>
                <div class="action-why-cont-title">
                    <?php echo esc_html($why_title); ?>
                </div>
                <?php endif; ?>

                <?php if ($why_text) : ?>
                <div class="action-why-cont-text">
                    <?php echo apply_filters('the_content', $why_text); ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<?php endif; ?>
