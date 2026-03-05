<?php
    $front_id = (int) get_queried_object_id(); // ID текущей страницы (главной)
    $title    = get_field('banner_title', $front_id);
    $image    = get_field('banner_image', $front_id);
    $btn_text = get_field('banner_btn_text', $front_id);

    $badge1_top  = get_field('badge1_top', $front_id);
    $badge1_text = get_field('badge1_text', $front_id);

    $badge2_top  = get_field('badge2_top', $front_id);
    $badge2_text = get_field('badge2_text', $front_id);
?>
<section class="main-banner">
    <div class="container">
        <div class="main-banner-cont">
            <h1>
                <?php echo wp_kses_post( $title ); ?>
            </h1>
            <div class="main-banner-pic">
                <img src="<?php echo esc_html( $image );?>" alt="">
                <video autoplay muted loop playsinline>
                    <source src="<?php echo get_template_directory_uri(); ?>/assets/cat.mp4" type="video/mp4">
                    Ваш браузер не поддерживает видео.
                </video>
            </div>
            <button class="main-banner-cont-btn" data-popup-open="visit">
                <span>

                </span>
                <?php echo esc_html( $btn_text );?>
            </button>
        </div>
        <div class="main-banner-add">
            <div>
                <span>
                    <?php echo esc_html( $badge1_top );?>
                </span>
                <p>
                    <?php echo wp_kses_post( $badge1_text );?>
                </p>
            </div>
            <div>
                <span>
                    <?php echo esc_html( $badge2_top );?> <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/main-banner/star.svg' ); ?>" alt="">
                </span>
                <p>
                    <?php echo wp_kses_post( $badge2_text );?>
                </p>
            </div>
        </div>
    </div>
</section>