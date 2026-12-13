<?php
/**
 * Plugin Name: Lotfold Market
 * Description: Business accounts, moderated inventory, private conversations, full-lot reservations and seller reviews for the Lotfold theme.
 * Version: 1.0.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;

const LF_CATEGORIES = ['Electronics','Apparel','Home & Living','Tools & Hardware','Office','Beauty','Packaging','Footwear'];
const LF_GRADES = ['New','Open box','Refurbished','Used'];
const LF_PAGES = [
    'marketplace'=>'Browse inventory', 'sellers'=>'Sellers', 'saved'=>'Saved lots', 'how-it-works'=>'How it works',
    'pricing'=>'Wholesale pricing', 'compare'=>'Compare lots', 'reviews'=>'Seller reviews', 'booking'=>'Booking a lot',
    'account'=>'My account', 'log-in'=>'Log in', 'sign-up'=>'Sign up', 'sell'=>'Sell inventory'
];

function lf_types(){
    foreach (['lf_lot'=>['Inventory lots','Lot','store'], 'lf_review'=>['Seller reviews','Review','star-filled'],
              'lf_request'=>['Trade requests','Request','email'], 'lf_reply'=>['Replies','Reply','admin-comments']] as $type=>[$plural,$single,$icon]) {
        $public = $type==='lf_lot';
        register_post_type($type, [
            'labels'=>['name'=>$plural,'singular_name'=>$single,'edit_item'=>"Review $single"],
            'public'=>$public,'show_ui'=>$type!=='lf_reply','show_in_rest'=>false,'menu_icon'=>'dashicons-'.$icon,
            'rewrite'=>$public ? ['slug'=>'lots','with_front'=>false] : false,
            'supports'=>['title','editor','thumbnail'],
            'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true,
        ]);
    }
}
add_action('init','lf_types');

register_activation_hook(__FILE__,function(){
    add_role('lf_buyer','Business buyer',['read'=>true]);
    add_role('lf_seller','Inventory seller',['read'=>true]);
    lf_types();
    foreach(LF_PAGES as $slug=>$title) {
        if(!get_page_by_path($slug)) wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$title,'post_name'=>$slug,'comment_status'=>'closed']);
    }
    flush_rewrite_rules();
});
function lf_url($slug='', $args=[]){
    $url=$slug && ($page=get_page_by_path($slug)) ? get_permalink($page) : home_url('/');
    return $args ? add_query_arg(urlencode_deep($args),$url) : $url;
}
function lf_get($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function lf_meta($id,$key){return get_post_meta($id,'_lf_'.$key,true);}
function lf_set($id,$key,$value){update_post_meta($id,'_lf_'.$key,wp_slash($value));}
function lf_seller($id=0){
    return in_array('lf_seller',(get_userdata($id ?: get_current_user_id())->roles ?? []),true);
}
function lf_company($id){return get_the_author_meta('display_name',$id) ?: 'Former member';}
function lf_lots($params=[]){
    return get_posts($params+['post_type'=>'lf_lot','post_status'=>'publish','posts_per_page'=>-1,'orderby'=>['date'=>'DESC','ID'=>'DESC']]);
}
function lf_available($id){
    return get_post_type($id)==='lf_lot' && get_post_status($id)==='publish' && !get_option("lf_hold_$id");
}
function lf_reviews($seller=0){
    $args=['post_type'=>'lf_review','post_status'=>'publish','posts_per_page'=>-1];
    if($seller) $args+=['meta_key'=>'_lf_seller','meta_value'=>$seller];
    return get_posts($args);
}
function lf_rating($seller){
    $reviews=lf_reviews($seller);
    return $reviews ? number_format(array_sum(array_map(fn($r)=>(int)lf_meta($r->ID,'stars'),$reviews))/count($reviews),1) : 'New seller';
}
function lf_messages($id){
    return get_posts(['post_type'=>'lf_reply','post_parent'=>$id,'post_status'=>'private','posts_per_page'=>-1,'orderby'=>'ID','order'=>'ASC']);
}

add_filter('show_admin_bar',fn($show)=>current_user_can('manage_options') && $show);
add_action('add_meta_boxes',function(){
    add_meta_box('lf_details','Trade details',function($post){
        $id=$post->ID;
        echo '<p>Submitted by '.esc_html(lf_company($post->post_author)).'</p>';
        if($post->post_type==='lf_lot'){
            echo '<p>'.(get_option("lf_hold_$id")?'Reserved or sold':'No reservation').'</p>';
            if(lf_meta($id,'photo')!=='') echo '<img width="240" src="'.esc_url(get_theme_file_uri('assets/'.absint(lf_meta($id,'photo')).'.webp')).'">';
        }
        foreach(['category','grade','location','units','price','retail','brand','seller','stars','lot','state'] as $key){
            $value=lf_meta($id,$key);
            if($value!=='') echo '<p><strong>'.esc_html(ucfirst($key)).'</strong> &nbsp; '.esc_html($key==='seller'?lf_company($value):$value).'</p>';
        }
        if($post->post_type==='lf_request') foreach(lf_messages($id) as $m)
            echo '<p>'.esc_html(lf_company($m->post_author).' — '.$m->post_content).'</p>';
    },['lf_lot','lf_request','lf_review'],'normal','high');
});
add_filter('manage_lf_lot_posts_columns',function($c){
    $c['lf_trade']='Seller and lot'; return $c;
});
add_action('manage_lf_lot_posts_custom_column',function($key,$id){
    if($key==='lf_trade') echo esc_html(lf_company(get_post_field('post_author',$id)).' · '.lf_meta($id,'units').' × $'.lf_meta($id,'price'));
},10,2);

require_once __DIR__.'/actions.php';
