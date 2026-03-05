<?php
$why_title = (string) carbon_get_post_meta(get_the_ID(), 'why_title');
$why_items = carbon_get_post_meta(get_the_ID(), 'why_items'); // complex

if (!$why_title) {
    $why_title = 'Почему выбирают нашу <span>команду</span>';
}
?>

<?php if (!empty($why_items) && is_array($why_items)) : ?>
    <div class="doctor-why slider">
        <div class="container">
            <div class="main-top">
                <div class="main-top-title"><?php echo wp_kses_post($why_title); ?></div>
            </div>

            <div class="doctor-why-row">
                <?php foreach ($why_items as $it) :
                    $t = (string) ($it['title'] ?? '');
                    $x = (string) ($it['text'] ?? '');
                    if (!$t && !$x) { continue; }
                ?>
                    <div class="doctor-why-item">
                        <?php if ($t) : ?>
                            <span><?php echo wp_kses_post($t); ?></span>
                        <?php endif; ?>

                        <?php echo esc_html($x); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
