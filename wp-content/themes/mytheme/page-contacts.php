<?php get_header(); ?>
<?php
get_template_part(
    'components/banner_solo_service',
    null,
    [
        'full'   => true
    ]
); 
?>
<?php get_template_part('components/main-contacts'); ?>
<?php get_template_part('components/contacts_slider'); ?>
<?php get_template_part('components/doctor_video'); ?>
<?php get_template_part('components/request'); ?>
<?php get_footer(); ?>