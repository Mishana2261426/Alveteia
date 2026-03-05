<div class="main-doctor">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title">
                Наши <span>врачи</span>
            </div>
            <a href="<?php echo esc_url( get_permalink( get_page_by_path('doctors') ) ); ?>">
                больше о врачах
            </a>
        </div>

        <div class="main-doctor-slider slider slider_f">
            <?php
            $post_id   = get_the_ID();
            $post_type = get_post_type($post_id);

            $doctor_ids = [];

            /* =========================================================
             * SERVICE → связанные DOCTOR (doctor_rel + service_rel) + дедуп
             * ========================================================= */
            if ($post_type === 'service') {

                $service_id = (int) get_queried_object_id();

                // 1) Обратная связь: doctor_rel (ACF у doctor) содержит текущую услугу
                $q = new WP_Query([
                    'post_type'      => 'doctor',
                    'post_status'    => 'publish',
                    'posts_per_page' => -1,
                    'fields'         => 'ids',
                    'meta_query'     => [
                        'relation' => 'AND',
                        [
                            'key'     => 'doctor_show',
                            'value'   => '1',
                            'compare' => '='
                        ],
                        [
                            'key'     => 'doctor_rel',
                            'value'   => '"' . $service_id . '"',
                            'compare' => 'LIKE',
                        ],
                    ],
                ]);

                $ids_from_doctor_rel = !empty($q->posts) ? array_map('intval', $q->posts) : [];
                wp_reset_postdata();

                // 2) Прямая связь: service_rel (ACF у service -> doctor)
                $service_rel = get_field('service_rel', $service_id);
                if (!empty($service_rel) && !is_array($service_rel)) {
                    $service_rel = [$service_rel];
                }

                $ids_from_service_rel = [];
                if (!empty($service_rel) && is_array($service_rel)) {
                    foreach ($service_rel as $item) {
                        if (is_object($item) && !empty($item->ID)) {
                            $ids_from_service_rel[] = (int) $item->ID;
                        } elseif (is_numeric($item)) {
                            $ids_from_service_rel[] = (int) $item;
                        } elseif (is_array($item) && !empty($item['ID'])) {
                            $ids_from_service_rel[] = (int) $item['ID'];
                        }
                    }
                }

                // 3) Объединяем + дедуп
                $doctor_ids = array_values(array_unique(array_filter(array_merge(
                    $ids_from_doctor_rel,
                    $ids_from_service_rel
                ))));

                // 4) Защита: только doctor + publish + doctor_show=1
                $doctor_ids = array_values(array_filter($doctor_ids, function ($did) {
                    if (get_post_type($did) !== 'doctor') return false;
                    if (get_post_status($did) !== 'publish') return false;
                    $show = get_post_meta($did, 'doctor_show', true);
                    return ($show === '1');
                }));
            }

            /* =========================================================
             * WP_Query: либо связанные (на service), либо как раньше (все doctor_show=1)
             * ========================================================= */
            $args = [
                'post_type'      => 'doctor',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
                'meta_query'     => [
                    [
                        'key'     => 'doctor_show',
                        'value'   => '1',
                        'compare' => '='
                    ]
                ],
            ];

            if ($post_type === 'service') {
                if (!empty($doctor_ids)) {
                    $args['post__in'] = $doctor_ids;
                    $args['orderby']  = 'post__in'; // сохранить порядок
                } else {
                    // На услуге нет связанных врачей — не выводим ничего
                    // (если хочешь fallback на "всех", удали две строки ниже)
                    $args['post__in'] = [0];
                }
            }

            $doctors = new WP_Query($args);

            if ($doctors->have_posts()) :
                while ($doctors->have_posts()) : $doctors->the_post();

                    $name = get_the_title();
                    $spec = get_field('doctor_spec');
                    $pic  = get_field('doctor_pic');

                    $pic_url = '';
                    $pic_alt = '';

                    if (is_array($pic)) {
                        $pic_url = $pic['url'] ?? '';
                        $pic_alt = $pic['alt'] ?? '';
                    } elseif (is_numeric($pic)) {
                        $pic_url = wp_get_attachment_image_url((int)$pic, 'full');
                        $pic_alt = get_post_meta((int)$pic, '_wp_attachment_image_alt', true);
                    } elseif (is_string($pic)) {
                        $pic_url = $pic;
                    }
            ?>
                    <div class="main-doctor-item">
                        <a href="<?php the_permalink(); ?>" class="main-doctor-item-pic">
                            <?php if ($pic_url) : ?>
                                <img src="<?php echo esc_url($pic_url); ?>"
                                     alt="<?php echo esc_attr($pic_alt ?: $name); ?>">
                            <?php else : ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/img/main-doctor/pic.png" alt="">
                            <?php endif; ?>
                        </a>

                        <div class="main-doctor-item-name">
                            <?php echo esc_html($name); ?>
                        </div>

                        <div class="main-doctor-item-pos">
                            <?php echo esc_html($spec); ?>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="main-btn-arrow">
                            подробнее
                        </a>

                        <?php
                        $doctor_id   = get_the_ID();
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
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</div>