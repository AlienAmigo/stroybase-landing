<?php
$css_modifier = '';
$button_css_modifier = '--dark';
$bg = get_the_post_thumbnail_url( null, 'post-detail-main' );
if (!empty($bg)) {
    if (!empty(get_field('post-home-slider-theme'))) {
        $css_modifier = '--' . get_field('post-home-slider-theme');
    } else {
        $css_modifier = '--bg';
        $button_css_modifier = '--dark';
    }
}
?>

<div class="swiper-slide">
    <div class="slider-home-item <?php echo $css_modifier; ?>">
        <div class="slider-home-item__content <?php echo $css_modifier; ?>">
            <div class="slider-home-item__cat">
                <div class="tag --mid --white"><?php echo get_the_category()[0]->name; ?></div>
            </div>

            <h2 class="slider-home-item__head h1">
                <a href="<?php the_permalink(); ?>"><?php echo typo(get_the_title()); ?></a>
            </h2>

            <?php if (get_field('post-list-desc')) { ?>
                <div class="slider-home-item__desc">
                    <?php echo typo(get_field('post-list-desc')); ?>
                </div>
            <?php } ?>

            <div class="slider-home-item__button">
                <a href="<?php the_permalink(); ?>"
                   class="btn --mid <?php echo $button_css_modifier; ?>"><span class="btn__inner <?php echo $button_css_modifier; ?>">Подробнее</span></a>
            </div>
        </div>

        <?php if (!empty($bg)): ?>
            <a href="<?php the_permalink(); ?>"
               class="slider-home-item__img slider-home-item__img <?php echo $css_modifier; ?>"
               style="background-image: url('<?php echo $bg; ?>')">
            </a>
        <?php endif; ?>
    </div>
</div>