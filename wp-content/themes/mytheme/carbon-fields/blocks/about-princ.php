<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {

    // Находим страницу /about
    $about_page = get_page_by_path('about', OBJECT, 'page');
    $about_id   = $about_page ? (int) $about_page->ID : 0;

    // Если страница не найдена — ничего не регистрируем
    if (!$about_id) {
        return;
    }

    Container::make('post_meta', 'Наши принципы')
        ->where('post_id', '=', $about_id)
        ->add_fields([

            Field::make('text', 'about_princ_title', 'Заголовок'),

            Field::make('complex', 'about_princ_items', 'Элементы')
                ->set_collapsed(true)
                ->add_fields([
                    Field::make('text', 'about_princ_item_title', 'Заголовок'),
                    Field::make('text', 'about_princ_item_text', 'Текст'),
                ])
                ->set_header_template('<%- about_princ_item_title ? about_princ_item_title : "Элемент" %>'),
        ]);
});
