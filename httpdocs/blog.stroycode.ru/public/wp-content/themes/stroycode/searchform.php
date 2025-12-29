<?php $css_class = !empty($args['aria_label']) ? esc_attr($args['aria_label']) : ''; ?>
<form role="search" method="get" class="<?php if ($css_class) echo $css_class . '__wrap'; ?>"
      action="<?php echo esc_url(home_url('/')) ?> ">
    <input type="search" class="<?php if ($css_class) echo $css_class . '__field'; ?>" placeholder="Поиск"
               value="<?php echo get_search_query() ?>" name="s"/>
    <input type="submit" class="<?php if ($css_class) echo $css_class . '__submit'; ?>" value="Найти"/>
</form>