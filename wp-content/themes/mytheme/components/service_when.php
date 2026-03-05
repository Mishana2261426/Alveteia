<?php
// Для кастомного типа записи service
$post_id = get_queried_object_id();

// Carbon Fields
$title = carbon_get_post_meta($post_id, 'service_when_title');
$items = carbon_get_post_meta($post_id, 'service_when_items'); // массив complex
?>

<div class="service-when">
  <div class="container">

    <?php if (!empty($title)) : ?>
      <div class="main-top">
        <div class="main-top-title"><?php echo wp_kses_post($title); ?></div>
      </div>
    <?php endif; ?>

    <?php if (!empty($items) && is_array($items)) : ?>
      <div class="service-when__list">
        <ul>
          <?php foreach ($items as $item) :
            $text = $item['title'] ?? '';
            if (!$text) continue;
          ?>
            <li class="service-when__item"><?php echo wp_kses_post($text); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

  </div>
</div>
