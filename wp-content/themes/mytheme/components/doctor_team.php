<?php
$team_post = get_posts([
    'post_type'      => 'team',
    'posts_per_page' => 1,
    'post_status'    => 'publish',
]);

$team_id  = !empty($team_post) ? (int) $team_post[0]->ID : 0;
$team_pic = $team_id ? (string) get_field('team_pic', $team_id) : '';
?>

<div class="doctor-join">
    <div class="container">
        <div class="doctor-join-cont">
            <div class="doctor-join-pic">
                <img src="<?php echo esc_url($team_pic); ?>" alt="">
            </div>

            <a href="<?php echo get_permalink( get_page_by_path('vacancy') ); ?>" class="doctor-join-title">
                <?php
                if (!empty($team_post)) {
                    echo esc_html($team_post[0]->post_title);
                }
                ?>
            </a>

            <div class="doctor-join-text">
                <p>
                    <?php echo wp_kses_post($team_post[0]->post_content);?>
                </p>
            </div>
            <button class="main-services-more" data-popup-open="vac">
                вакансии клиники альветея
            </button>
        </div>
    </div>
</div>
