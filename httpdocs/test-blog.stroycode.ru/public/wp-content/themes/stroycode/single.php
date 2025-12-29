<?php
/**
 * Шаблон для вывода записи
 */

get_header();
?>
<?php if ( function_exists( 'bcn_display' ) ) { ?>
    <div class="breadcrumbs breadcrumbs_head" itemscope itemtype="https://schema.org/BreadcrumbList">
		<?php bcn_display(); ?>
    </div>
<?php } ?>

    <h1 itemprop="headline"><?php echo typo( get_the_title() ); ?></h1>

<?php if ( get_the_post_thumbnail_url() ) { ?>
    <div class="article-img">
        <img src="<?php echo get_the_post_thumbnail_url( null, 'post-detail-main' ); ?>"
             alt="<?php echo htmlspecialchars( get_the_title() ); ?>" class="article-img__img">
    </div>
<?php } ?>

    <div class="article">
		<?php $arAuthors[] = $post->post_author;

		if ( is_array( get_field( 'post-add-author' ) ) ) {
			$arAuthors = array_merge( $arAuthors, get_field( 'post-add-author' ) );
		}
		?>
        <div class="article__info">
			<?php
			foreach ( $arAuthors as $authorID ) {
				$authorPhoto = get_field( 'author-photo', 'user_' . $authorID );
				$authorProf  = get_field( 'author-position', 'user_' . $authorID );
				?>

				<?php if ( $authorID != 1 && $authorID != 6 ) { ?>
                    <div class="article__author">
                        <div class="article__author-photo">
                            <a href="/author/<?php the_author_meta( 'user_login', $authorID ); ?>">
								<?php if ( ! empty( $authorPhoto['sizes']['thumbnail'] ) ): ?>
                                    <img src="<?php echo $authorPhoto['sizes']['thumbnail']; ?>"
                                         alt="<?php the_author_meta( 'display_name', $authorID ); ?>" width="48"
                                         height="48">
								<?php elseif ( ! empty( $authorPhoto['url'] ) ): ?>
                                    <img src="<?php echo $authorPhoto['url']; ?>"
                                         alt="<?php the_author_meta( 'display_name', $authorID ); ?>" width="48"
                                         height="48">
								<?php else: ?>
                                    <div class="article__author-default"></div>
								<?php endif; ?>
                            </a>
                        </div>

                        <div class="article__author-info">
                            <a href="/author/<?php the_author_meta( 'user_login', $authorID ); ?>"
                               class="article__author-name">
								<?php the_author_meta( 'display_name', $authorID ); ?>
                            </a>

							<?php if ( ! empty( $authorProf ) ): ?>
                                <span class="article__author-position">
                                    <?php echo $authorProf; ?>
                                </span>
							<?php endif; ?>
                        </div>
                    </div>
				<?php } ?>
			<?php } ?>

            <div class="article__date">
                <span class="article__date-val"><?php echo get_the_date(); ?></span>
                <span class="article__date-key">дата публикации</span>
            </div>
        </div>

        <div itemprop="articleBody" class="article__text content-styles">
			<?php the_content(); ?>
        </div>
    </div>

<?php get_footer();