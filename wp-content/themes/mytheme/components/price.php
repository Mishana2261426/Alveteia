<?php
$post_id = (int) get_queried_object_id();
$rows    = carbon_get_post_meta($post_id, 'service_prices'); // complex

if (empty($rows) || !is_array($rows)) {
    return;
}

// taxonomy slug — замени на свой, если другой
$tax = 'price_type';

// группируем строки по типу (slug)
$grouped = [];
foreach ($rows as $r) {
    $type = (string) ($r['type'] ?? '');
    if (!$type) {
        $type = 'no_type';
    }
    $grouped[$type][] = $r;
}

// получаем красивые названия типов в том порядке, как термы в админке
$terms = get_terms([
    'taxonomy'   => $tax,
    'hide_empty' => false,
]);

$type_labels = [];
if (!is_wp_error($terms)) {
    foreach ($terms as $t) {
        $type_labels[$t->slug] = $t->name;
    }
}

// чтобы "no_type" тоже не потерялся
if (isset($grouped['no_type']) && !isset($type_labels['no_type'])) {
    $type_labels['no_type'] = 'Без категории';
}

// порядок вывода: сначала термы (как в таксономии), потом всё остальное
$ordered_keys = array_keys($type_labels);
foreach (array_keys($grouped) as $k) {
    if (!in_array($k, $ordered_keys, true)) {
        $ordered_keys[] = $k;
    }
}

$first = true;
?>

<div class="service-price">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title"><span>Цены</span></div>
        </div>

        <div class="service-price-row">

            <?php foreach ($ordered_keys as $type_key) :
                if (empty($grouped[$type_key])) {
                    continue;
                }

                $type_title = $type_labels[$type_key] ?? $type_key;
                $item_class = 'service-price-item' . ($first ? ' active' : '');
                $first = false;
            ?>
                <div class="<?php echo esc_attr($item_class); ?>">
                    <div class="service-price-top">
                        <?php echo esc_html($type_title); ?>
                        <span></span>
                    </div>
                    <div class="service-price-cont">
                    <?php foreach ($grouped[$type_key] as $r) :
                        $title    = (string) ($r['title'] ?? '');
                        $text     = (string) ($r['text'] ?? '');
                        $price    = (string) ($r['price'] ?? '');

                        $btn_text = (string) ($r['btn_text'] ?? 'Записаться на прием');
                        $btn_link = (string) ($r['btn_link'] ?? '#');

                        // если строка совсем пустая — пропускаем
                        if (!$title && !$text && $price === '') {
                            continue;
                        }

                        // Комбо-лейбл: "Группа — Позиция"
                        // $type_title приходит снаружи (из твоего кода выше)
                        $combo_label = (string) $type_title;
                        if ($title) {
                            $combo_label .= ' — ' . $title;
                        }
                    ?>
                        <div class="service-price-cont-a">
                            <?php if ($title) : ?>
                                <div class="service-price-cont-a-title">
                                    <?php echo esc_html($title); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($text) : ?>
                                <div class="service-price-cont-a-text">
                                    <?php echo wp_kses_post(wpautop($text)); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($price !== '') : ?>
                                <div class="service-price-cont-a-price">
                                    <?php echo 'от ' . esc_html($price) . ' ₽'; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($btn_text) : ?>
                                <?php if ($btn_link && $btn_link !== '#') : ?>
                                    <a class="service-price-cont-a-btn" href="<?php echo esc_url($btn_link); ?>">
                                        <span></span>
                                        <?php echo esc_html($btn_text); ?>
                                    </a>
                                <?php else : ?>
                                    <button
                                        class="service-price-cont-a-btn js-visit-open-price"
                                        type="button"
                                        data-popup-open="visit"
                                        data-service-label="<?php echo esc_attr($combo_label); ?>"
                                    >
                                        <span></span>
                                        <?php echo esc_html($btn_text); ?>
                                    </button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                </div>
            <?php endforeach; ?>

            <?php if ( ! is_page('prices') ) : ?>
                <a href="<?php echo esc_url(home_url('/prices/')); ?>" class="main-services-more">
                    посмотреть все цены
                </a>
            <?php endif; ?>

        </div>
    </div>
</div>
