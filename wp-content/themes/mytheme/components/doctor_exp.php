<?php
$vac = $args['vac'] ?? false;
$exp_title = (string) carbon_get_post_meta(get_the_ID(), 'exp_title');
$exp_items = carbon_get_post_meta(get_the_ID(), 'exp_items');

?>

<?php if (!empty($exp_items) && is_array($exp_items)) : ?>
    <div class="doctor-exp <?php echo $vac ? 'doctor-exp_vac' : ''; ?>">
        <div class="container">
            <div class="main-top">
                <div class="main-top-title"><?php echo wp_kses_post($exp_title); ?></div>
            </div>

            <div class="doctor-exp-row">
                <?php foreach ($exp_items as $i => $it) :
                    $t = (string) ($it['title'] ?? '');
                    $x = (string) ($it['text'] ?? '');
                    if (!$t && !$x) { continue; }
                    $active = ($i === 0) ? ' active' : '';
                ?>
                    <div class="doctor-exp-item<?php echo $active; ?>">
                        <div class="doctor-exp-item-top">
                            <?php echo esc_html($t); ?>
                            <span></span>
                        </div>
                        <div class="doctor-exp-item-text">
                            <?php echo wp_kses_post($x); ?>
                            <?php if ($vac) : ?>
                                <a href="#"
                                class="service-price-cont-a-btn js-vac-open"
                                data-popup-open="vac"
                                data-vacancy="<?php echo esc_attr($t); ?>">
                                    <span></span>
                                    откликнуться
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
<?php endif; ?>
