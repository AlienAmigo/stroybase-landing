<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bitter:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Raleway:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
          rel="stylesheet">

    <link rel="apple-touch-icon" sizes="180x180"
          href="<?php echo get_bloginfo( 'template_url' ); ?>/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32"
          href="<?php echo get_bloginfo( 'template_url' ); ?>/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16"
          href="<?php echo get_bloginfo( 'template_url' ); ?>/favicon/favicon-16x16.png">

	<?php wp_head(); ?>

	<?php if ( is_user_logged_in() ) { ?>
        <style>
            .container-header,
            .sidebar {
                top: 32px;
            }

            .sidebar-button {
                top: 52px;
            }

            .mobile-menu-container {
                top: 46px;
            }

            .docs-body__sticky {
                top: 138px;
            }

            @media (max-width: 991px) {
                .docs-body__sticky {
                    top: 119px;
                }
            }

            @media (max-width: 782px) {
                .container-header,
                .sidebar,
                .filter__wrap {
                    top: 46px;
                }
            }

            @media (max-width: 767px) {
                .sidebar-button {
                    top: 62px;
                }
            }
        </style>
	<?php } ?>
</head>
<body <?php body_class() ?>>
<div class="wrapper">
    <header class="page__header container-header">
        <div class="header">
            <a href="<?php echo home_url(); ?>/" class="header__logo header-logo">
                <img src="<?php echo get_bloginfo( 'template_url' ); ?>/src/img/logo.svg" class="header-logo__img"
                     width="191" height="30"
                     alt="Стройкод">
            </a>

			<?php if ( ! is_search() ) { ?>
                <div class="header__search">
                    <div class="search-line">
						<?php echo get_search_form( array(
							'echo'       => true,
							'aria_label' => 'search-line'
						) ); ?>
                    </div>
                </div>
			<?php } ?>

			<?php if ( get_field( 'common-tg-channel', 'option' ) ) { ?>
                <a href="<?php echo get_field( 'common-tg-channel', 'option' ); ?>" class="header__tg header-tg"
                   target="_blank">
                    <svg width="16" height="14" viewBox="0 0 16 14" fill="#162C7D"
                         xmlns="http://www.w3.org/2000/svg" class="header-tg__icon">
                        <path d="M6.278 9.12067L6.01333 12.8433C6.392 12.8433 6.556 12.6807 6.75266 12.4853L8.528 10.7887L12.2067 13.4827C12.8813 13.8587 13.3567 13.6607 13.5387 12.862L15.9533 1.54734L15.954 1.54667C16.168 0.549339 15.5933 0.159339 14.936 0.404006L0.742663 5.83801C-0.226003 6.21401 -0.211337 6.75401 0.577997 6.99867L4.20666 8.12734L12.6353 2.85334C13.032 2.59067 13.3927 2.73601 13.096 2.99867L6.278 9.12067Z"/>
                    </svg>
                    <span class="header-tg__title">Наш канал в телеграме</span>
                </a>
			<?php } ?>

            <div class="header__button">
                <div class="sidebar-button sidebar-button--header js-sidebar-button">
                    <span class="sidebar-button__line sidebar-button__line--1"></span>
                    <span class="sidebar-button__line sidebar-button__line--2"></span>
                    <span class="sidebar-button__line sidebar-button__line--3"></span>
                </div>
            </div>
        </div>
    </header>

    <div class="sidebar js-sidebar">
        <div class="sidebar__mid">
            <div class="sidebar__scroll">
                <div class="sidebar__inner">
                    <div class="navigation-wrap navigation-wrap--bg">
                        <div class="navigation-title">Потоки</div>

						<?php wp_nav_menu(
							array(
								'theme_location'    => 'category-menu',
								'container'         => 'nav',
								'container_class'   => 'navigation',
								'menu_class'        => 'navigation__list',
								'menu_id'           => '',
								'items_wrap'        => '<ul class="%2$s">%3$s</ul>',
								'custom_link_class' => ' --base',
							)
						); ?>
                    </div>

                    <div class="navigation-wrap">
                        <div class="navigation-title">Разделы</div>

						<?php wp_nav_menu(
							array(
								'theme_location'    => 'primary-menu',
								'container'         => 'nav',
								'container_class'   => 'navigation',
								'menu_class'        => 'navigation__list',
								'menu_id'           => '',
								'items_wrap'        => '<ul class="%2$s">%3$s</ul>',
								'custom_link_class' => ' --base',
							)
						); ?>
                    </div>

					<?php if ( ! is_search() ) { ?>
                        <div class="sidebar__search">
                            <div class="search-line">
								<?php echo get_search_form( array(
									'echo'       => true,
									'aria_label' => 'search-line'
								) ); ?>
                            </div>
                        </div>
					<?php } ?>
                </div>
            </div>
        </div>

        <div class="sidebar__bottom">
            <div class="sidebar__inner">
				<?php if ( get_field( 'common-main-email', 'option' ) ) { ?>
                    <div class="sidebar__partnership">
                        <span class="sidebar__partnership-key">По вопросам сотрудничества</span>

                        <a href="mailto:<?php echo get_field( 'common-main-email', 'option' ); ?>"
                           class="sidebar__partnership-val"><?php echo get_field( 'common-main-email', 'option' ); ?></a>
                    </div>
				<?php } ?>
            </div>
        </div>
    </div>

    <div class="sidebar-button sidebar-button--fixed js-sidebar-button">
        <span class="sidebar-button__line sidebar-button__line--1"></span>
        <span class="sidebar-button__line sidebar-button__line--2"></span>
        <span class="sidebar-button__line sidebar-button__line--3"></span>
    </div>

    <div class="sidebar-overlay js-sidebar-overlay js-sidebar-close"></div>

    <main class="container container--main">