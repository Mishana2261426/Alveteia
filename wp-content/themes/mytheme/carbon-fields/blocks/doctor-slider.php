<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {
    Container::make('post_meta', 'Галерея для слайдера')
        ->where('post_type', '=', 'doctor')
        ->add_fields([
            Field::make('media_gallery', 'doctor_slider_gallery', 'Галерея')
                ->set_type(['image']),
        ]);
});
