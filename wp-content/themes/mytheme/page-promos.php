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
<?php get_template_part('components/promo_actual'); ?>
<?php get_template_part('components/promo_perm'); ?>
<?php get_template_part('components/main-blog'); ?>
<?php get_template_part('components/request'); ?>
<?php get_footer(); ?>