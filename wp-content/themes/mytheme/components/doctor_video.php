<?php 
$post_id = get_queried_object_id();
$vid_bg = get_field('video_bg', $post_id);
$vid_link = get_field('video_link', $post_id);
?>
<div class="doctor-vid">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title">Как нас <span>найти</span></div>
        </div>
        <div class="doctor-vid-cont">
            <?php if ($vid_bg): ?>
                <img src="<?php echo esc_url($vid_bg); ?>" alt="<?php the_title_attribute(); ?>">
            <?php endif; ?>
            <a href="<?php echo esc_url($vid_link); ?>" class="glightbox" data-gallery="doctor-vid"></a>
        </div>
    </div>
</div>