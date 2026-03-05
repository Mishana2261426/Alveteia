<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {

    // Находим страницу /about
    $about_page = get_page_by_path('about', OBJECT, 'page');
    $about_id   = $about_page ? (int) $about_page->ID : 0;

    $container = Container::make('post_meta', 'Блок с цифрами')
        ->add_fields([

            Field::make('text', 'num_title', 'Заголовок'),

            Field::make('textarea', 'num_text', 'Текст')
                ->set_rows(3),

            Field::make('complex', 'num_items', 'Элементы')
                ->set_collapsed(true)
                ->add_fields([
                    Field::make('text', 'num_item_title', 'Заголовок'),
                    Field::make('text', 'num_item_text', 'Текст'),
                ])
                ->set_header_template('<%- num_item_title ? num_item_title : "Элемент" %>'),
        ]);

    // 1) Для всех услуг
    $container->where('post_type', '=', 'service');

    // 2) ИЛИ для страницы /about
    if ($about_id) {
        $container->or_where('post_id', '=', $about_id);
    }
});
