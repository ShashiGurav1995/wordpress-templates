<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5',['gallery','caption','script','style']);
});
function rb_asset($file){return get_template_directory_uri().'/assets/'.$file;}
function rb_icon($name){
    return '<svg class="ico" aria-hidden="true"><use href="'.esc_url(rb_asset('icons.svg')).'#i-'.esc_attr($name).'"></use></svg>';
}
function rb_screen(){
    if(!function_exists('rb_url'))return 'missing';
    if(is_front_page())return 'home';
    if(is_singular('rb_activity'))return 'activity';
    if(is_page(get_option('rb_activities_page',-1)) && rb_get('local_host'))return 'host';
    foreach(['account','booking','pricing','reviews','activities','saved'] as $key)if(is_page(get_option('rb_'.$key.'_page',-1)))return $key;
    return 'default';
}
function rb_get($key){return rb_input($key,$_GET);}
function rb_filters(){
    $f=[];
    foreach(['feature','category','city','trip_date','sort','rating','budget','keywords','guests'] as $k)if(rb_get($k)!=='')$f[$k]=rb_get($k);
    return $f;
}
function rb_price($id){return '€'.number_format((float)rb_meta($id,'price'));}
function rb_logo(){ ?>
<a class="logo" href="<?= esc_url(home_url('/')) ?>"><img src="<?= esc_url(rb_asset('roambrio.svg')) ?>" width="43" height="43" alt="">Roambrio</a>
<?php }
function rb_form($op){ ?>
<input type="hidden" name="action" value="rb_action"><input type="hidden" name="op" value="<?=esc_attr($op)?>"><input type="hidden" name="_wpnonce" value="<?=esc_attr(wp_create_nonce('rb_action'))?>"><?php wp_referer_field(); }
function rb_action_url(){return esc_url(admin_url('admin-post.php'));}
function rb_close(){echo '<button class="close circle" type="button" data-close aria-label="Close">'.rb_icon('x').'</button>';}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('roambrio',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'));
    wp_enqueue_script('roambrio',rb_asset('market.js'),[],filemtime(get_template_directory().'/assets/market.js'),true);
});
require __DIR__.'/seo.php';
