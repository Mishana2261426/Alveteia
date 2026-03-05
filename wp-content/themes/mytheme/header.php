<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <title><?php echo esc_html( wp_get_document_title() ); ?></title> -->

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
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

if (!empty($settings)) {
    $settings_id = $settings[0]->ID;
    $settings_time = get_field('working_time', $settings_id);
    $settings_adr = get_field('address', $settings_id);
    $settings_tel1 = get_field('tel1', $settings_id);
    $settings_tel2 = get_field('tel2', $settings_id);
    $settings_tg = get_field('telegram', $settings_id);
    $settings_wa = get_field('whatsapp', $settings_id);
    $settings_max = get_field('max', $settings_id);
}
?>

<header class="header">
    <div class="container">
        <div class="header-top">
            <a href="<?php echo esc_url( home_url('/') ); ?>" class="header-logo"></a>

            <div class="header-top-cont">
                <div class="header-adr">
                    <!-- г. Ростов-на-Дону, <br>
                    пер. Крепостной, 97/34 -->
                    <?php echo esc_html($settings_adr); ?>
                </div>

                <a href="tel:<?php echo preg_replace('/\D+/', '', $settings_tel1); ?>" class="header-tel">
                    <?php echo esc_html($settings_tel1); ?>
                </a>

                <div class="header-soc">
                    <a href="<?php echo esc_html($settings_tg); ?>">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/header/tg.svg' ); ?>" alt="">
                    </a>
                    <a href="<?php echo esc_html($settings_wa); ?>">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/header/wa.svg' ); ?>" alt="">
                    </a>
                    <a href="<?php echo esc_html($settings_max); ?>">
                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/header/max.svg' ); ?>" alt="">
                    </a>
                </div>
            </div>

            <button class="header-top-btn" type="button"></button>
        </div>

        <div class="header-bot">
            <div class="header-bot-mob">
                <a href="<?php echo esc_url( home_url('/') ); ?>" class="header-bot-mob-logo">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/header/logo_menu.svg' ); ?>" alt="">
                </a>

                <div class="header-bot-mob-add">
                    <a href="tel:<?php echo preg_replace('/\D+/', '', $settings_tel1); ?>" class="header-bot-mob-add-tel">
                        +<?php echo preg_replace('/\D+/', '', $settings_tel1); ?>
                    </a>
                    <a href="tel:<?php echo preg_replace('/\D+/', '', $settings_tel2); ?>" class="header-bot-mob-add-tel">
                        +<?php echo preg_replace('/\D+/', '', $settings_tel2); ?>
                    </a>

                    <div class="header-bot-mob-add-soc">
                        Напишите нам:
                        <div class="header-bot-mob-add-soc-row">
                            <a href="<?php echo esc_html($settings_tg); ?>">
                                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/header/tg.svg' ); ?>" alt="">
                            </a>
                            <a href="<?php echo esc_html($settings_wa); ?>">
                                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/header/wa.svg' ); ?>" alt="">
                            </a>
                            <a href="<?php echo esc_html($settings_max); ?>">
                                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/header/max.svg' ); ?>" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- <nav>
                <a href="<?php echo esc_url( home_url('/o-klinike/') ); ?>" class="header-link">
                    О клинике
                </a>

                <div class="header-drop">
                    <button class="header-drop-btn" type="button">
                        Услуги
                    </button>

                    <div class="header-drop-menu">
                        <ul>
                            <li>
                                <a href="<?php echo esc_url( home_url('/uslugi/priem/') ); ?>">
                                    Прием и консультация <br> ветеринарного врача
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo esc_url( home_url('/uslugi/dermatologiya/') ); ?>">
                                    Дерматология
                                </a>
                            </li>

                            <li class="header-drop-menu-drop">
                                <button type="button">Хирургия</button>
                                <ul>
                                    <li>
                                        <a href="<?php echo esc_url( home_url('/uslugi/hirurgiya/sterilizaciya/') ); ?>">
                                            Стерилизация
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo esc_url( home_url('/uslugi/hirurgiya/kastraciya/') ); ?>">
                                            Кастрация
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo esc_url( home_url('/uslugi/hirurgiya/plasticheskie-operacii/') ); ?>">
                                            Пластические операции
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?php echo esc_url( home_url('/uslugi/hirurgiya/korrekciya-bcs/') ); ?>">
                                            Коррекция брахицефалического синдрома (БЦС)
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <li>
                                <a href="<?php echo esc_url( home_url('/uslugi/stomatologiya/') ); ?>">
                                    Стоматология
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo esc_url( home_url('/uslugi/oftalmologiya/') ); ?>">
                                    Офтальмология
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo esc_url( home_url('/uslugi/kardiologiya/') ); ?>">
                                    Кардиология
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo esc_url( home_url('/uslugi/gastroenterologiya/') ); ?>">
                                    Гастроэнтерология
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <a href="<?php echo esc_url( home_url('/baza-znaniy/') ); ?>" class="header-link">
                    База знаний
                </a>
                <a href="<?php echo esc_url( home_url('/prices/') ); ?>" class="header-link">
                    Цены
                </a>
                <a href="<?php echo esc_url( home_url('/akcii/') ); ?>" class="header-link">
                    Акции и скидки
                </a>
                <a href="<?php echo esc_url( home_url('/kontakty/') ); ?>" class="header-link">
                    Контакты
                </a>
            </nav> -->

            <nav>
                <?php
                wp_nav_menu([
                    'theme_location' => 'header_menu',
                    'container'      => false,
                    'fallback_cb'    => false,
                    'items_wrap'     => '%3$s',
                    'walker'         => new Header_Nav_Walker(),
                    'depth'          => 4,
                ]);
                ?>
            </nav>
            <form class="header-bot-search" role="search" method="get" action="<?php echo esc_url( home_url('/search') ); ?>">
                <input type="text" name="s" placeholder="Найти на сайте" value="<?php echo esc_attr( get_search_query() ); ?>">
                <input type="submit" value="">
            </form>
        </div>
    </div>
</header>
<?php wp_simple_breadcrumbs(); ?>