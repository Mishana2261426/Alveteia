<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {
    Container::make('post_meta', 'Блок: Приём')
        ->where('post_type', '=', 'service')
        ->add_fields([
            Field::make('text', 'visit_title', 'Заголовок (title)'),

            Field::make('rich_text', 'visit_text', 'Текст (text)'),

            Field::make('complex', 'visit_items', 'Этапы приёма')
                ->set_collapsed(true)
                ->add_fields([
                    Field::make('image', 'image', 'Картинка')
                        ->set_value_type('id')
                        ->set_width(30),

                    Field::make('text', 'title', 'Заголовок')
                        ->set_width(35),

                    Field::make('textarea', 'text', 'Текст')
                        ->set_width(35),
                ])
                ->set_header_template('<%- title ? title : "Элемент приёма" %>'),
        ]);
});
