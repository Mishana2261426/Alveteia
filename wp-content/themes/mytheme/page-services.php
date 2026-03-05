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
<?php get_template_part('components/service_our')?>
<?php get_template_part('components/why')?>
<?php get_template_part('components/request'); ?>
<?php get_template_part('components/promo_perm'); ?>
<?php get_template_part('components/store'); ?>
<?php get_template_part('components/faq'); ?>
<?php get_template_part('components/request'); ?>
<?php get_template_part('components/clinic'); ?>
<?php get_template_part('components/doctors'); ?>
<?php get_template_part('components/reviews'); ?>
<?php get_template_part('components/main-blog'); ?>
<?php get_template_part('components/request'); ?>
<?php get_footer(); ?>
