<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {
    $about_page = get_page_by_path('vetapteka', OBJECT, 'page');
    $about_id   = $about_page ? (int) $about_page->ID : 0;

    // Если страница не найдена — ничего не регистрируем
    if (!$about_id) {
        return;
    }

    Container::make('post_meta', 'Ассортимент и преимущества')
        ->where('post_id', '=', $about_id)
        ->add_fields([
            Field::make('text', 'vet_adv_title', 'Заголовок'),
            Field::make('complex', 'vet_adv_list', 'Список')
                ->set_collapsed(true)
                ->add_fields([
                    Field::make('text', 'vet_adv_list_text', 'Текст'),
                ])
                ->set_header_template('Элемент списка'),
            Field::make('complex', 'vet_adv_blocks', 'Блоки')
                ->set_collapsed(true)
                ->add_fields([
                    Field::make('text', 'vet_adv_blocks_text', 'Текст'),
                ])
                ->set_header_template('Блок'),
        ]);
});
