<?php
get_header();
if(!bk_market()){
    echo '<div class="wrap"><p class="notice">Activate the Roomivy Market plugin to enable the marketplace.</p></div>';
}elseif(is_front_page() || is_page('saved')){
    get_template_part('catalogue');
}elseif(is_page('roommates')){
    get_template_part('roommates');
}elseif(is_singular('bf_room')){
    get_template_part('room');
}elseif(is_author()){
    get_template_part('host');
}elseif(is_page(['join','login','account'])){
    get_template_part('account');
}elseif(is_page(['how-it-works','room-prices','room-reviews','compare'])){
    get_template_part('guides');
}elseif(is_404()){
    echo '<div class="wrap empty-page stack"><h1>We couldn’t find that page</h1><p class="muted">The room may have been taken or unlisted.</p><a class="btn" href="'.bk_link().'#results">Browse rooms '.bk_icon('arrow').'</a></div>';
}else{
    echo '<div class="wrap narrow">';
    while(have_posts()){ the_post(); echo '<article><h1>'.esc_html(get_the_title()).'</h1>'; the_content(); echo '</article>'; }
    echo '</div>';
}
get_footer();
