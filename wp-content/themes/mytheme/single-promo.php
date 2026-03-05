<?php get_header(); ?>
<?php
get_template_part(
    'components/banner_promo',
    null,
    [
        'full'   => true
    ]
); 
?>
<?php get_template_part('components/promo_why'); ?>
<?php get_template_part('components/promo_adv'); ?>
<?php get_template_part('components/request'); ?>
<?php get_template_part('components/faq'); ?>
<?php get_template_part('components/promo_perm'); ?>
<?php get_template_part('components/request'); ?>
<?php get_footer(); ?>