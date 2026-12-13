<?php
/*
Plugin Name: Furrowkin Market
Description: Regional farms, produce, pickup requests, conversations and purchase reviews for Furrowkin.
Version: 1.0.0
Requires PHP: 8.1
*/
defined('ABSPATH') || exit;

const FK_CATEGORIES = ['All items','Vegetables','Fruit','Dairy & Eggs','Bakery','Pantry','Herbs','Flowers'];
const FK_TOWNS = ['Hudson Valley, NY','Rhinebeck','Red Hook','New Paltz','Kingston','Hudson','Beacon','Poughkeepsie'];
const FK_DAYS = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
const FK_UNITS = ['lb','pint','dozen','bunch','loaf','jar','head','bouquet','ear','quart','each','box'];
const FK_PAGES = ['farms'=>'Local farms','how-it-works'=>'How it works','produce-prices'=>'Produce prices','farm-reviews'=>'Farm reviews','saved'=>'Saved items','join'=>'Sign up','login'=>'Log in','account'=>'My account'];

function fk_register(){
    foreach(['farm'=>'Farms','produce'=>'Produce','thread'=>'Conversations','review'=>'Farm reviews'] as $key=>$label){
        $public = in_array($key,['farm','produce'],true);
        register_post_type('fk_'.$key,[
            'label'=>$label,'public'=>$public,'show_ui'=>true,'show_in_rest'=>false,
            'rewrite'=>$public ? ['slug'=>$key,'with_front'=>false] : false,
            'supports'=>['title','editor','thumbnail','author'],
            'capabilities'=>['create_posts'=>'do_not_allow','edit_posts'=>'manage_options','read_private_posts'=>'manage_options','publish_posts'=>'manage_options','edit_others_posts'=>'manage_options','delete_posts'=>'manage_options'],
            'map_meta_cap'=>true,
            'menu_icon'=>['farm'=>'dashicons-store','produce'=>'dashicons-carrot','thread'=>'dashicons-format-chat','review'=>'dashicons-star-filled'][$key]
        ]);
    }
}
add_action('init','fk_register');
register_activation_hook(__FILE__,function(){
    fk_register();
    add_role('fk_buyer','Buyer',['read'=>true]);
    add_role('fk_seller','Farm seller',['read'=>true]);
    foreach(FK_PAGES as $slug=>$title){
        if(!get_page_by_path($slug)) wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    flush_rewrite_rules();
});
add_filter('show_admin_bar', fn($show)=>current_user_can('manage_options') && $show);
function fk_url($path='',$args=[]){
    return add_query_arg($args,home_url('/'.($path ? $path.'/' : '')));
}
function fk_value($key,$fallback=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $fallback;
}
function fk_meta($post,$key){
    return get_post_meta(is_object($post)?$post->ID:$post,'_fk_'.$key,true);
}
function fk_set($post,$key,$value){
    return update_post_meta(is_object($post)?$post->ID:$post,'_fk_'.$key,wp_slash($value));
}
function fk_posts($type,$args=[]){
    return get_posts($args+['post_type'=>'fk_'.$type,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
}
function fk_farm($uid){
    return fk_posts('farm',['author'=>$uid,'post_status'=>['pending','publish','draft'],'numberposts'=>1])[0]??null;
}
function fk_catalog($farm=0){
    $active=wp_list_pluck(fk_posts('farm'),'ID');
    return $active ? fk_posts('produce',['post_parent__in'=>$farm ? array_intersect([$farm],$active) ?: [-1] : $active]) : [];
}
function fk_total($item,$quantity=1){
    return '$'.number_format((int)fk_meta($item,'cents')*$quantity/100,2);
}
function fk_dates($farm){
    $dates=[];
    $today=current_datetime();
    for($i=1;$i<=14;$i++){
        $day=$today->modify("+$i days");
        if(in_array($day->format('l'),(array)fk_meta($farm,'days'),true)) $dates[$day->format('Y-m-d')]=$day->format('D, M j');
    }
    return $dates;
}
function fk_reviews($farm){
    return fk_posts('review',['post_parent'=>$farm,'order'=>'DESC']);
}
function fk_rating($farm){
    $rows=fk_reviews($farm);
    return $rows ? number_format(array_sum(array_map(fn($r)=>(int)fk_meta($r,'stars'),$rows))/count($rows),1) : '';
}
function fk_thread_access($thread,$user){
    return $thread && $thread->post_type==='fk_thread' && $thread->post_status==='private' &&
        in_array($user,[(int)$thread->post_author,(int)fk_meta($thread,'seller')],true);
}
function fk_saved(){
    return array_map('intval',(array)(get_user_meta(get_current_user_id(),'fk_saved',true) ?: []));
}
// A suspended farm's products must also disappear from direct links.
add_action('template_redirect',function(){
    if(is_singular('fk_produce') && get_post_status(get_queried_object()->post_parent)!=='publish' && !current_user_can('manage_options')){
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
    }
},1);
add_action('add_meta_boxes',function(){
    foreach(['farm','produce','thread','review'] as $type){
        add_meta_box('fk_details','Marketplace details',function($post){
            $keys=match($post->post_type){
                'fk_farm'=>['town','days','pickup'],
                'fk_produce'=>['category','cents','unit'],
                'fk_review'=>['stars','booking'],
                default=>['seller','state','date','quantity','total','message']
            };
            if($post->post_parent) echo '<p>For '.esc_html(get_the_title($post->post_parent)).'</p>';
            foreach($keys as $key){
                foreach(get_post_meta($post->ID,'_fk_'.$key) as $value){
                    echo '<p><b>'.esc_html(ucfirst($key)).'</b> &nbsp; '.esc_html(is_array($value)?implode(' · ',$value):$value).'</p>';
                }
            }
            if(fk_meta($post,'demo')) echo '<p>Sample record</p>';
            if($post->post_type!=='fk_thread') echo '<p>Publish to approve. Move to draft to hide, or trash to remove.</p>';
        },'fk_'.$type,'normal','high');
    }
});
require_once __DIR__.'/actions.php';
if(defined('WP_CLI') && WP_CLI) require_once __DIR__.'/sample.php';
