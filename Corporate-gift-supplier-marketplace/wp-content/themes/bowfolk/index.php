<?php
defined('ABSPATH') || exit;
if(!function_exists('bf_url')) wp_die('Please activate the Bowfolk Market plugin to open this storefront.');
get_header();
if(is_front_page() || is_home()) bow_catalog(true);
elseif(is_page('gifts')) bow_catalog(false);
elseif(is_page(['account','join','login','list-a-gift'])) require __DIR__.'/account.php';
elseif(is_singular(['bf_gift','bf_supplier']) || is_page(['suppliers','reviews','how-it-works','compare','saved'])) require __DIR__.'/pages.php';
elseif(is_404()) echo '<h1>Page not found</h1><a class="btn" href="'.bow_link('gifts').'">Browse gifts</a>';
else while(have_posts()){ the_post(); the_title('<h1>','</h1>'); the_content(); }
get_footer();