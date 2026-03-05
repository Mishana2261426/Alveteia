<?php
$adv_id    = get_queried_object_id();
$adv_title = get_field('promo_adv_title', $adv_id);
$adv_list  = get_field('promo_adv_list', $adv_id);

if (empty($adv_title) || empty($adv_list)) {
    return;
}
?>
<div class="action-adv">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title">
                <?php echo wp_kses_post($adv_title); ?>
            </div>
        </div>

            <?php
            echo apply_filters('the_content', $adv_list);
            ?>
    </div>
</div>
