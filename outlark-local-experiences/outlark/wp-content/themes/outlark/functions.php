<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5',['gallery','caption','script','style']);
});
function ol_asset($file){return get_template_directory_uri().'/assets/'.$file;}
function ol_icon($name){
    return '<svg class="ico" aria-hidden="true"><use href="'.esc_url(ol_asset('icons.svg')).'#i-'.esc_attr($name).'"></use></svg>';
}
function ol_screen(){
    if(!function_exists('ol_url'))return 'missing';
    if(is_front_page())return 'home';
    if(is_singular('ol_activity'))return 'activity';
    if(is_page(get_option('ol_activities_page',-1)) && ol_get('local_host'))return 'host';
    foreach(['account','booking','pricing','reviews','activities','saved'] as $key)if(is_page(get_option('ol_'.$key.'_page',-1)))return $key;
    return 'default';
}
function ol_get($key){return ol_input($key,$_GET);}
function ol_filters(){
    $f=[];
    foreach(['category','city','trip_date','sort','rating','budget','keywords','guests'] as $k)if(ol_get($k)!=='')$f[$k]=ol_get($k);
    return $f;
}
function ol_price($id){return '€'.number_format((float)ol_meta($id,'price'));}
function ol_logo(){ ?>
<a class="logo" href="<?= esc_url(home_url('/')) ?>"><img src="<?= esc_url(ol_asset('outlark.svg')) ?>" width="43" height="43" alt="">Outlark</a>
<?php }
function ol_form($op){ ?>
<input type="hidden" name="action" value="ol_action"><input type="hidden" name="op" value="<?=esc_attr($op)?>"><input type="hidden" name="_wpnonce" value="<?=esc_attr(wp_create_nonce('ol_action'))?>"><?php wp_referer_field(); }
function ol_action_url(){return esc_url(admin_url('admin-post.php'));}
function ol_close(){echo '<button class="close circle" type="button" data-close aria-label="Close">'.ol_icon('x').'</button>';}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('outlark',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'));
    wp_enqueue_script('outlark',ol_asset('market.js'),[],filemtime(get_template_directory().'/assets/market.js'),true);
});
require __DIR__.'/seo.php';
