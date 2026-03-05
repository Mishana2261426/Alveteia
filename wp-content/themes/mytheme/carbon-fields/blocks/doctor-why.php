<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {

    // получаем страницу doctors по slug
    $doctors_page = get_page_by_path('doctors');

    if (!$doctors_page) {
        return;
    }

    Container::make('post_meta', 'Блок: Почему выбирают нашу команду')
        ->where('post_type', '=', 'page')
        ->where('post_id', '=', $doctors_page->ID)
        ->add_fields([
            Field::make('text', 'why_title', 'Заголовок (title)'),

            Field::make('complex', 'why_items', 'Карточки')
                ->set_collapsed(true)
                ->add_fields([
                    Field::make('text', 'title', 'Заголовок'),
                    Field::make('textarea', 'text', 'Текст'),
                ]),
        ]);
});
