<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {

    // ID страницы about
    $about_page = get_page_by_path('about', OBJECT, 'page');
    $about_id   = $about_page ? (int) $about_page->ID : 0;

    Container::make('post_meta', 'Слайдер сертификатов')
        ->where('post_type', '=', 'doctor')
        ->or_where('post_id', '=', $about_id)
        ->add_fields([
            Field::make('text', 'sert_title', 'Заголовок'),
            Field::make('media_gallery', 'sert_gallery', 'Галерея')
                ->set_type(['image']),
        ]);
});