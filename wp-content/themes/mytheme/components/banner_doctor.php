<?php 
$full = $args['full'] ?? false;
$post_id     = get_queried_object_id();
$title       = get_field('doctor_name', $post_id);
$title_sub   = get_field('doctor_specd', $post_id);
$desc_full   = get_field('doctor_spec', $post_id);
$banner_pic  = get_field('doctor_pic', $post_id);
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

      <?php
      $doctor_id = get_the_ID();
      $doctor_name = get_the_title();

      $services_buttons = carbon_get_post_meta($doctor_id, 'services_block_buttons');
      $services_list = [];

      if (is_array($services_buttons)) {
          foreach ($services_buttons as $b) {
              $t = isset($b['button_text']) ? trim((string)$b['button_text']) : '';
              if ($t !== '') {
                  $services_list[] = $t;
              }
          }
      }
      ?>

      <a href="#"
      class="main-banner-cont-btn js-visit-open"
      data-popup-open="visit"
      data-doctor-id="<?php echo esc_attr($doctor_id); ?>"
      data-doctor-name="<?php echo esc_attr($doctor_name); ?>"
      data-services="<?php echo esc_attr(wp_json_encode($services_list, JSON_UNESCAPED_UNICODE)); ?>">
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