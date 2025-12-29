<div class="video-list__item">
    <a href="<?php the_permalink(); ?>" class="video-item">
        <?php if (get_the_post_thumbnail_url()) { ?>
            <img src="<?php echo get_the_post_thumbnail_url(null, 'post-list-thumb'); ?>"
                 class="video-item__img"
                 alt="<?php echo htmlspecialchars(get_the_title()); ?>" loading="lazy">
        <?php } ?>
    </a>
</div>