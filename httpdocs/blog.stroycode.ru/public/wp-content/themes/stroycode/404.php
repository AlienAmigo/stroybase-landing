<?php get_header(); ?>
    <div class="page-head">
        <div class="page-head__content">
            <?php if (function_exists('bcn_display')) { ?>
                <div class="breadcrumbs" itemscope itemtype="https://schema.org/BreadcrumbList">
                    <?php bcn_display(); ?>
                </div>
            <?php } ?>

            <h1 class="page-head__title">
                Страница не найдена
            </h1>
        </div>
    </div>

    <div class="page-body">
        <div class="article content-styles">
            <h2>Привет!<br>Вы попали на страницу, которой нет.</h2>

            <p>А пока вы можете заглянуть в на <a href="/">главную</a> страницу.</p>
        </div>
    </div>

<?php get_footer(); ?>