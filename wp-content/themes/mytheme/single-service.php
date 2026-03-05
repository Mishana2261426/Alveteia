<?php get_header(); ?>

<!-- <main class="service-single">
  <div class="container">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

      <h1><?php the_title(); ?></h1>

      <?php
        // ACF поле main_pic
        $img = get_field('main_pic');
        if ($img) :
      ?>
        <img src="<?php echo esc_url($img); ?>" alt="<?php the_title_attribute(); ?>">
      <?php endif; ?>

      <div class="content">
        <?php the_content(); ?>
      </div>

    <?php endwhile; endif; ?>
  </div>
</main> -->

<?php 
get_template_part(
    'components/banner_service',
    null,
    [
        'full'   => false
    ]
); 
?>
<?php get_template_part('components/service_when')?>
<?php get_template_part('components/num_block')?>
<?php get_template_part('components/request'); ?>
<?php get_template_part('components/why'); ?>
<?php get_template_part('components/service_visit')?>
<?php get_template_part('components/request'); ?>
<?php get_template_part('components/faq'); ?>
<?php get_template_part('components/clinic'); ?>
<?php get_template_part('components/serv'); ?>
<?php get_template_part('components/doctors'); ?>
<?php get_template_part('components/reviews'); ?>
<?php get_template_part('components/price'); ?>
<?php get_template_part('components/promo_perm'); ?>
<?php get_template_part('components/main-blog'); ?>
<?php get_template_part('components/request'); ?>
<?php get_footer(); ?>
