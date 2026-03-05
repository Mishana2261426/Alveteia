<?php get_header(); ?>
<?php
get_template_part(
    'components/banner_solo_service',
    null,
    [
        'full'   => false
    ]
); 
?>
<?php get_template_part('components/clinic'); ?>
<?php get_template_part('components/doctor_video'); ?>
<?php get_template_part('components/doctor_spec'); ?>
<?php get_template_part('components/doctor_why'); ?>
<?php get_template_part('components/reviews'); ?>
<?php get_template_part('components/doctor_team'); ?>
<?php get_template_part('components/main-blog'); ?>
<?php get_template_part('components/request'); ?>
<?php get_footer(); ?>