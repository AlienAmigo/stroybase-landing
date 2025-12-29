<?php
/**
 * Шаблон вывода списка записей блога
 */

get_header(); ?>
<?php if (function_exists('bcn_display')) { ?>
    <div class="breadcrumbs" itemscope itemtype="https://schema.org/BreadcrumbList">
        <?php bcn_display(); ?>
    </div>
<?php } ?>

<?php
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

$wp_query = new WP_Query(array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'posts_per_page' => 12,
    'paged' => $paged,
    'page' => $paged,
));
?>

    <h1>
        Все потоки
        <?php if (function_exists('aioSeoGetPageSuffix')) { ?>
            <?php echo aioSeoGetPageSuffix($paged); ?>
        <?php } ?>
    </h1>

<?php if ($wp_query->have_posts()) { ?>
    <div class="articles">
        <?php while ($wp_query->have_posts()) {
            $wp_query->the_post();

            get_template_part(
                'template-parts/post/post',
                'default'
            );
        } ?>
    </div>

    <?php if (function_exists('custom_pagination')) : ?>
        <?php custom_pagination($wp_query->max_num_pages, $paged); ?>
    <?php endif; ?>
<?php } ?>
<?php get_footer();