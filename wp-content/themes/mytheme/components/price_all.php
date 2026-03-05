<?php
/**
 * Вывод "Цены" — собираем из ВСЕХ услуг (post_type: service),
 * группируем по type (slug терма таксономии price_type),
 * а в заголовке группы выводим ТОЛЬКО красивое название терма (name), не slug.
 */

$tax = 'price_type';

// 1) Берём все услуги
$service_ids = get_posts([
    'post_type'              => 'service',
    'post_status'            => 'publish',
    'posts_per_page'         => -1,
    'fields'                 => 'ids',
    'no_found_rows'          => true,
    'update_post_meta_cache' => false,
    'update_post_term_cache' => false,
]);

if (empty($service_ids)) {
    return;
}

// 2) Собираем ВСЕ строки цен из всех услуг и группируем по type (slug)
$grouped = [];

foreach ($service_ids as $service_id) {
    $rows = carbon_get_post_meta((int)$service_id, 'service_prices'); // complex

    if (empty($rows) || !is_array($rows)) {
        continue;
    }

    foreach ($rows as $r) {
        $type = (string) ($r['type'] ?? '');
        if (!$type) {
            $type = 'no_type';
        }
        $grouped[$type][] = $r;
    }
}

if (empty($grouped)) {
    return;
}

// 3) Получаем красивые названия типов из таксономии (slug => name)
$terms = get_terms([
    'taxonomy'   => $tax,
    'hide_empty' => false,
]);

$type_labels = [];
if (!is_wp_error($terms) && !empty($terms)) {
    foreach ($terms as $t) {
        $type_labels[$t->slug] = $t->name;
    }
}

// 4) Чтобы "no_type" тоже не потерялся и имел красивое имя
if (isset($grouped['no_type']) && !isset($type_labels['no_type'])) {
    $type_labels['no_type'] = 'Без категории';
}

// 5) Порядок вывода: сначала термы (как пришли из get_terms), потом всё остальное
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

                // ВАЖНО: выводим ТОЛЬКО красивое имя терма, НЕ slug.
                // Если терма нет — показываем "Без категории" (и всё равно НЕ показываем slug).
                $type_title = $type_labels[$type_key] ?? 'Без категории';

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
                                        <button class="service-price-cont-a-btn" type="button">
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

        </div>
    </div>
</div>
