<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {

    Container::make('post_meta', 'Услуги / кнопки')
        ->where('post_type', '=', 'doctor')
        ->or_where('post_type', '=', 'service')
        ->add_fields([

            // Заголовок блока
            Field::make('text', 'services_block_title', 'Заголовок блока'),

            // Репитер кнопок
            Field::make('complex', 'services_block_buttons', 'Кнопки')
                ->set_collapsed(true)
                ->add_fields([
                    Field::make('text', 'button_text', 'Текст кнопки')
                        ->set_width(100),
                    Field::make('text', 'button_link', 'Ссылка кнопки')
                ])
                ->set_header_template('<%- button_text ? button_text : "Кнопка" %>'),

            // Кнопка "Записаться"
            Field::make('text', 'services_block_main_btn', 'Текст основной кнопки')
                ->set_help_text('Если поле пустое — кнопка не выводится'),
        ]);
});
