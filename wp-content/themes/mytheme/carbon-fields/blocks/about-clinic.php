<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {
    Container::make('post_meta', 'Блок: О клинике')
        ->where('post_type', '=', 'page')
        ->or_where('post_type', '=', 'service')
        ->add_fields([
            Field::make('text', 'about_title', 'Заголовок (title)')
                ->set_width(50),

            Field::make('text', 'about_btn_text', 'Текст кнопки (btn_text)')
                ->set_width(50),

            Field::make('rich_text', 'about_text', 'Текст (спойлер)'),
            Field::make('rich_text', 'about_text_full', 'Текст'),
            Field::make('text', 'about_btn_link', 'Ссылка кнопки (btn_link)')
                ->set_attribute('type', 'url')
                ->set_help_text('Например: https://site.ru/about или /about/'),

            Field::make('media_gallery', 'about_gallery', 'Галерея (gallery)')
                ->set_type(['image'])
                ->set_help_text('Добавь 3–10 изображений.'),
        ]);
});
