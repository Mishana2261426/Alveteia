<?php
$service_id = get_the_ID();

$visit_title = (string) carbon_get_post_meta($service_id, 'visit_title');
$visit_items = carbon_get_post_meta($service_id, 'visit_items');

if (empty($visit_items)) {
    return;
}
?>

<div class="service-visit">
    <div class="container">

        <?php if ($visit_title) : ?>
            <div class="main-top">
                <div class="main-top-title"><?php echo wp_kses_post($visit_title); ?></div>
            </div>
        <?php endif; ?>

        <div class="service-visit-row">

            <?php foreach ($visit_items as $item) : 
                $img_id = (int) ($item['image'] ?? 0);
                $title  = (string) ($item['title'] ?? '');
                $text   = (string) ($item['text'] ?? '');
            ?>

                <div class="service-visit-item">
                    <div class="service-visit-item-top">

                        <?php if ($img_id) : ?>
                            <div class="service-visit-item-pic">
                                <?php echo wp_get_attachment_image($img_id, 'full', false, ['alt' => esc_attr($title)]); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($title) : ?>
                            <div class="service-visit-item-title">
                                <?php echo esc_html($title); ?>
                            </div>
                        <?php endif; ?>

                    </div>

                    <?php if ($text) : ?>
                        <div class="service-visit-item-text">
                            <?php echo wp_kses_post(wpautop($text)); ?>
                        </div>
                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>
    </div>
</div>
