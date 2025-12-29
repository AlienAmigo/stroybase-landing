<div class="faq-list__item">
    <div class="faq-item">
        <a href="<?php the_permalink(); ?>" class="faq-item__content">
            <div class="faq-item__title">
                <?php echo typo(get_the_title()); ?>
            </div>

            <div class="faq-item__desc">
                <?php the_excerpt(); ?>
            </div>
        </a>

        <?php
        $terms = get_the_terms(null, 'faq_tag');

        if (is_array($terms)) { ?>
            <div class="faq-item__tags">
                <?php foreach ($terms as $term) { ?>
                    <div class="faq-item__tag">
                        <a href="/faq/?faq_tag=<?php echo $term->slug; ?>"
                           class="tag --small --blue" <?php echo isset($args['target']) ? 'target="' . $args['target'] . '"' : '' ?>>
                            <?php echo $term->name; ?>
                        </a>
                    </div>
                <?php } ?>
            </div>
        <?php }; ?>
    </div>
</div>
