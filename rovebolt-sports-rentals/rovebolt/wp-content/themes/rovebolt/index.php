<?php
get_header();
if(!function_exists('rb_types')) echo '<div class="wrap">Activate the Rovebolt Market plugin to enable rentals.</div>';
elseif(is_front_page() || is_page('saved')) get_template_part('browse');
else{
    echo '<div class="wrap inner">';
    if(is_singular(['rb_shop','rb_gear'])) get_template_part('detail');
    elseif(is_page(['account','login','join'])) get_template_part('account');
    elseif(is_page(['rental-prices','rental-reviews','booking'])) get_template_part('guide');
    elseif(is_404()) echo '<h1>Page not found</h1><a class="btn" href="'.rv_link().'">Find gear</a>';
    else while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();}
    echo '</div>';
}
get_footer();
