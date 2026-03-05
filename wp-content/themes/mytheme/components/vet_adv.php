<?php
$adv_title  = carbon_get_post_meta(get_the_ID(), 'vet_adv_title');
$adv_list   = carbon_get_post_meta(get_the_ID(), 'vet_adv_list');
$adv_blocks = carbon_get_post_meta(get_the_ID(), 'vet_adv_blocks');
?>

<div class="vet-adv">
    <div class="container">

        <div class="main-top">
            <?php if ($adv_title) : ?>
                <div class="main-top-title"><?php echo wp_kses_post(nl2br($adv_title)); ?></div>
            <?php endif; ?>
        </div>

        <div class="vet-adv-cont">

            <?php if (!empty($adv_list)) : ?>
                <ul>
                    <?php foreach ($adv_list as $item) : ?>
                        <li>
                            <?php echo esc_html($item['vet_adv_list_text']); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if (!empty($adv_blocks)) : ?>
                <div class="vet-adv-cont-row">
                    <?php foreach ($adv_blocks as $block) : ?>
                        <div>
                            <?php echo wp_kses_post(nl2br($block['vet_adv_blocks_text'])); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
