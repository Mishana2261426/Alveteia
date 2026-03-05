<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {

    Container::make('post_meta', 'Настройки страницы')
        ->where('post_type', '=', 'page') // только для страниц
        ->add_fields([
            Field::make('text', 'page_h1', 'H1 (переопределить)'),
            Field::make('select', 'address_block_variant', 'Вариант блока адреса')
                ->set_default_value('default')
                ->add_options([
                    'default' => 'Обычный',
                    'wide'    => 'Широкий',
                ]),
            Field::make('checkbox', 'hide_address_block', 'Скрыть блок адреса'),
        ]);

});
