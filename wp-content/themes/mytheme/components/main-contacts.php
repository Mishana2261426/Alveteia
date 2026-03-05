<?php
$location = get_posts([
    'post_type'      => 'location',
    'posts_per_page' => 1,
    'post_status'    => 'publish',
]);

$loc_title = '';
$loc_text  = '';
$loc_map   = '';

if (!empty($location)) {
    $loc_id    = $location[0]->ID;
    $loc_title = get_field('contacts_title', $loc_id);
    $loc_text  = get_field('contacts_text', $loc_id);
    $loc_map   = get_field('contacts_map', $loc_id);
}

$settings = get_posts([
    'post_type'      => 'site_settings',
    'posts_per_page' => 1,
    'post_status'    => 'publish',
]);

$settings_time = '';
$settings_adr = '';
$settings_tel1 = '';
$settings_tel2 = '';
$settings_vk = '';
$settings_tg = '';
$settings_insta = '';

if (!empty($settings)) {
    $settings_id = $settings[0]->ID;
    $settings_time = get_field('working_time', $settings_id);
    $settings_adr = get_field('address', $settings_id);
    $settings_tel1 = get_field('tel1', $settings_id);
    $settings_tel2 = get_field('tel2', $settings_id);
    $settings_vk = get_field('vk', $settings_id);;
    $settings_tg = get_field('telegram', $settings_id);;
    $settings_insta = get_field('insta', $settings_id);;
}
?>

<div class="main-loc <?php echo !is_page('contacts') ? '' : 'main-loc_contact'; ?>">
    <div class="container">
        <div class="main-top">
            <div class="main-top-lt">
                <div class="main-top-title">
                    <?php if (is_page('contacts')) : ?>
                        Наши <span>контакты</span>
                    <?php else : ?>
                        <?php echo wp_kses_post($loc_title); ?>
                    <?php endif; ?>
                </div>

                <?php if ($loc_text) : ?>
                    <p>
                        <?php echo esc_html($loc_text); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <div class="main-loc-row">
            <div class="main-loc-item">
                <span>
                    Режим работы:
                </span>
                <?php echo esc_html($settings_time); ?>
            </div>
            <div class="main-loc-item">
                <span>
                    Наш адрес:
                </span>
                <?php echo esc_html($settings_adr); ?>
            </div>
            <?php if (is_page('contacts')) : ?>
                <div class="main-loc-item">
                    <span>
                        Мы в социальных сетях:
                    </span>
                    <div class="main-loc-item-soc">
                        <a href="<?php echo esc_html($settings_vk); ?>">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/contact/vk.svg' ); ?>" alt="">
                        </a>
                        <a href="<?php echo esc_html($settings_tg); ?>">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/contact/tg.svg' ); ?>" alt="">
                        </a>
                        <a href="<?php echo esc_html($settings_insta); ?>">
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/contact/insta.svg' ); ?>" alt="">
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            <div class="main-loc-add">
                <a href="tel:+<?php echo preg_replace('/\D+/', '', $settings_tel1); ?>">
                    +<?php echo preg_replace('/\D+/', '', $settings_tel1); ?>
                </a>
                <a href="tel:+<?php echo preg_replace('/\D+/', '', $settings_tel2); ?>">
                    +<?php echo preg_replace('/\D+/', '', $settings_tel2); ?>
                </a>
            </div>
        </div>

        <?php if ($loc_map) : ?>
            <div class="main-loc-map">
                <iframe src="<?php echo esc_url($loc_map); ?>" frameborder="0"></iframe>
            </div>
        <?php endif; ?>
    </div>
</div>
