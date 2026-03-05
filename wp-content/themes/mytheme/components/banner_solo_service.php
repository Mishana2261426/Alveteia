<?php 
$full = $args['full'] ?? false;
$result = $args['result'] ?? false;
$post_id     = get_queried_object_id();
$title       = get_field('banner_solo_title', $post_id);
$title_sub   = get_field('banner_solo_subtitle', $post_id);
$desc_full   = get_field('banner_solo_text', $post_id);
$banner_pic  = get_field('banner_solo_pic', $post_id);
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
      <?php elseif ($result): ?>
      <div class="service-cont-text">
        <?php echo $result; ?>
      </div>
      <?php endif; ?>
      <?php if (!is_page('search')) : ?>
      <?php if (is_page('vacancy')) : ?>
          <button class="main-banner-cont-btn" data-popup-open="vac">
              <span></span>
              написать нам
          </button>
      <?php elseif (is_page('vetapteka')): ?>
          <button class="main-banner-cont-btn" data-popup-open="cons">
              <span></span>
              получить консультацию
          </button>
      <?php else : ?>
          <button class="main-banner-cont-btn" data-popup-open="visit">
              <span></span>
              Записаться на прием
          </button>
      <?php endif; ?>
      <?php endif; ?>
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