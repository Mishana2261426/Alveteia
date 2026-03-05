<?php
// footer.php
$settings = get_posts([
    'post_type'      => 'site_settings',
    'posts_per_page' => 1,
    'post_status'    => 'publish',
]);

$settings_time = '';
$settings_adr = '';
$settings_tel1 = '';
$settings_tel2 = '';
$settings_tg = '';
$settings_wa = '';
$settings_max = '';
$settings_footer_text = '';
$settings_footer_conf = '';
$settings_footer_agr = '';


if (!empty($settings)) {
    $settings_id = $settings[0]->ID;
    $settings_time = get_field('working_time', $settings_id);
    $settings_adr = get_field('address', $settings_id);
    $settings_tel1 = get_field('tel1', $settings_id);
    $settings_tel2 = get_field('tel2', $settings_id);
    $settings_tg = get_field('telegram', $settings_id);
    $settings_wa = get_field('whatsapp', $settings_id);
    $settings_max = get_field('max', $settings_id);
    $settings_footer_text = get_field('footer_text', $settings_id);
    $settings_footer_conf = get_field('conf_link', $settings_id);
    $settings_footer_agr = get_field('agr_link', $settings_id);
}
?>

<div class="pop" data-popup="cons" aria-hidden="true">
    <form class="pop-cont js-pop-form" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
        <button type="button" class="pop-close" data-popup-close aria-label="Закрыть"></button>
        <div class="pop-title">Получить консультацию</div>

        <input type="hidden" name="action" value="wp_send_popup_form">
        <input type="hidden" name="form_type" value="cons">
        <?php wp_nonce_field('wp_send_popup_form', 'nonce'); ?>

        <label class="pop-label">
            Ваше ФИО*
            <input type="text" name="name" placeholder="Иванова Мария" required>
        </label>

        <label class="pop-label">
            Ваш телефон*
            <input type="text" name="phone" placeholder="+7 (900) 000-00-00" required>
        </label>

        <label class="pop-label">
            Сообщение
            <textarea name="message" placeholder="Ваш вопрос"></textarea>
        </label>

        <label class="pop-check">
            <input type="checkbox" name="agree" required>
            <span class="pop-check_d"></span>
            <span class="pop-check-text">Нажимая кнопку "Отправить", я соглашаюсь на обработку моих персональных данных в соотв. с ФЗ от 27.07.2006 №152-ФЗ на условиях и для целей, определенных Согласием на обработку персональных данных</span>
        </label>

        <input type="submit" value="отправить">
    </form>
</div>

<div id="global-form-status" class="form-status" aria-live="polite">
    <span>

    </span>
</div>

<div class="pop" data-popup="visit" aria-hidden="true">
    <form class="pop-cont js-pop-form" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
        <button type="button" class="pop-close" data-popup-close aria-label="Закрыть"></button>
        <div class="pop-title">Записаться на прием</div>

        <input type="hidden" name="action" value="wp_send_popup_form">
        <input type="hidden" name="form_type" value="visit">
        <?php wp_nonce_field('wp_send_popup_form', 'nonce'); ?>

        <label class="pop-label">
            Ваше ФИО*
            <input type="text" name="name" placeholder="Иванова Мария" required>
        </label>

        <label class="pop-label">
            Ваш телефон*
            <input type="text" name="phone" placeholder="+7 (900) 000-00-00" required>
        </label>

        <label class="pop-label">
            Питомец
            <input type="text" name="pet" placeholder="Собака, кошка или другой">
        </label>

        <label class="pop-label">
            Выберите услугу*
            <div class="cselect" data-select>
                <input type="hidden" name="service" value="">
                <button type="button" class="cselect__btn" data-select-btn>
                    <span class="cselect__value" data-select-value>Выберите услугу</span>
                </button>
                <ul class="cselect__list" data-select-list role="listbox" tabindex="-1">
                <?php
                $services = get_posts([
                    'post_type'      => 'service',
                    'post_status'    => 'publish',
                    'posts_per_page' => -1,
                    'orderby'        => 'title',
                    'order'          => 'ASC',
                ]);

                if ($services) :
                    foreach ($services as $service) :
                ?>
                    <li
                        class="cselect__option"
                        data-select-option
                        data-value="<?php echo esc_attr($service->ID); ?>"
                    >
                        <?php echo esc_html($service->post_title); ?>
                    </li>
                <?php
                    endforeach;
                    wp_reset_postdata();
                endif;
                ?>
            </ul>

            </div>
        </label>
        <input type="hidden" name="doctor_id" value="">
        <input type="hidden" name="doctor_name" value="">
        <label class="pop-check">
            <input type="checkbox" name="agree" required>
            <span class="pop-check_d"></span>
            <span class="pop-check-text">Нажимая кнопку "Отправить", я соглашаюсь на обработку моих персональных данных в соотв. с ФЗ от 27.07.2006 №152-ФЗ на условиях и для целей, определенных Согласием на обработку персональных данных</span>
        </label>

        <input type="submit" value="отправить">
    </form>
</div>


<div class="pop" data-popup="vac" aria-hidden="true">
    <form class="pop-cont js-pop-form" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
        <button type="button" class="pop-close" data-popup-close aria-label="Закрыть"></button>
        <div class="pop-title">Хочу работать с вами!</div>

        <input type="hidden" name="action" value="wp_send_popup_form">
        <input type="hidden" name="form_type" value="vac">
        <?php wp_nonce_field('wp_send_popup_form', 'nonce'); ?>

        <label class="pop-label">
            Ваше ФИО*
            <input type="text" name="name" placeholder="Иванова Мария" required>
        </label>

        <label class="pop-label">
            Ваш телефон*
            <input type="text" name="phone" placeholder="+7 (900) 000-00-00" required>
        </label>

        <label class="pop-label">
            Вакансия
            <input type="text" name="vacancy" placeholder="Ветеринарный врач" value="">
        </label>

        <label class="pop-label">
            Сообщение
            <textarea name="message" placeholder="Ваш вопрос"></textarea>
        </label>

        <label class="pop-check">
            <input type="checkbox" name="agree" required>
            <span class="pop-check_d"></span>
            <span class="pop-check-text">Нажимая кнопку "Отправить", я соглашаюсь на обработку моих персональных данных в соотв. с ФЗ от 27.07.2006 №152-ФЗ на условиях и для целей, определенных Согласием на обработку персональных данных</span>
        </label>

        <input type="submit" value="отправить">
    </form>
</div>

<div class="cookie" id="cookie-banner">
    <div class="cookie-text">
        Мы используем файлы cookie для улучшения работы сайта, персонализации сервисов и анализа трафика. Продолжая пользоваться сайтом, вы соглашаетесь с использованием файлов cookie. Подробнее в <a href="#">Политике конфиденциальности</a>.
    </div>
    <button id="cookie-accept">
        принять
    </button>
</div>

<footer class="footer">
    <div class="container">
        <div class="footer-lt">
            <a href="<?php echo esc_url( home_url('/') ); ?>" class="footer-logo">
                <div class="footer-logo-pic">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/footer/logo_pic.svg' ); ?>" alt="">
                </div>
                <div class="footer-logo-cont">
                    <div class="footer-logo-cont-text">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/footer/logo_text.svg' ); ?>" alt="">
                    </div>
                    <div class="footer-logo-cont-add">
                        Ветеринарная клиника / Ветаптека / Зоомагазин
                    </div>
                </div>
            </a>

            <div class="footer-lt-add">
                <?php
                    echo wp_kses_post($settings_footer_text)
                ?>
            </div>
        </div>

        <div class="footer-rt">
            <a href="tel:<?php echo preg_replace('/\D+/', '', $settings_tel1); ?>" class="footer-rt-num">
                +<?php echo preg_replace('/\D+/', '', $settings_tel1); ?>
            </a>
            <nav class="footer-nav">
                <?php
                wp_nav_menu([
                    'theme_location' => 'footer_menu',
                    'container'      => false,
                    'menu_class'     => 'footer-menu',
                    'fallback_cb'    => false,
                    'depth'          => 1,
                ]);
                ?>
            </nav>
            <div class="footer-rt-add">
                <a href="<?php echo esc_url( get_permalink( get_page_by_path('policy') ) ); ?>">
                    Политика конфиденциальности
                </a>
                <a href="<?php echo esc_url( $settings_footer_agr); ?>">
                    Пользовательское соглашение
                </a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
