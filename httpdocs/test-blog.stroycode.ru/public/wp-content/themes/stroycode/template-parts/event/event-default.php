<div class="events-list__item">
    <div class="event-item">
        <div class="event-item__head">
            <div class="event-item__date">
                <span class="icon --date-small">
                    <?php if (get_field('event-date')) { ?>
                        <?php echo get_field('event-date'); ?>
                    <?php } else if (get_field('event-date-temp')) { ?>
                        <?php echo get_field('event-date-temp'); ?>
                    <?php } else { ?>
                        Скоро
                    <?php } ?>
                </span>
            </div>

            <?php if (get_field('event-duration')) { ?>
                <div class="event-item__duration">
                    <span class="icon --time-small"><?php echo get_field('event-duration'); ?></span>
                </div>
            <?php } ?>

            <?php if (!empty(get_field('event-type'))) { ?>
                <div class="event-item__type">
                    <span class="tag --small --blue-light"><?php echo get_field('event-type')['label']; ?></span>
                </div>
            <?php } ?>
        </div>

        <div class="event-item__body">
            <div class="event-item__content">
                <h3 class="event-item__title">
                    <a href="<?php the_permalink(); ?>" class="event-item__link">
                        <?php echo typo(get_the_title()); ?>
                    </a>
                </h3>

                <?php if (!empty(get_field('event-list-desc'))) { ?>
                    <div class="event-item__desc">
                        <?php echo typo(get_field('event-list-desc')); ?>
                    </div>
                <?php } ?>

                <div class="event-item__foot">
                    <a href="<?php the_permalink(); ?>" class="event-item__button btn --dark">
                        <span class="btn__inner --dark">Подробнее</span>
                    </a>

                    <?php if (!empty(get_field('event-cost'))) { ?>
                        <div class="event-item__cost">
                            <?php echo get_field('event-cost'); ?>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <?php if (get_the_post_thumbnail_url()) { ?>
                <a href="<?php the_permalink(); ?>" class="event-item__img">
                    <img src="<?php echo get_the_post_thumbnail_url(null, 'post-list-icon'); ?>"
                         alt="<?php echo htmlspecialchars(get_the_title()); ?>" loading="lazy">
                </a>
            <?php } ?>
        </div>
    </div>
</div>