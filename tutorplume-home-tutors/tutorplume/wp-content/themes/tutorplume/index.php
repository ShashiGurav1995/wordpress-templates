<?php
get_header();
if(!function_exists('tp_types')){
    echo '<p class="notice">Activate the Tutorplume Market plugin to enable the marketplace.</p>';
}elseif(is_front_page() || is_page('saved')){
    get_template_part('catalogue');
}elseif(is_singular('tp_tutor')){
    get_template_part('profile');
}elseif(is_page(['join','login','account'])){
    get_template_part('account');
}elseif(is_page(['booking','tutor-reviews','tutor-prices'])){
    get_template_part('guides');
}elseif(is_404()){
    echo '<h1>Page not found</h1><a class="btn" href="'.pl_link().'">Find tutors</a>';
}else{
    while(have_posts()){
        the_post();
        echo '<article class="narrow"><h1>'.esc_html(get_the_title()).'</h1>';
        the_content();
        echo '</article>';
    }
}
get_footer();
