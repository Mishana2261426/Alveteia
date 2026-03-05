<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {

    Container::make('post_meta', 'Блок: Почему важно')
        ->where('post_type', '=', 'promo')
        ->add_fields([
            Field::make('text', 'promo_why_title', 'Заголовок'),
            Field::make('rich_text', 'promo_why_text', 'Текст'),
            Field::make('complex', 'promo_why_items', 'Карточки')
                ->set_collapsed(true)
                ->add_fields([
                    Field::make('image', 'image', 'Картинка')
                        ->set_value_type('id'),
                    Field::make('text', 'title', 'Заголовок'),
                    Field::make('textarea', 'text', 'Текст'),
                ])
                ->set_header_template('<%- title ? title : "Карточка" %>'),
        ]);
});
