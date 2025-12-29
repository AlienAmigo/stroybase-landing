<?php
// enable and registration Menus
add_theme_support('menus');

register_nav_menus(
    array(
        'primary-menu' => 'Основное меню',
        'secondary-menu' => 'Дополнительное меню',
        'category-menu' => 'Меню потоков',
        'f-primary-menu' => 'Основное в футере',
        'f-secondary-menu' => 'Дополнительное в футере',
        'f-category-menu' => 'Меню потоков в футере',
        'sitemap-menu' => 'Меню в карте сайта',
        'lead-menu' => 'Меню для спецпроекта',
        'lm-skvoznoi-otchet-menu' => 'Спецпроект - Сквозная отчетность',
    )
);

// enable Thumbnails
add_theme_support('post-thumbnails');

// Enable meta tag Title
add_theme_support('title-tag');

// Disable RSD link
remove_action('wp_head', 'rsd_link');

// Disable meta generator
remove_action('wp_head', 'wp_generator');

// Set custom image sizes in Media
add_action('after_setup_theme', 'override_and_new_image_sizes');

function override_and_new_image_sizes()
{
    add_image_size('post-list-thumb', 1000, 396);
    add_image_size('post-list-icon', 360, 360);
    add_image_size('post-detail-main', 1110, 500, true);
    add_image_size('1536x1536', 1648, 1648);
    add_image_size('2048x2048', 2220, 2220);
//    add_image_size('post-home-mid-size', 690, 280, true);
//    add_image_size('post-mid-size', 540, 262, true);
//    add_image_size('post-main-img', 1110, 500, true);
//    add_image_size('case-list-img', 192, 192);
    add_image_size('post-mid', 600, 1200);
    add_image_size('post-small', 400, 800);
}

// Set custom image sizes in Gutenberg
add_filter('image_size_names_choose', 'new_images_size_gutenberg');

function new_images_size_gutenberg($sizes)
{
    $addsizes = array(
        'post-mid' => 'Средний - Редактор',
        'post-small' => 'Малый - Редаектор'
    );
    return array_merge($sizes, $addsizes);
}

// Уменьшаем длину отрывка - количество слов
add_filter('excerpt_length', function () {
    return 10;
});

// Форматиривание окончания отрывка
add_filter('excerpt_more', function ($more) {
    return '...';
});

// Enable typograph
require_once(get_template_directory() . '/include/mdash/EMT.php');

function typo($text, $paragraph = false)
{
    $typograf = new EMTypograph();

    $p = ($paragraph) ? 'on' : 'off';
    $options = array(
        'Nobr.spaces_nobr_in_surname_abbr' => 'off',
        'Quote.quotes' => 'off',
        'Quote.quotation' => 'no_bdquotes',
        'OptAlign.*' => 'off',
        'OptAlign.oa_oquote' => 'off',
        'OptAlign.oa_obracket_coma' => 'off',
        'OptAlign.oa_oquote_extra' => 'off',
        'Text.paragraphs' => $p,
        'Text.breakline' => 'off',
        'Number.thinsp_between_number_triads' => '&nbsp;'
    );
    $typograf->setup($options);
    $typograf->set_text($text);

    return $typograf->apply();
}

add_filter('the_content', 'filter_typograph');

function filter_typograph($content)
{
    return typo($content);
}

// Set custom CSS classes to <ul> tag in menu
function my_nav_menu_submenu_css_class($classes, $args, $depth)
{
    if (isset($args->container_class)) {
        $classes = [];

        if ($args->container_class !== '') {
            if ($depth === 0) {
                $classes[] = $args->container_class . '__sub';
            } else if ($depth === 1) {
                $classes[] = $args->container_class . '__sub-2';
            }
        }
    }

    return $classes;
}

add_filter('nav_menu_submenu_css_class', 'my_nav_menu_submenu_css_class', 10, 3);

// Set custom CSS classes to <li> tag in menu
function add_css_classes_to_nav_item($classes, $item, $args, $depth)
{
    if ($args->container_class == '') {
        $classes = [];
    } else {
        $class = '';

        if (in_array('current-page-parent', $classes)) {
            $class .= ' --is-opened';
        }

        if (in_array('current-menu-item', $classes)) {
            $class .= ' --is-active --is-opened';
        }

        if (in_array('current-page-ancestor', $classes)) {
            $class .= ' --is-active --is-opened';
        }

        $classes = [];

        if ($depth == 2) {
            $classes[] = $args->container_class . '__sub-2-item' . $class;
        } else if ($depth == 1) {
            $classes[] = $args->container_class . '__sub-item' . $class;
        } else {
            $classes[] = $args->container_class . '__item' . $class;
        }
    }
    return $classes;
}

add_filter('nav_menu_css_class', 'add_css_classes_to_nav_item', 10, 4);

// Set custom CSS classes to <a> tag in menu
function add_css_classes_to_nav_link($attr, $item, $args, $depth)
{
    if (isset($args->container_class)) {
        $class = '';
        $custom_css_class = $args->custom_link_class ?? '';

        if ($args->container_class == '') {
            $attr['class'] = $custom_css_class;
        } else {
            if ($depth == 2) {
                $class = $args->container_class . '__link-2' . $custom_css_class;
            } else if ($depth == 1) {
                $class = $args->container_class . '__link --sub' . $custom_css_class;
            } else {
                $class = $args->container_class . '__link' . $custom_css_class;
            }
        }

        if (in_array('current-menu-item', $item->classes) || in_array('current-post-parent', $item->classes)) {
            $class .= ' --is-active';
        }

        $attr['class'] = isset($attr['class']) ? "{$attr['class']} $class" : $class;
    }

    return $attr;
}

add_filter('nav_menu_link_attributes', 'add_css_classes_to_nav_link', 10, 4);

// Add SVG icons to links in sidebar menu
add_filter('wp_nav_menu_objects', 'my_wp_nav_menu_objects', 10, 2);

function my_wp_nav_menu_objects($items, $args)
{
    if (isset($args->container_class)) {
        if ($args->container_class === 'navigation') {
            foreach ($items as &$item) {
                $item->classes[1] .= " navigation__item";

                if ($item->classes[0] != "") {
                    $icon_src = "/wp-content/themes/academy/build/sprite/sprite.svg#nav-" . $item->classes[0];

                    $item->title = '<svg class="navigation__icon" viewBox="0 0 24 24"><use xlink:href="' . $icon_src . '" href="' . $icon_src . '"></use></svg>' . "<span class='navigation__text'>" . $item->title . "</span>";
                } else {
                    $item->title = "<span class='navigation__text'>" . $item->title . "</span>";
                }
            }
        }
    }

    return $items;
}

// CSS/JS queue
function load_style_script()
{
    wp_enqueue_script('app', get_bloginfo('template_url') . '/build/js/app.js', array(), '0.1.2');

    wp_enqueue_style('styles', get_bloginfo('template_url') . '/build/css/styles.css', array(), '0.1.2');

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}

add_action('wp_enqueue_scripts', 'load_style_script');

// Custom pagination
function custom_pagination($numpages = '', $paged = '', $base = '', $container_css_class = 'pagination')
{
    $pagination_args = array(
        'base' => $base ? $base . '%_%' : get_pagenum_link(1) . '%_%',
        'format' => 'page/%#%/',
        'total' => $numpages,
        'current' => max(1, $paged),
        'show_all' => False,
        'end_size' => 1,
        'mid_size' => 1,
        'prev_next' => True,
        'prev_text' => "",
        'next_text' => "",
        'type' => 'plain',
        'add_args' => false,
        'add_fragment' => ''
    );

    $paginate_links = paginate_links($pagination_args);

    if ($paginate_links) {
        echo '<div class="' . $container_css_class . '">' . $paginate_links . '</div>';
    }
}

// Добавляем в шорткод формы плагина "Contact Form 7" кастомные аттрибуты для передачи в поля формыID списка контактов для отправки в Unisender
add_filter('shortcode_atts_wpcf7', 'custom_shortcode_atts_wpcf7_filter', 10, 3);

function custom_shortcode_atts_wpcf7_filter($out, $pairs, $atts)
{
    $customAtts = [
        'shortcode-unisender-contact-list-id',
        'shortcode-page-name',
        'formname',
        'shortcode-pipeline',
        'hidden-tag',
        'success-url'
    ];

    foreach ($customAtts as $att) {
        if (isset($atts[$att])) {
            $out[$att] = $atts[$att];
        }
    }

    return $out;
}

// Отправка данных из формы плагина Contact Form 7 в Unisender

//$contact_form, &$abort, $submission

// Отключаем ld+json schema размету плагина AIO Seo
add_filter('aioseo_schema_disable', 'aioseo_disable_schema');

function aioseo_disable_schema($disabled)
{
    return true;
}

// Допольнительные вспомогательные функции
require get_template_directory() . '/classes/Declension.php';

function debug($p)
{
    echo '<pre>';
    print_r($p);
    echo '</pre>';
}

function aioSeoGetPageSuffix(int $number): string
{
    if (function_exists('aioseo') && $number > 1) {
        $paged_suffix = aioseo()->options->localized['searchAppearance_advanced_pagedFormat'];
        $paged_suffix = str_replace("#page_number", "", $paged_suffix);

        return $paged_suffix . $number;
    } else {
        return '';
    }
}