<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {

    $services_page = get_page_by_path('prices');
    $services_id   = $services_page ? (int) $services_page->ID : 0;

    $container = Container::make('post_meta', 'Блок: Цены')
        ->add_fields([
            Field::make('complex', 'service_prices', 'Позиции прайса')
                ->set_collapsed(true)
                ->add_fields([
                    Field::make('select', 'type', 'Тип')
                        ->add_options('mytheme_get_price_type_options')
                        ->set_width(25),

                    Field::make('text', 'title', 'Название (например: Первичный приём)')
                        ->set_width(35),

                    Field::make('textarea', 'text', 'Описание')
                        ->set_width(25),

                    Field::make('text', 'price', 'Цена (₽)')
                        ->set_attribute('type', 'number')
                        ->set_width(15),
                ])
                ->set_header_template('<%- title ? title : "Позиция" %>'),
        ]);

    $container->where('post_type', '=', 'service');

    // 2) ИЛИ для конкретной страницы /services
    if ($services_id) {
        $container->or_where('post_id', '=', $services_id);
    }

});

/**
 * Подтягиваем варианты из таксономии price_type
 * Возвращаем: ['slug' => 'Название']
 */
function mytheme_get_price_type_options(): array
{
    $terms = get_terms([
        'taxonomy'   => 'price_type', // <-- замени на свой taxonomy slug
        'hide_empty' => false,
    ]);

    $out = [];

    if (is_wp_error($terms) || empty($terms)) {
        return $out;
    }

    foreach ($terms as $t) {
        $out[$t->slug] = $t->name;
    }

    return $out;
}

