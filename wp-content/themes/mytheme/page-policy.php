<?php get_header(); ?>
<?php
get_template_part(
    'components/banner_policy',
    null,
    [
        'full'   => true
    ]
); 
?>
<?php get_template_part('components/blog_content'); ?>
<?php get_footer(); ?>