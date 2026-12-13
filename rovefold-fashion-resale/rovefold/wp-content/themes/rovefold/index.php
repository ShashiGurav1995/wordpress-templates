<?php get_header();
$page=rv_page();
if (!function_exists('rf_url')) {
    echo '<p>Activate the Rovefold Market plugin to open the marketplace.</p>';
} elseif ($page==='home') {
    get_template_part('storefront');
} elseif (in_array($page,['piece','closet','shop','saved','sellers','compare'],true)) {
    get_template_part('catalog');
} elseif (in_array($page,['account','login','join','sell','inbox'],true)) {
    get_template_part('member');
} elseif (in_array($page,['booking','reviews','pricing'],true)) {
    get_template_part('guide');
} elseif (is_404()) {
    echo '<h1>Page unavailable</h1><a class="btn" href="'.rv_link('shop').'">Browse pieces</a>';
} else {
    while(have_posts()) {the_post(); the_title('<h1>','</h1>'); the_content();}
}
get_footer();
