<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {

    $vacancy_page = get_page_by_path('vacancy', OBJECT, 'page');
    $vacancy_id   = $vacancy_page ? (int) $vacancy_page->ID : 0;

    $container = Container::make('post_meta', 'Опыт')
        ->where('post_type', '=', 'doctor');

    if ($vacancy_id > 0) {
        $container->or_where('post_id', '=', $vacancy_id);
    }

    $container->add_fields([
        Field::make('text', 'exp_title', 'Заголовок (title)'),

        Field::make('complex', 'exp_items', 'Блоки')
            ->set_collapsed(true)
            ->add_fields([
                Field::make('text', 'title', 'Заголовок'),
                Field::make('rich_text', 'text', 'Текст'),
            ])
            ->set_header_template('<%- title ? title : "Блок" %>'),
    ]);
});
