</main>
<footer class="container-footer">
    <div class="container container--main">
        <div class="footer">
            <div class="footer__col">
                <a href="<?php echo home_url(); ?>/" class="footer-logo">
                    <img src="<?php echo get_bloginfo( 'template_url' ); ?>/src/img/logo.svg" class="footer-logo"
                         width="191" height="30"
                         alt="Стройкод">
                </a>

				<?php if ( get_field( 'common-main-email', 'option' ) ) { ?>
                    <div class="footer-partnership">
                        <span class="footer-partnership__key">По вопросам сотрудничества</span>

                        <a href="mailto:<?php echo get_field( 'common-main-email', 'option' ); ?>"
                           class="footer-partnership__val"><?php echo get_field( 'common-main-email', 'option' ); ?></a>
                    </div>
				<?php } ?>

				<?php if ( get_field( 'common-tg-channel', 'option' ) ) { ?>
                    <div class="footer-tg">
                        <span class="footer-tg__key">Наш канал в телеграме</span>
                        <a href="<?php echo get_field( 'common-tg-channel', 'option' ); ?>" class="footer-tg__val"
                           target="_blank">
                            <span class="footer-tg__title">Подпишитесь</span>
                            <svg width="16" height="14" viewBox="0 0 16 14" fill="white"
                                 xmlns="http://www.w3.org/2000/svg" class="footer-tg__icon">
                                <path d="M6.278 9.12067L6.01333 12.8433C6.392 12.8433 6.556 12.6807 6.75266 12.4853L8.528 10.7887L12.2067 13.4827C12.8813 13.8587 13.3567 13.6607 13.5387 12.862L15.9533 1.54734L15.954 1.54667C16.168 0.549339 15.5933 0.159339 14.936 0.404006L0.742663 5.83801C-0.226003 6.21401 -0.211337 6.75401 0.577997 6.99867L4.20666 8.12734L12.6353 2.85334C13.032 2.59067 13.3927 2.73601 13.096 2.99867L6.278 9.12067Z"/>
                            </svg>
                        </a>
                    </div>
				<?php } ?>
            </div>
            <div class="footer__col">
                <div class="f-nav-title">Потоки</div>

				<?php wp_nav_menu(
					array(
						'theme_location'  => 'f-category-menu',
						'container'       => 'nav',
						'container_class' => 'f-nav',
						'menu_class'      => 'f-nav__list',
						'menu_id'         => '',
						'items_wrap'      => '<ul class="%2$s">%3$s</ul>',
					)
				); ?>
            </div>
            <div class="footer__col">
                <div class="f-nav-title">Разделы</div>

				<?php wp_nav_menu(
					array(
						'theme_location'  => 'f-primary-menu',
						'container'       => 'nav',
						'container_class' => 'f-nav',
						'menu_class'      => 'f-nav__list',
						'menu_id'         => '',
						'items_wrap'      => '<ul class="%2$s">%3$s</ul>',
						'depth'           => 1
					)
				); ?>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-bottom__copy">
                &copy; ООО «Стройплатформа», <?php echo date( 'Y' ) ?>.
            </div>

            <div class="footer-bottom__link">
                <a href="<?php echo get_page_link( 3 ); ?>">Политика обработки персональных данных</a>
            </div>
        </div>
    </div>
</footer>
<!--noindex-->
<div class="container container--main">
    <div class="to-top js-to-top"></div>
</div>
<!--/noindex-->
<?php wp_footer(); ?>
</body>
</html>