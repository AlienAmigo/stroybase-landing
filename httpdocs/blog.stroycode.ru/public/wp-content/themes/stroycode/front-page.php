<?php
/**
 * Главная страница
 */

get_header();
?>
<?php
// slider
$wp_query = new WP_Query(array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'posts_per_page' => 6,
));
?>

<?php if ($wp_query->have_posts()) { ?>
    <div class="slider-home">
        <div class="swiper">
            <div class="swiper-wrapper">
                <?php while ($wp_query->have_posts()) {
                    $wp_query->the_post();

                    get_template_part(
                        'template-parts/post/post',
                        'slider-home'
                    );
                } ?>
            </div>

            <div class="slider-home__pagination">
                <div class="swiper-pagination"></div>
            </div>

            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>
<?php } ?>

<?php wp_reset_query(); ?>

<?php
// Рубрика - Новости
$posts_per_page = 12;

// 6 last posts
$wp_query = new WP_Query(array(
	'post_type' => 'post',
	'post_status' => 'publish',
	'posts_per_page' => $posts_per_page,
	'paged' => 1,
));
?>

    <h2 class="mt-4">Последние статьи</h2>

<?php if ($wp_query->have_posts()) { ?>
    <div class="articles">
        <?php while ($wp_query->have_posts()) { ?>

            <?php $wp_query->the_post(); ?>

            <?php get_template_part(
                'template-parts/post/post',
                'default'
            ); ?>
        <?php } ?>
    </div>
<?php } ?>

<?php wp_reset_query(); ?>

<?php get_footer();