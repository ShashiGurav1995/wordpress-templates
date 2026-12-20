<?php
get_header();
if (is_page('workspace')) require __DIR__.'/workspace.php';
elseif (is_page(['signup','login'])) require __DIR__.'/auth.php';
elseif (is_page(['pricing','product-tour','industries','compare'])) require __DIR__.'/pages.php';
else {
    echo '<section class="wrap section">';
    if (have_posts()) while (have_posts()) {
        the_post();
        the_title('<h1>','</h1>');
        the_content();
    } else {
        echo '<h1>Page not found</h1>';
        rv_link('','Back to Rivetloop','btn');
    }
    echo '</section>';
}
get_footer();
