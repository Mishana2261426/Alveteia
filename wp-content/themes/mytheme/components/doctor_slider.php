<?php
$gallery = carbon_get_post_meta(get_the_ID(), 'doctor_slider_gallery');
?>

<?php if (!empty($gallery) && is_array($gallery)) : ?>
    <div class="doctor-slider">
        <div class="container">
            <div class="doctor-slider-cont slider">
                <?php foreach ($gallery as $img_id) : ?>
                    <img
                        src="<?php echo esc_url(wp_get_attachment_image_url((int) $img_id, 'full')); ?>"
                        alt=""
                    >
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
