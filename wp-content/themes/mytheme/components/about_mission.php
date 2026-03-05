<?php
$post_id     = get_queried_object_id();
$title       = get_field('about_mission_title', $post_id);
$text       = get_field('about_mission_text', $post_id);
?>
<div class="clinic-mission">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title">
                <?php echo wp_kses_post($title) ?>
            </div>
        </div>
        <div class="clinic-mission-text">
            <p>
                <?php echo wp_kses_post($text) ?>
            </p>
        </div>
    </div>
</div>