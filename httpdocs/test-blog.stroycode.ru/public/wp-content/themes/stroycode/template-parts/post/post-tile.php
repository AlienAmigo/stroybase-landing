<?php
$css_modifier_theme = '';
if (!empty(get_field('post-bg-theme'))) {
    $css_modifier_theme = '--' . get_field('post-bg-theme');
}

$css_wide_class = '';
//if (!is_null(get_field('post-list-tile-width')) && get_field('post-list-tile-width') != 'N') {
//    $css_wide_class = '--' . get_field('post-list-tile-width');
//}
if (!empty($args['width'])) {
    $css_wide_class = '--' . $args['width'];
}
?>
<div class="articles-tiles__item <?php echo $css_wide_class; ?>">
    <a href="<?php the_permalink(); ?>"
       class="article-item-tile <?php echo $css_modifier_theme; ?> <?php if (get_field('post-list-icon')) echo '--icon'; ?>">
        <?php if (get_field('post-list-icon')) { ?>
            <div class="article-item-tile__icon">
                <img src="<?php echo get_field('post-list-icon')['sizes']['post-list-icon']; ?>"
                     alt="<?php echo htmlspecialchars(get_the_title()); ?>" loading="lazy">
            </div>
        <?php } else if (get_the_post_thumbnail_url()) { ?>
            <div class="article-item-tile__img">
                <img src="<?php echo get_the_post_thumbnail_url(null, 'post-list-thumb'); ?>"
                     alt="<?php echo get_the_title(); ?>">
            </div>
        <?php } ?>

        <div class="article-item-tile__content">
            <div class="article-item-tile__date">
                <span class="icon <?php echo empty($css_modifier_theme) ? '--date-small-white' : '--date-small'; ?>"><?php echo get_the_date('d F Y'); ?></span>
            </div>

            <h3 class="article-item-tile__name <?php echo $css_wide_class; ?> <?php if (!empty($css_modifier_theme)) echo '--dark'; ?>"><?php echo get_the_title(); ?></h3>

            <?php if (get_field('post-list-desc')) { ?>
                <div class="article-item-tile__desc <?php if (!empty($css_modifier_theme)) echo '--dark'; ?>">
                    <?php echo typo(get_field('post-list-desc')); ?>
                </div>
            <?php } ?>
        </div>
    </a>
</div>