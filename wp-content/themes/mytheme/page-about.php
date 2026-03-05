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
<?php get_template_part('components/about_mission'); ?>
<?php get_template_part('components/num_block')?>
<?php get_template_part('components/why')?>
<?php get_template_part('components/request')?>
<?php get_template_part('components/about_princ')?>
<?php get_template_part('components/doctors'); ?>
<?php get_template_part('components/about_history')?>
<?php get_template_part('components/about_text')?>
<?php get_template_part('components/doctor_sert')?>
<?php get_template_part('components/reviews'); ?>
<?php get_template_part('components/main-contacts'); ?>
<?php get_template_part('components/request')?>

<?php get_footer(); ?>