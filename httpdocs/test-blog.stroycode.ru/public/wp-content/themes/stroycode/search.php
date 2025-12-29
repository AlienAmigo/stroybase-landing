<?php
/**
 * Резултаты поиска
 */
get_header();

?>
    <div class="page-head">
        <div class="page-head__content">
            <?php if (function_exists('bcn_display')) { ?>
                <div class="breadcrumbs" itemscope itemtype="https://schema.org/BreadcrumbList">
                    <?php bcn_display(); ?>
                </div>
            <?php } ?>

            <h1 class="page-head__title">
                Результаты поиска
            </h1>

            <?php if (!empty(get_field('page-head-desc'))) { ?>
                <div class="page-head__desc">
                    <?php echo typo(get_field('page-head-desc')); ?>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="page-body">
        <div class="">
            <?php echo get_search_form(array(
                'echo' => true,
                'aria_label' => 'search-form'
            )); ?>

            <?php
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

            $wp_query = new WP_Query(array(
                'post_type' => array('post', 'video', 'blog'),
                'post_status' => 'publish',
                's' => get_search_query(),
                'orderby' => 'date',
                'order' => 'DESC',
                'posts_per_page' => 6,
                'paged' => $paged,
                'page' => $paged,
            )); ?>

            <?php if ($wp_query->have_posts()) { ?>
                <div class="search-results">
                    <?php while ($wp_query->have_posts()) {
                        $wp_query->the_post();

                        get_template_part(
                            'template-parts/search/search',
                            'default'
                        );
                    } ?>

                    <?php
                    $args = [
                        'show_all' => False,
                        'end_size' => 1,
                        'mid_size' => 1,
                        'prev_next' => True,
                        'prev_text' => "",
                        'next_text' => "",
                        'type' => 'plain',
                        'add_args' => false,
                        'add_fragment' => ''
                    ]; ?>
                </div>

                <div class="pagination">
                    <?php echo paginate_links($args); ?>
                </div>

                <?php wp_reset_query(); ?>
            <?php } ?>
        </div>
    </div>
<?php get_footer();