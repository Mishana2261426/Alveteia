<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {

    // Находим страницу /services
    $services_page = get_page_by_path('services', OBJECT, 'page');
    $services_id   = $services_page ? (int) $services_page->ID : 0;

    $container = Container::make('post_meta', 'F.A.Q.')
        ->add_fields([
            Field::make('complex', 'service_faq', 'Вопросы и ответы')
                ->set_collapsed(true)
                ->add_fields([
                    Field::make('text', 'question', 'Вопрос')->set_width(60),
                    Field::make('text', 'answer', 'Ответ')->set_width(100),
                    Field::make('image', 'q_avatar', 'Аватар (вопрос)'),
                    Field::make('image', 'a_avatar', 'Аватар (ответ)'),
                ])
                ->set_header_template('<%- question ? question : "Вопрос" %>'),
        ]);

    // 1) Для всех услуг
    $container->where('post_type', '=', 'service');

    // 2) ИЛИ для всех акций (promo)
    $container->or_where('post_type', '=', 'promo');

    // 3) ИЛИ для страницы /services
    if ($services_id) {
        $container->or_where('post_id', '=', $services_id);
    }
});
