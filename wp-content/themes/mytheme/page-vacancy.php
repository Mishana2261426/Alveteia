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
<!-- <?php get_template_part('components/request'); ?> -->
<?php 
get_template_part(
    'components/doctor_exp',
    null,
    [
        'vac' => true
    ]
); 
?>
<?php get_template_part('components/about_princ')?>
<?php get_template_part('components/doctor_team')?>
<?php get_footer(); ?>