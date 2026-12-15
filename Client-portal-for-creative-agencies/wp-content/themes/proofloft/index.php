<?php
defined('ABSPATH') || exit;
if(!function_exists('pfl_url')){
    echo '<!doctype html><meta charset="utf-8"><title>Proofloft</title><p style="font:16px system-ui;padding:40px">Activate the <strong>Proofloft Portal</strong> plugin to use this theme.</p>';
    return;
}
$route=pft_route();
if($route['view']==='app'){ get_template_part('view','app'); return; }
get_header();
get_template_part('view',$route['view']);
get_footer();
