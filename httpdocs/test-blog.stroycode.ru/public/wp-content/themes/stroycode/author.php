<?php
/**
 * Шаблон страницы Автора
 */
get_header();
?>
<?php
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$authorID = get_query_var('author');
$authorName = get_the_author_meta('display_name');
$authorProf = get_field('author-position', 'user_' . $authorID);
$authorPhoto = get_field('author-photo', 'user_' . $authorID);
$all_author_posts = array();

// получаем все посты текущего
$wp_query_author = get_posts(array(
    'post_type' => array('post', 'blog'),
    'post_status' => 'publish',
    'author__in' => [$authorID],
    'posts_per_page' => -1,
));

if (count($wp_query_author) > 0) {
    foreach ($wp_query_author as $current_post) {
        $all_author_posts[] = $current_post->ID;
    }
}

// получаем все посты в соавторстве
$wp_query_coauthor = get_posts(array(
    'post_type' => array('post', 'blog'),
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'meta_query' => array(
        'relation' => 'AND',
        array(
            'key' => 'post-add-author',
            'compare' => 'EXISTS',
        ),
        array(
            'key' => 'post-add-author',
            'value' => '"' . $authorID . '"',
            'compare' => 'LIKE'
        )
    )
));

if (count($wp_query_coauthor) > 0) {
    foreach ($wp_query_coauthor as $current_post) {
        $all_author_posts[] = $current_post->ID;
    }
}

if (count($all_author_posts) > 0) {
    $wp_query = new WP_Query(array(
        'post_type' => array('post', 'blog'),
        'posts_per_page' => 12,
        'paged' => $paged,
        'page' => $paged,
        'post__in' => $all_author_posts
    ));
}
?>
    <div class="page-head">
        <div class="page-head__content">
            <?php if (function_exists('bcn_display')) { ?>
                <div class="breadcrumbs" itemscope itemtype="https://schema.org/BreadcrumbList">
                    <?php bcn_display(); ?>
                </div>
            <?php } ?>

            <h1 class="page-head__title">
                <?php echo $authorName; ?>
            </h1>


            <div class="page-head__desc">
                <p>
                    <?php if (!empty($authorPhoto['sizes']['post-list-icon'])) { ?>
                        <?php echo $authorProf; ?> <br>
                    <?php } ?>
                    <?php if (count($all_author_posts) > 0) { ?>
                        <?php if ($wp_query->have_posts() && isset($wp_query->found_posts)) { ?>
                            <?php $posts_count_declension = new Declension('статья', 'статьи', 'статей'); ?>
                            <?php echo $wp_query->found_posts; ?>
                            <?php echo $posts_count_declension->get($wp_query->found_posts); ?>
                            на сайте
                        <?php } ?>
                    <?php } ?>
                </p>
            </div>
        </div>
        <?php if (!empty($authorPhoto['sizes']['post-list-icon'])) { ?>
            <div class="page-head__img --author">
                <img src="<?php echo $authorPhoto['sizes']['post-list-icon']; ?>"
                     alt="<?php echo $authorName; ?>" class="author-img" loading="lazy">
            </div>
        <?php } ?>
    </div>

    <div class="page-body">
        <?php if (count($all_author_posts) > 0) { ?>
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
        <?php } ?>
    </div>
<?php get_footer();
