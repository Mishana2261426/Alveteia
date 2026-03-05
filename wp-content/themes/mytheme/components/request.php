<?php
$settings_id = alter_get_settings_post_id();

$tg  = $settings_id ? get_field('telegram',  $settings_id) : '';
$wa  = $settings_id ? get_field('whatsapp',  $settings_id) : '';
$max = $settings_id ? get_field('max', $settings_id) : '';

$icons_base = get_template_directory_uri() . '/assets/img/header';
?>

<div class="main-request">
	<div class="container">
		<div class="main-request-cont">
			<div class="main-request-cont-title">Запишитесь на&nbsp;прием</div>
			<p>Позаботьтесь о здоровье вашего питомца уже сегодня!</p>

			<?php if ( $tg || $wa || $max ) : ?>
				<div class="main-request-soc">
					<?php if ( $tg ) : ?>
						<a href="<?php echo esc_url($tg); ?>" target="_blank" rel="noopener noreferrer">
							<img src="<?php echo esc_url($icons_base . '/tg.svg'); ?>" alt="">
							Telegram
						</a>
					<?php endif; ?>

					<?php if ( $wa ) : ?>
						<a href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener noreferrer">
							<img src="<?php echo esc_url($icons_base . '/wa.svg'); ?>" alt="">
							WhatsApp
						</a>
					<?php endif; ?>

					<?php if ( $max ) : ?>
						<a href="<?php echo esc_url($max); ?>" target="_blank" rel="noopener noreferrer">
							<img src="<?php echo esc_url($icons_base . '/max.svg'); ?>" alt="">
							Max
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<button class="main-banner-cont-btn" type="button" data-popup-open="visit">
				<span></span>
				Записаться на прием
			</button>
		</div>
	</div>
</div>
