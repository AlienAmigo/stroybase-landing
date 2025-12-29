<?php
$css_modifier_theme = '';
if ($post->post_type === 'video') {
    $css_modifier_theme = '--video';
} else if (!empty(get_field('post-bg-theme'))) {
    $css_modifier_theme = '--' . get_field('post-bg-theme');
}
?>
<div class="search-result">
    <a href="<?php the_permalink(); ?>" class="search-result__link">
        <?php if (get_field('post-list-icon')) { ?>
            <span class="search-result__img-wrap --icon <?php echo $css_modifier_theme; ?>">
                    <img src="<?php echo get_field('post-list-icon')['sizes']['post-list-icon']; ?>"
                         class="search-result__img" alt="<?php echo htmlspecialchars(get_the_title()); ?>"
                         loading="lazy">
                </span>
        <?php } else if (get_the_post_thumbnail_url()) { ?>
            <span class="search-result__img-wrap <?php echo $css_modifier_theme; ?>">
                     <img src="<?php echo get_the_post_thumbnail_url(null, 'post-list-thumb'); ?>"
                          class="search-result__img" alt="<?php echo htmlspecialchars(get_the_title()); ?>"
                          loading="lazy">
                  </span>
        <?php } else { ?>
            <div class="search-result__img-wrap <?php echo $css_modifier_theme; ?>"></div>
        <?php } ?>
    </a>

    <div class="search-result__content">
        <div class="search-result__date">
            <span class="icon --date-small"><?php echo get_the_date('d F Y'); ?></span>
        </div>

        <h3 class="search-result__name">
            <a href="<?php the_permalink(); ?>"><?php echo typo(get_the_title()); ?></a>
        </h3>

        <?php if (get_field('post-list-desc')) { ?>
            <div class="search-result__desc">
                <?php echo typo(get_field('post-list-desc')); ?>
            </div>
        <?php } ?>

        <div class="search-result__more">
            <a href="<?php the_permalink(); ?>" class="btn --light">
                <span class="btn__inner --light">Подробнее</span>
            </a>
        </div>
    </div>
</div>