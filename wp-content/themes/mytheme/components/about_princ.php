<?php
// Всегда берём данные со страницы /about
$about_page = get_page_by_path('about', OBJECT, 'page');
$about_id   = $about_page ? (int) $about_page->ID : 0;

if (!$about_id) {
    return; // если страницы /about нет
}

$about_princ_title = carbon_get_post_meta($about_id, 'about_princ_title');
$about_princ_items = carbon_get_post_meta($about_id, 'about_princ_items');

if (!$about_princ_title && empty($about_princ_items)) {
    return;
}
?>

<div class="clinic-princ">
    <div class="container">
        <div class="clinic-princ-cont">

            <?php if (!empty($about_princ_title)) : ?>
                <div class="clinic-princ-cont-title"><?php echo wp_kses_post($about_princ_title); ?></div>
            <?php endif; ?>

            <?php if (!empty($about_princ_items) && is_array($about_princ_items)) : ?>
                <div class="clinic-princ-row slider">
                    <?php foreach ($about_princ_items as $item) :
                        $title = $item['about_princ_item_title'] ?? '';
                        $text  = $item['about_princ_item_text'] ?? '';
                        if (!$title && !$text) continue;
                    ?>
                        <div class="clinic-princ-row-item">
                            <?php if ($title) : ?>
                                <span><?php echo esc_html($title); ?></span>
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
</div>
