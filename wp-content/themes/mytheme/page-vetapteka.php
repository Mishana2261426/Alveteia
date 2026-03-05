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
<?php get_template_part('components/vet_adv'); ?>
<?php get_template_part('components/contacts_slider'); ?>
<?php get_template_part('components/vet_products'); ?>
<?php get_template_part('components/request'); ?>
<?php get_template_part('components/reviews'); ?>
<?php get_template_part('components/main-contacts'); ?>
<?php get_template_part('components/main-blog'); ?>
<?php get_template_part('components/request'); ?>
<?php get_footer(); ?>