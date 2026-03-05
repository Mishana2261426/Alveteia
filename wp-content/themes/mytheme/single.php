<?php get_header(); ?>
<?php
get_template_part(
    'components/banner_blog',
    null,
    [
        'full'   => true
    ]
); 
?>
<?php get_template_part('components/blog_content'); ?>
<?php get_footer(); ?>