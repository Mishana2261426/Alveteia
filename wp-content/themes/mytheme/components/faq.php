<?php
$post_id  = (int) get_queried_object_id();
$faq_cont = carbon_get_post_meta($post_id, 'service_faq');

if (empty($faq_cont) || !is_array($faq_cont)) {
    return;
}
?>

<div class="service-faq">
    <div class="container">
        <div class="main-top">
            <div class="main-top-title bl">F.A.Q.</div>
        </div>

        <div class="service-faq-cont">

            <?php foreach ($faq_cont as $row) :
                $q_pic    = (int) ($row['q_avatar'] ?? 0);
                $question = (string) ($row['question'] ?? '');

                $a_pic  = (int) ($row['a_avatar'] ?? 0);
                $answer = (string) ($row['answer'] ?? '');

                if (!$question && !$answer) {
                    continue;
                }
            ?>

                <div class="service-faq-block">

                    <div class="service-faq-item">
                        <?php if ($q_pic) : ?>
                            <div class="service-faq-item-pic">
                                <?php echo wp_get_attachment_image($q_pic, 'thumbnail'); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($question) : ?>
                            <div class="service-faq-item-text">
                                <?php echo esc_html($question); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="service-faq-item">
                        <?php if ($a_pic) : ?>
                            <div class="service-faq-item-pic">
                                <?php echo wp_get_attachment_image($a_pic, 'thumbnail'); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($answer) : ?>
                            <div class="service-faq-item-text">
                                <?php echo wp_kses_post($answer); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>
    </div>
</div>
