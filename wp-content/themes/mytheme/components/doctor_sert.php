<?php
$sert_title   = (string) carbon_get_post_meta(get_the_ID(), 'sert_title');
$sert_gallery = carbon_get_post_meta(get_the_ID(), 'sert_gallery');
?>

<?php if (!empty($sert_gallery) && is_array($sert_gallery)) : ?>
    <div class="doctor-sert">
        <div class="container">
            <div class="main-top">
                <div class="main-top-title"><?php echo wp_kses_post($sert_title); ?></div>
            </div>

            <div class="doctor-sert-slider slider">
                <?php foreach ($sert_gallery as $img_id) :
                    $full = wp_get_attachment_image_url((int) $img_id, 'full');
                    $thumb = wp_get_attachment_image_url((int) $img_id, 'large');
                    if (!$full) { continue; }
                ?>
                    <a href="<?php echo esc_url($full); ?>"
                       class="glightbox"
                       data-gallery="doctor-sert">
                        <img src="<?php echo esc_url($thumb ?: $full); ?>" alt="">
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
