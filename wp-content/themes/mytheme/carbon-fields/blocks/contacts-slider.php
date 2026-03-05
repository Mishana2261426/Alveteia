<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {

    $contacts_page   = get_page_by_path('contacts', OBJECT, 'page');
    $contacts_id     = $contacts_page ? (int) $contacts_page->ID : 0;

    $vetapteka_page  = get_page_by_path('vetapteka', OBJECT, 'page');
    $vetapteka_id    = $vetapteka_page ? (int) $vetapteka_page->ID : 0;

    // Если обе страницы не найдены — ничего не регистрируем
    if ($contacts_id === 0 && $vetapteka_id === 0) {
        return;
    }

    $container = Container::make('post_meta', 'Слайдер');

    if ($contacts_id > 0) {
        $container->where('post_id', '=', $contacts_id);
    } else {
        // если contacts не найден, но vetapteka найден — стартуем с него
        $container->where('post_id', '=', $vetapteka_id);
    }

    if ($contacts_id > 0 && $vetapteka_id > 0) {
        $container->or_where('post_id', '=', $vetapteka_id);
    } elseif ($vetapteka_id > 0 && $contacts_id === 0) {
        // уже добавлено в where выше, ничего не делаем
    }

    $container->add_fields([
        Field::make('text', 'contacts_slider_title', 'Заголовок'),
        Field::make('text', 'contacts_slider_text', 'Текст'),
        Field::make('media_gallery', 'contacts_slider_gallery', 'Галерея')
            ->set_type(['image']),
    ]);
});
