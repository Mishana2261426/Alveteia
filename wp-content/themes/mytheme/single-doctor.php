<?php get_header(); ?>
<?php
get_template_part(
    'components/banner_doctor',
    null,
    [
        'full'   => true
    ]
); 
?>
<?php get_template_part('components/doctor_slider'); ?>
<?php get_template_part('components/doctor_exp'); ?>
<?php get_template_part('components/doctor_sert'); ?>
<?php get_template_part('components/serv'); ?>
<?php get_template_part('components/reviews'); ?>
<?php get_template_part('components/doctor_team'); ?>
<?php get_template_part('components/main-blog'); ?>
<?php get_template_part('components/request'); ?>
<?php get_footer(); ?>