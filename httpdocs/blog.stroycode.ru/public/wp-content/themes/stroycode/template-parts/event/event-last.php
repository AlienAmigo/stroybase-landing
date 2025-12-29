<div class="event-last">
    <div class="event-last__content">
        <?php if (get_field('event-type')) { ?>
            <div class="event-last__type">
                <span class="tag --mid --white"><?php echo get_field('event-type')['label']; ?></span>
            </div>
        <?php } ?>

        <h2 class="event-last__title h1">
            <a href="<?php the_permalink(); ?>" class="event-last__link">
                <?php echo typo(get_the_title()); ?>
            </a>
        </h2>

        <?php if (!empty(get_field('event-list-desc'))) { ?>
            <div class="event-last__desc">
                <?php echo typo(get_field('event-list-desc')); ?>
            </div>
        <?php } ?>

        <div class="event-last__info">
            <div class="event-last__date">
                <span class="icon --date">
                    <?php if (!empty(get_field('event-date'))) { ?>
                        <?php echo get_field('event-date'); ?>
                    <?php } else if (get_field('event-date-temp')) { ?>
                        <?php echo get_field('event-date-temp'); ?>
                    <?php } else { ?>
                        Скоро
                    <?php } ?>
                </span>
            </div>

            <?php if (!empty(get_field('event-duration'))) { ?>
                <div class="event-last__duration">
                    <span class="icon --time"><?php echo get_field('event-duration'); ?></span>
                </div>
            <?php } ?>
        </div>

        <div class="event-last__foot">
            <a href="<?php the_permalink(); ?>" class="event-last__button btn --mid --dark">
                <span class="btn__inner --dark">Подробнее</span>
            </a>

            <?php if (!empty(get_field('event-cost'))) { ?>
                <div class="event-last__cost">
                    <?php echo get_field('event-cost'); ?>
                </div>
            <?php } ?>
        </div>
    </div>

    <?php if (get_the_post_thumbnail_url()) { ?>
        <a href="<?php the_permalink(); ?>" class="event-last__img">
            <img src="<?php echo get_the_post_thumbnail_url(null, 'post-list-icon'); ?>"
                 alt="<?php echo htmlspecialchars(get_the_title()); ?>" loading="lazy">
        </a>
    <?php } ?>
</div>
