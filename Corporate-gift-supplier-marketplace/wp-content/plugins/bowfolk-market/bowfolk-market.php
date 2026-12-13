<?php
/**
 * Plugin Name: Bowfolk Market
 * Description: Corporate gift suppliers, enquiries, bookings and moderated feedback.
 * Version: 1.0.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;

const BF_CATS = ['box'=>'Gift boxes','bottle'=>'Drinkware','bag'=>'Bags','tech'=>'Tech','book'=>'Stationery','shirt'=>'Apparel','food'=>'Food & drink','spa'=>'Wellness','leaf'=>'Eco-friendly'];
const BF_PAGES = [
    'gifts'=>'Corporate gifts & pricing', 'suppliers'=>'Corporate gift suppliers',
    'how-it-works'=>'How it works', 'account'=>'My account', 'join'=>'Sign up',
    'login'=>'Log in', 'list-a-gift'=>'List a gift', 'saved'=>'Saved gifts',
    'compare'=>'Compare corporate gifts', 'reviews'=>'Supplier reviews',
];

function bf_types(){
    foreach (['gift'=>'Gifts','supplier'=>'Suppliers','booking'=>'Bookings','review'=>'Gift reviews'] as $slug=>$label){
        $public = in_array($slug,['supplier','gift'],true);
        register_post_type('bf_'.$slug, [
            'label'=>$label, 'public'=>$public, 'show_ui'=>true, 'show_in_rest'=>false,
            'rewrite'=>$public ? ['slug'=>$slug] : false, 'query_var'=>$public,
            'menu_icon'=>['gift'=>'dashicons-products','supplier'=>'dashicons-store','booking'=>'dashicons-email','review'=>'dashicons-star-filled'][$slug],
            'supports'=>['title','editor','thumbnail'],
            'capabilities'=>['create_posts'=>'do_not_allow'], 'map_meta_cap'=>true,
        ]);
    }
}
add_action('init','bf_types');
register_activation_hook(__FILE__,function(){
    add_role('bf_seller','Gift supplier',['read'=>true]);
    add_role('bf_buyer','Gift buyer',['read'=>true]);
    bf_types();
    foreach(BF_PAGES as $slug=>$title){
        if(!get_page_by_path($slug)) wp_insert_post(['post_type'=>'page','post_name'=>$slug,'post_title'=>$title,'post_status'=>'publish','comment_status'=>'closed']);
    }
    flush_rewrite_rules();
});
function bf_url($slug='', $args=[]){
    $page = $slug ? get_page_by_path($slug) : null;
    return add_query_arg($args,$page ? get_permalink($page) : home_url('/'));
}
function bf_read($key,$source=null){
    $value=($source ?? $_GET)[$key] ?? '';
    return is_string($value) ? sanitize_text_field(wp_unslash($value)) : '';
}
function bf_meta($id,$key){return get_post_meta($id,'_bf_'.$key,true);}
function bf_set($id,$key,$value){update_post_meta($id,'_bf_'.$key,wp_slash($value));}
function bf_seller($id=0){return in_array('bf_seller',get_userdata($id ?: get_current_user_id())->roles ?? [],true);}
function bf_shop($uid=0){return (int)get_user_meta($uid ?: get_current_user_id(),'_bf_shop',true);}
function bf_posts($type,$args=[]){
    return get_posts($args+['post_type'=>'bf_'.$type,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC']);
}
function bf_shops(){
    static $shops;
    return $shops ??= bf_posts('supplier',['orderby'=>'title','order'=>'ASC']);
}
function bf_visible($gift){
    return $gift && get_post_type($gift)==='bf_gift' && get_post_status($gift)==='publish'
        && in_array((int)bf_meta($gift,'shop'),wp_list_pluck(bf_shops(),'ID'),true);
}
function bf_gifts($shop=0){
    $shops = wp_list_pluck(bf_shops(),'ID');
    if(!$shops || ($shop && !in_array($shop,$shops,true))) return [];
    return bf_posts('gift',['meta_query'=>[['key'=>'_bf_shop','value'=>$shop ? [$shop] : $shops,'compare'=>'IN']],'order'=>'ASC']);
}
function bf_reviews($shop=0){
    static $reviews;
    $reviews ??= bf_posts('review');
    return array_filter($reviews,fn($r)=>$shop ? (int)bf_meta($r->ID,'shop')===$shop : in_array((int)bf_meta($r->ID,'shop'),wp_list_pluck(bf_shops(),'ID'),true));
}
function bf_rating($shop){
    $reviews=bf_reviews($shop);
    return $reviews ? number_format(array_sum(array_map(fn($r)=>(int)bf_meta($r->ID,'stars'),$reviews))/count($reviews),1) : '';
}
function bf_photo($id){
    $asset=(int)bf_meta($id,'sample');
    return $asset ? plugins_url("demo/$asset.webp",__FILE__) : get_the_post_thumbnail_url($id,'large');
}
function bf_price($number){
    return '$'.number_format((float)$number, (float)$number == (int)$number ? 0 : 2);
}
function bf_insert($type,$title,$body,$fields=[],$status='pending',$author=0){
    $meta=[];
    foreach($fields as $key=>$value) $meta['_bf_'.$key]=$value;
    return wp_insert_post(wp_slash(['post_type'=>'bf_'.$type,'post_title'=>$title,'post_content'=>$body,
        'post_author'=>$author ?: get_current_user_id(),'post_status'=>$status,'comment_status'=>'closed','meta_input'=>$meta]));
}

add_filter('show_admin_bar',fn($show)=>current_user_can('manage_options') && $show);
add_action('template_redirect',function(){
    if(is_singular('bf_gift') && !bf_visible(get_queried_object_id()) && !current_user_can('edit_posts')){
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
    }
    if(is_page(['account','list-a-gift']) && !is_user_logged_in()){
        wp_safe_redirect(bf_url('login'));exit;
    }
    if(is_page(['login','join']) && is_user_logged_in()){
        wp_safe_redirect(bf_url('account'));exit;
    }
});
add_action('add_meta_boxes',function(){
    add_meta_box('bf_record','Marketplace details',function($p){
        $id=$p->ID;
        if(get_post_type($id)==='bf_gift' && bf_photo($id)) echo '<img style="max-width:280px" src="'.esc_url(bf_photo($id)).'" alt="">';
        foreach(['shop','location','category','price','minimum','days','branding','gift','quantity','date','state','total','stars','booking'] as $key){
            $value=bf_meta($id,$key);
            if($value==='') continue;
            if(in_array($key,['shop','gift','booking'])) $value=get_the_title((int)$value).' (#'.$value.')';
            echo '<p><b>'.esc_html(ucfirst($key)).'</b> '.esc_html($value).'</p>';
        }
        foreach((array)get_post_meta($id,'_bf_message') as $m) echo '<p>'.esc_html($m['time'].' · '.$m['name'].' — '.$m['body']).'</p>';
    },['bf_gift','bf_supplier','bf_booking','bf_review']);
});
require __DIR__.'/actions.php';
