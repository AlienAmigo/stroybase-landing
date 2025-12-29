<?php
/**
 * Шаблона для вывода страниц
 */

get_header(); ?>
    <div class="page-head">
        <div class="page-head__content">
            <?php if (function_exists('bcn_display')) { ?>
                <div class="breadcrumbs" itemscope itemtype="https://schema.org/BreadcrumbList">
                    <?php bcn_display(); ?>
                </div>
            <?php } ?>

            <h1 class="page-head__title">
                <?php echo typo(get_the_title()); ?>
            </h1>

            <?php if (!empty(get_field('page-head-desc'))) { ?>
                <div class="page-head__desc">
                    <?php echo typo(get_field('page-head-desc')); ?>
                </div>
            <?php } ?>
        </div>

        <?php if (!empty(get_the_post_thumbnail_url())) { ?>
            <div class="page-head__img">
                <img src="<?php echo get_the_post_thumbnail_url(null, 'post-list-icon'); ?>"
                     alt="<?php echo htmlspecialchars(get_the_title()); ?>" loading="lazy">
            </div>
        <?php } ?>
    </div>

    <div class="page-body">
        <div class="article content-styles">
            <?php the_content(); ?>
        </div>
    </div>
<?php get_footer();