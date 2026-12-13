<?php
/**
 * Plugin Name: Vowfern Market
 * Description: Wedding vendor profiles, couple and vendor accounts, enquiries, date requests, private threads and moderated reviews for Vowfern.
 * Version: 1.0.0
 * Requires PHP: 8.0
 */
defined('ABSPATH') || exit;
define('VF_MARKET', plugin_dir_url(__FILE__));

function vf_categories() {
    return ['Venues'=>'church','Photographers'=>'camera','Florists'=>'flower-2','Planners'=>'calendar-heart','Caterers'=>'utensils','Music & DJs'=>'music','Beauty'=>'sparkles','Videographers'=>'video','Cakes'=>'cake'];
}
function vf_register(){
    register_post_type('vf_vendor', [
        'labels'=>['name'=>'Wedding vendors','singular_name'=>'Vendor','add_new_item'=>'Add vendor','edit_item'=>'Review vendor'],
        'public'=>true, 'rewrite'=>['slug'=>'wedding-vendors','with_front'=>false],
        'supports'=>['title','editor','thumbnail','comments','author'], 'menu_icon'=>'dashicons-store'
    ]);
    register_post_type('vf_request',['label'=>'Wedding requests','public'=>false,'show_ui'=>false,'supports'=>['title','author']]);
}
add_action('init','vf_register');
function vf_activate(){
    add_role('vf_couple','Couple',['read'=>true]);
    add_role('vf_provider','Wedding vendor',['read'=>true]);
    vf_register();
    foreach(['pricing'=>'Wedding vendor pricing','reviews'=>'Wedding vendor reviews','booking'=>'How to book wedding vendors','account'=>'My account','vendors'=>'Wedding vendor directory','saved'=>'Saved vendors'] as $key=>$title){
        if(!get_post(get_option('vf_'.$key.'_page',-1))){
            $id=wp_insert_post(['post_title'=>$title,'post_name'=>'vowfern-'.$key,'post_type'=>'page','post_status'=>'publish']);
            if($id) update_option('vf_'.$key.'_page',$id);
        }
    }
    flush_rewrite_rules();
}
register_activation_hook(__FILE__,'vf_activate');
function vf_url($key='vendors',$args=[]){
    return add_query_arg(array_map('rawurlencode',$args), get_permalink(get_option('vf_'.$key.'_page')) ?: home_url('/'));
}
function vf_meta($id,$key){return get_post_meta($id,'_vf_'.$key,true);}
function vf_set($id,$key,$value){update_post_meta($id,'_vf_'.$key,wp_slash($value));}
function vf_is_provider(){return in_array('vf_provider',wp_get_current_user()->roles,true);}
function vf_photo($id){
    return get_the_post_thumbnail_url($id,'large') ?: VF_MARKET.'photos/'.(absint(vf_meta($id,'photo')) ?: 7).'.jpg';
}
function vf_reviews($id=0){
    $args=['post_type'=>'vf_vendor','post_status'=>'publish','status'=>'approve','type'=>'comment'];
    if($id) $args['post_id']=$id;
    return array_filter(get_comments($args),fn($c)=>get_comment_meta($c->comment_ID,'vf_stars',true));
}
function vf_score($id){
    $stars=array_map(fn($c)=>(int)get_comment_meta($c->comment_ID,'vf_stars',true),vf_reviews($id));
    return [$stars ? round(array_sum($stars)/count($stars),1) : 0,count($stars)];
}
function vf_date_valid($date){
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$date,wp_timezone());
    return $d && $d->format('Y-m-d')===$date && $date>=current_time('Y-m-d');
}
function vf_busy($id,$date){
    return (bool)get_posts(['post_type'=>'vf_request','post_status'=>'private','post_parent'=>$id,'fields'=>'ids','numberposts'=>1,
        'meta_query'=>[['key'=>'_vf_date','value'=>$date],['key'=>'_vf_status','value'=>['Confirmed','Completed'],'compare'=>'IN']]]);
}
function vf_vendors($filters=[]){
    $posts=get_posts(['post_type'=>'vf_vendor','numberposts'=>-1,'orderby'=>'menu_order ID','order'=>'ASC','post_status'=>'publish']);
    $f=array_merge(['category'=>'','city'=>'','wedding_date'=>'','budget'=>'','rating'=>'','keywords'=>'','sort'=>''],$filters);
    $posts=array_filter($posts,function($p)use($f){
        $id=$p->ID;
        return (!$f['category'] || vf_meta($id,'category')===$f['category'])
            && (!$f['city'] || stripos(vf_meta($id,'city'),$f['city'])!==false)
            && (!$f['wedding_date'] || (vf_date_valid($f['wedding_date']) && !vf_busy($id,$f['wedding_date'])))
            && (!$f['budget'] || (float)vf_meta($id,'price')<=(float)$f['budget'])
            && (!$f['rating'] || vf_score($id)[0]>=(float)$f['rating'])
            && (!$f['keywords'] || stripos($p->post_title.' '.$p->post_content.' '.vf_meta($id,'category'),$f['keywords'])!==false);
    });
    if($f['sort']==='price')usort($posts,fn($a,$b)=>vf_meta($a->ID,'price')<=>vf_meta($b->ID,'price'));
    if($f['sort']==='rating')usort($posts,fn($a,$b)=>vf_score($b->ID)[0]<=>vf_score($a->ID)[0]);
    return $posts;
}
function vf_can_manage($vendor){
    return current_user_can('manage_options') || (vf_is_provider() && get_current_user_id()==(int)get_post_field('post_author',$vendor));
}
function vf_threads(){
    $args=['post_type'=>'vf_request','post_status'=>'private','numberposts'=>-1,'orderby'=>'modified'];
    if(!current_user_can('manage_options')){
        if(vf_is_provider()){
            $args['post_parent__in']=get_posts(['post_type'=>'vf_vendor','post_status'=>'any','author'=>get_current_user_id(),'fields'=>'ids','numberposts'=>-1]) ?: [-1];
        }else $args['author']=get_current_user_id();
    }
    return get_posts($args);
}
function vf_review_add($vendor,$name,$stars,$body,$demo=false){
    $id=wp_insert_comment(['comment_post_ID'=>$vendor,'comment_author'=>$name,'user_id'=>$demo?0:get_current_user_id(),
        'comment_type'=>'comment','comment_content'=>$body,'comment_approved'=>$demo?1:0]);
    if($id)add_comment_meta($id,'vf_stars',$stars);
    return $id;
}
add_filter('comments_open',fn($open,$id)=>get_post_type($id)==='vf_vendor'?false:$open,10,2);
add_filter('show_admin_bar',fn($show)=>current_user_can('edit_posts') && $show);
add_action('admin_init',function(){
    if(!current_user_can('edit_posts') && !wp_doing_ajax() && ($GLOBALS['pagenow']??'')!=='admin-post.php'){
        wp_safe_redirect(vf_url('account'));exit;
    }
});
require __DIR__.'/actions.php';
require __DIR__.'/admin.php';
