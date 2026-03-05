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
<?php get_template_part('components/blog_cont'); ?>
<?php get_template_part('components/request'); ?>
<?php get_footer(); ?>