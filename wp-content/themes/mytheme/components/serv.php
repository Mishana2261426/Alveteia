<?php
/**
 * service-serv block (как было раньше) — один файл для doctor + service
 *
 * /doctor/:
 *  - выводит УСЛУГИ, привязанные к доктору по ACF service_rel (у услуг)
 *  - дополнительно добавляет услуги из ACF doctor_rel (у доктора)
 *  - объединяет, убирает дубли
 *
 * /service/:
 *  - выводит старые Carbon Fields buttons/main_btn (как раньше), без связей
 */

$post_id   = get_the_ID();
$post_type = get_post_type($post_id);

/* =========================================================
 * DOCTOR → услуги (service_rel + doctor_rel) + дедупликация
 * ========================================================= */
if ($post_type === 'doctor') {

    $doctor_id = (int) get_queried_object_id();

    // Заголовок и попап-кнопка — как раньше (Carbon)
    $title    = carbon_get_post_meta($doctor_id, 'services_block_title');
    $main_btn = carbon_get_post_meta($doctor_id, 'services_block_main_btn');

    // 1) Услуги по обратной связи: service_rel (ACF у услуг) содержит текущего доктора (serialized -> LIKE)
    $q = new WP_Query([
        'post_type'      => 'service',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'meta_query'     => [
            [
                'key'     => 'service_rel',
                'value'   => '"' . $doctor_id . '"',
                'compare' => 'LIKE',
            ],
        ],
    ]);

    $ids_from_service_rel = !empty($q->posts) ? array_map('intval', $q->posts) : [];
    wp_reset_postdata();

    // 2) Услуги по прямой связи: doctor_rel (ACF у доктора -> услуги)
    $doctor_rel = get_field('doctor_rel', $doctor_id);
    if (!empty($doctor_rel) && !is_array($doctor_rel)) {
        $doctor_rel = [$doctor_rel];
    }

    $ids_from_doctor_rel = [];
    if (!empty($doctor_rel) && is_array($doctor_rel)) {
        foreach ($doctor_rel as $item) {
            if (is_object($item) && !empty($item->ID)) {
                $ids_from_doctor_rel[] = (int) $item->ID;
            } elseif (is_numeric($item)) {
                $ids_from_doctor_rel[] = (int) $item;
            } elseif (is_array($item) && !empty($item['ID'])) {
                $ids_from_doctor_rel[] = (int) $item['ID'];
            }
        }
    }

    // 3) Объединяем и убираем дубли
    $service_ids = array_values(array_unique(array_filter(array_merge(
        $ids_from_service_rel,
        $ids_from_doctor_rel
    ))));

    // 4) Защита: оставляем только service + только опубликованные
    $service_ids = array_values(array_filter($service_ids, function ($sid) {
        return (get_post_type($sid) === 'service') && (get_post_status($sid) === 'publish');
    }));

    // Нечего выводить
    if (empty($service_ids) && empty($main_btn)) {
        return;
    }
    ?>

    <div class="service-serv">
        <div class="container">

            <?php if (!empty($title)) : ?>
                <div class="main-top">
                    <div class="main-top-title"><?= wp_kses_post($title); ?></div>
                </div>
            <?php endif; ?>

            <div class="service-serv-row">

                <?php foreach ($service_ids as $service_id) :
                    $href = get_permalink($service_id);
                    if (!$href) continue;
                ?>
                    <a href="<?= esc_url($href); ?>" class="service-serv-item">
                        <?= esc_html(get_the_title($service_id)); ?>
                        <span></span>
                    </a>
                <?php endforeach; ?>

                <?php if (!empty($main_btn)) : ?>
                    <button
                        type="button"
                        class="main-banner-cont-btn js-visit-open-subservice"
                        data-popup-open="visit"
                        data-subservice="<?= esc_attr(trim((string) $main_btn)); ?>"
                    >
                        <span></span>
                        <?= esc_html($main_btn); ?>
                    </button>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <?php
    return;
}

/* =========================================================
 * SERVICE → как раньше (Carbon Fields buttons/main_btn)
 * ========================================================= */
if ($post_type === 'service') {

    $title    = carbon_get_post_meta($post_id, 'services_block_title');
    $buttons  = carbon_get_post_meta($post_id, 'services_block_buttons');
    $main_btn = carbon_get_post_meta($post_id, 'services_block_main_btn');

    if (empty($buttons) && empty($main_btn)) {
        return;
    }
    ?>

    <div class="service-serv">
        <div class="container">

            <?php if (!empty($title)) : ?>
                <div class="main-top">
                    <div class="main-top-title"><?= wp_kses_post($title); ?></div>
                </div>
            <?php endif; ?>

            <div class="service-serv-row">

                <?php if (!empty($buttons) && is_array($buttons)) : ?>
                    <?php foreach ($buttons as $btn) :

                        $text = isset($btn['button_text']) ? trim((string) $btn['button_text']) : '';
                        $link = isset($btn['button_link']) ? trim((string) $btn['button_link']) : '';

                        if (!$text) continue;

                        $href = $link ? esc_url($link) : '#';
                    ?>
                        <a href="<?= $href; ?>" class="service-serv-item">
                            <?= esc_html($text); ?>
                            <span></span>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!empty($main_btn)) : ?>
                    <button
                        type="button"
                        class="main-banner-cont-btn js-visit-open-subservice"
                        data-popup-open="visit"
                        data-subservice="<?= esc_attr(trim((string) $main_btn)); ?>"
                    >
                        <span></span>
                        <?= esc_html($main_btn); ?>
                    </button>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <?php
    return;
}

// если подключили не на doctor/service — ничего не выводим
return;
