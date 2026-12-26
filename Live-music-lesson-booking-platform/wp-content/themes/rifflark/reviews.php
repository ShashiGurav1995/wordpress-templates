<?php
defined('ABSPATH') || exit;
function rf_review($c){
    $d=rl_data($c->ID);
    if(!$d['review']) return;
    echo '<article class="panel review">';
    rf_stars($d['score']);
    echo '<p>“'.esc_html($d['review']).'”</p><b>'.esc_html($d['by']).'</b> · <a href="'.esc_url(get_permalink($c)).'">'.esc_html($d['instrument']).' with '.esc_html($d['teacher']).'</a></article>';
}
