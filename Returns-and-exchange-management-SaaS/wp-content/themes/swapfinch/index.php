<?php
defined('ABSPATH') || exit;
get_header();
echo '<main class="wrap section">';
if (have_posts()) while(have_posts()){ the_post(); the_title('<h1>','</h1>'); the_content(); }
else echo '<h1>Page not found</h1><a href="'.esc_url(home_url('/')).'">Back to Swapfinch</a>';
echo '</main>';
get_footer();
