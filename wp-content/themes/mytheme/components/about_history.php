<?php
$history_title = carbon_get_post_meta(get_the_ID(), 'about_history_title');
$history_items = carbon_get_post_meta(get_the_ID(), 'about_history_items');
?>

<div class="clinic-history">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title">
                <?php echo wp_kses_post($history_title); ?>
            </div>
        </div>

        <div class="clinic-history-row">
            <?php if (!empty($history_items)) : ?>
                <?php foreach ($history_items as $item) : ?>
                    <div>
                        <span>
                            <?php echo esc_html($item['about_history_item_title']); ?>
                        </span>
                        <?php echo esc_html($item['about_history_item_text']); ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
