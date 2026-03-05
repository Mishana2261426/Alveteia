<?php 
$full = $args['full'] ?? false;
$post_id     = get_queried_object_id();
$title       = get_field('promo_title', $post_id);
$title_permanent = get_field('promo_permanent_title', $post_id);
$perm = get_field('promo_permanent', $post_id);
$title_sub   = get_field('doctor_specd', $post_id);
$desc_full   = get_field('promo_text', $post_id);
$banner_pic  = get_field('promo_pic_main', $post_id);

$default_title = get_the_title($post_id);

if ($perm && !empty($title_permanent)) {
    $final_title = $title_permanent;
} elseif (!empty($title)) {
    $final_title = $title;
} else {
    $final_title = $default_title;
}
?>

<div class="service-banner">
  <div class="container">
    <div class="service-cont">

      <h1><?php echo wp_kses_post($final_title); ?></h1>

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

      <a href="#"
      class="main-banner-cont-btn js-visit-open"
      data-popup-open="visit"
      data-doctor-id=""
      data-doctor-name=""
      data-services="">
          <span></span>
          Записаться на прием
      </a>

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