<?php 
$full = $args['full'] ?? false;
$post_id     = get_queried_object_id();
$title       = get_the_title($post_id);
$title_sub   = get_field('title_sub', $post_id);
$desc_full   = get_field('desc_full', $post_id);
$banner_pic  = get_field('banner_pic', $post_id);
?>

<div class="service-banner">
  <div class="container">
    <div class="service-cont">

      <h1><?php echo wp_kses_post($title); ?></h1>

      <?php if ($title_sub): ?>
        <div class="service-cont-sub">
          <?php echo esc_html($title_sub); ?>
        </div>
      <?php endif; ?>

      <?php if ($desc_full): ?>
        <div class="service-cont-text">
          <?php echo $desc_full; ?>
        </div>
      <?php endif; ?>

      <button
          type="button"
          class="main-banner-cont-btn js-visit-open-service"
          data-popup-open="visit"
          data-service-id="<?php echo esc_attr(get_the_ID()); ?>"
          data-service-title="<?php echo esc_attr(get_the_title()); ?>"
      >
          <span></span>
          Записаться на прием
      </button>

    </div>

    <div class="service-side <?php echo $full ? 'service-side_full' : ''; ?>">
      <div class="service-side-pic">
        <?php if ($banner_pic): ?>
          <img src="<?php echo esc_url($banner_pic); ?>" alt="<?php the_title_attribute(); ?>">
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>

</div>