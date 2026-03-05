<?php
$slider_title   = carbon_get_post_meta(get_the_ID(), 'contacts_slider_title');
$slider_text    = carbon_get_post_meta(get_the_ID(), 'contacts_slider_text');
$slider_gallery = carbon_get_post_meta(get_the_ID(), 'contacts_slider_gallery');
$is_vetapteka = is_page('vetapteka');
?>
<?php if (!empty($slider_gallery)) : ?>
<div class="contact-how">
    <div class="container">

        <div class="main-top main-top_a">
            <div class="main-top-lt">
                <?php if ($slider_title) : ?>
                    <div class="main-top-title"><?php echo wp_kses_post($slider_title); ?></div>
                <?php endif; ?>
            </div>

            <div class="main-top-rt">
                <?php if ($slider_text) : ?>
                    <p><?php echo esc_html($slider_text); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($slider_gallery)) : ?>
            <div class="contact-how-slider slider <?php echo $is_vetapteka ? ' contact-how-slider_vet' : ''; ?>">
                <?php foreach ($slider_gallery as $image_id) : ?>
                    <?php
                    $full  = wp_get_attachment_image_url($image_id, 'full');
                    $thumb = wp_get_attachment_image($image_id, 'full');
                    ?>
                    <a href="<?php echo esc_url($full); ?>" class="glightbox" data-gallery="contact-how">
                        <?php echo $thumb; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>
<?php endif; ?>