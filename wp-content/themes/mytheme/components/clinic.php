<?php
/**
 * Clinic component — Carbon Fields
 */

$page_id = (int) get_queried_object_id();
if (!$page_id) {
    return;
}

$title        = (string) carbon_get_post_meta($page_id, 'about_title');
$text         = (string) carbon_get_post_meta($page_id, 'about_text');       // краткий
$text_full    = (string) carbon_get_post_meta($page_id, 'about_text_full');  // полный
$btn_text     = (string) carbon_get_post_meta($page_id, 'about_btn_text');
$btn_link     = (string) carbon_get_post_meta($page_id, 'about_btn_link');
$gallery      = carbon_get_post_meta($page_id, 'about_gallery');

$gallery_ids = [];
if (is_array($gallery) && !empty($gallery)) {
    $gallery_ids = array_values(array_unique(array_map('intval', $gallery)));
}

// если блок совсем пустой — не выводим
if (!$title && !$text && !$text_full && !($btn_text && $btn_link) && empty($gallery_ids)) {
    return;
}

// уникальный id, чтобы на странице могло быть несколько таких блоков
$full_id = 'about-full-' . $page_id . '-' . wp_rand(1000, 9999);
$has_full = (bool) trim($text_full);

$is_service = is_singular('service');
?>

<div class="main-clinic">
    <div class="container">
        <div class="main-clinic-cont">

            <?php if ($title) : ?>
                <div class="main-clinic-cont-title"><?php echo wp_kses_post($title); ?></div>
            <?php endif; ?>

            <?php if ($text) : ?>
                <div class="main-clinic-cont-text">
                    <?php echo wpautop(wp_kses_post($text)); ?>
                </div>
            <?php endif; ?>

            <?php if ($has_full) : ?>
                <div
                    id="<?php echo esc_attr($full_id); ?>"
                    class="main-clinic-cont-text main-clinic-cont-text--full"
                    hidden
                >
                    <?php echo wpautop(wp_kses_post($text_full)); ?>
                </div>

                <button
                    type="button"
                    class="main-btn-arrow main-btn-arrow--toggle js-about-toggle"
                    data-target="<?php echo esc_attr($full_id); ?>"
                    aria-expanded="false"
                    aria-controls="<?php echo esc_attr($full_id); ?>"
                >
                    <span class="js-about-toggle-label">Читать полностью</span>
                </button>
            <?php endif; ?>

            <?php if (!$is_service && $btn_link && $btn_text) : ?>
                <a href="<?php echo esc_url($btn_link); ?>" class="main-btn-arrow">
                    <?php echo esc_html($btn_text); ?>
                </a>
            <?php endif; ?>

        </div>

        <?php if (!empty($gallery_ids)) : ?>
            <div class="main-clinic-slider slider">
                <?php foreach ($gallery_ids as $img_id) : ?>
                    <div class="main-clinic-slider-item">
                        <?php echo wp_get_attachment_image($img_id, 'large'); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<script>
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.js-about-toggle');
    if (!btn) return;

    const block = document.getElementById(btn.dataset.target);
    if (!block) return;

    const isActive = block.classList.toggle('active');
    btn.classList.toggle('active', isActive);

    btn.textContent = isActive
        ? 'Свернуть'
        : 'Читать полностью';
});
</script>
