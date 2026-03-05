<?php
$post_id   = get_queried_object_id();

$num_title = carbon_get_post_meta($post_id, 'num_title');
$num_text  = carbon_get_post_meta($post_id, 'num_text');

$num_items = carbon_get_post_meta($post_id, 'num_items'); // complex
?>
<?php if (!empty($num_title)) : ?>
<div class="service-prep">
    <div class="container">
        <div class="main-top">
            <div class="main-top-lt">
                <?php if (!empty($num_title)) : ?>
                    <div class="main-top-title"><?php echo wp_kses_post($num_title); ?></div>
                <?php endif; ?>

                <?php if (!empty($num_text)) : ?>
                    <p><?php echo wp_kses_post($num_text); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($num_items) && is_array($num_items)) : ?>
            <div class="service-prep-row">
                <?php foreach ($num_items as $item) :
                    $title = $item['num_item_title'] ?? '';
                    $text  = $item['num_item_text'] ?? '';
                ?>
                    <div class="service-prep-item">
                        <?php if ($title) : ?>
                            <div class="service-prep-item-title"><?php echo esc_html($title); ?></div>
                        <?php endif; ?>

                        <?php if ($text) : ?>
                            <?php echo esc_html($text); ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>
<?php endif; ?>
