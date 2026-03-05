<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {

    Container::make('post_meta', 'Блок: Когда обратиться')
        ->where('post_type', '=', 'service')
        ->add_fields([
            Field::make('text', 'service_when_title', 'Заголовок'),
            Field::make('complex', 'service_when_items', 'Элементы')
                ->set_collapsed(true)
                ->add_fields([
                    Field::make('text', 'title', 'Текст'),
                ])
                ->set_header_template('<%- title ? title : "Элемент" %>'),
        ]);
});
