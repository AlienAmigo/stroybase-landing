<?php
$css_modifier_theme = '';
if (!empty(get_field('post-bg-theme'))) {
    $css_modifier_theme = '--' . get_field('post-bg-theme');
}

$css_modifier_width = '';
if (isset($args['width'])) {
    $css_modifier_width = '--' . $args['width'];
}
?>
<div class="articles__item <?php echo $css_modifier_width; ?>">
    <div class="article-item <?php echo $css_modifier_theme ?>">
        <?php if (get_field('post-list-icon')) { ?>
            <a href="<?php the_permalink(); ?>" class="article-item__link --icon">
                <img src="<?php echo get_field('post-list-icon')['sizes']['post-list-icon']; ?>"
                     class="article-item__img --icon <?php echo $css_modifier_width; ?>"
                     alt="<?php echo htmlspecialchars(get_the_title()); ?>" loading="lazy">
            </a>
        <?php } else if (get_the_post_thumbnail_url()) { ?>
            <a href="<?php the_permalink(); ?>" class="article-item__link">
                <img src="<?php echo get_the_post_thumbnail_url(null, 'post-list-thumb'); ?>"
                     class="article-item__img <?php echo $css_modifier_width; ?>"
                     alt="<?php echo htmlspecialchars(get_the_title()); ?>" loading="lazy">
            </a>
        <?php } else { ?>
            <a href="<?php the_permalink(); ?>" class="article-item__link">
                <div class="article-item__img <?php echo $css_modifier_width; ?>"></div>
            </a>
        <?php } ?>

        <div class="article-item__content <?php if ($css_modifier_theme != '') { ?>article-item__content--no-border<?php } ?>">
            <div class="article-item__date">
                <span class="icon --date-small"><?php echo get_the_date('d F Y'); ?></span>
            </div>

            <h3 class="article-item__name">
                <a href="<?php the_permalink(); ?>"><?php echo typo(get_the_title()); ?></a>
            </h3>

            <?php if (get_field('post-list-desc')) { ?>
                <div class="article-item__desc">
                    <?php echo typo(get_field('post-list-desc')); ?>
                </div>
            <?php } ?>

            <div class="article-item__more">
                <a href="<?php the_permalink(); ?>" class="btn --dark">
                    <span class="btn__inner --dark">Подробнее</span>
                </a>
            </div>
        </div>
    </div>
</div>