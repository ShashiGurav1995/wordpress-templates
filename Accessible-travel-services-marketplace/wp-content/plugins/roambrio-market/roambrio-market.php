<?php
/**
 * Plugin Name: Roambrio Market
 * Description: Local services, guest and host accounts, enquiries, group bookings, private threads and moderated reviews for Roambrio.
 * Version: 1.0.0
 * Requires PHP: 8.0
 */
defined('ABSPATH') || exit;
define('RB_MARKET', plugin_dir_url(__FILE__));

function rb_categories() {
    return ['Tours & experiences'=>'map','Transport'=>'van','Stays'=>'bed-double','Travel assistance'=>'hand-heart','Equipment rental'=>'accessibility','Trip planning'=>'clipboard-list'];
}
function rb_features(){
    return ['Step-free access','Wheelchair accessible','Accessible restroom','Sign language','Audio description','Sensory friendly','Service animals welcome'];
}
function rb_selected_features(){
    $values = array_filter((array)($_POST['features'] ?? []),'is_string');
    return array_values(array_intersect(rb_features(),$values));
}
function rb_register(){
    register_post_type('rb_activity', [
        'labels'=>['name'=>'Travel services','singular_name'=>'Service','add_new_item'=>'Add service','edit_item'=>'Review service'],
        'public'=>true, 'rewrite'=>['slug'=>'service','with_front'=>false],
        'supports'=>['title','editor','thumbnail','comments','author'], 'menu_icon'=>'dashicons-store'
    ]);
    register_post_type('rb_request',['label'=>'Booking requests','public'=>false,'show_ui'=>false,'supports'=>['title','author']]);
}
add_action('init','rb_register');
function rb_activate(){
    add_role('rb_guest','Traveler',['read'=>true]);
    add_role('rb_host','Provider',['read'=>true]);
    rb_register();
    foreach(['pricing'=>'Compare accessible travel service prices','reviews'=>'Accessible travel service reviews','booking'=>'How to book accessible travel services','account'=>'My account','activities'=>'Explore accessible travel services','saved'=>'Saved services'] as $key=>$title){
        if(!get_post(get_option('rb_'.$key.'_page',-1))){
            $id=wp_insert_post(['post_title'=>$title,'post_name'=>($key==='activities'?'accessible-travel-services':$key),'post_type'=>'page','post_status'=>'publish']);
            if($id) update_option('rb_'.$key.'_page',$id);
        }
    }
    flush_rewrite_rules();
}
register_activation_hook(__FILE__,'rb_activate');
function rb_url($key='activities',$args=[]){
    return add_query_arg(array_map('rawurlencode',$args), get_permalink(get_option('rb_'.$key.'_page')) ?: home_url('/'));
}
function rb_meta($id,$key){return get_post_meta($id,'_rb_'.$key,true);}
function rb_set($id,$key,$value){update_post_meta($id,'_rb_'.$key,wp_slash($value));}
function rb_is_host(){return in_array('rb_host',wp_get_current_user()->roles,true);}
function rb_photo($id){
    return get_the_post_thumbnail_url($id,'large') ?: RB_MARKET.'photos/'.(absint(rb_meta($id,'photo')) ?: 1).'.webp';
}
function rb_reviews($id=0){
    $args=['post_type'=>'rb_activity','post_status'=>'publish','status'=>'approve','type'=>'comment'];
    if($id) $args['post_id']=$id;
    return array_filter(get_comments($args),fn($c)=>get_comment_meta($c->comment_ID,'rb_stars',true));
}
function rb_score($id){
    $stars=array_map(fn($c)=>(int)get_comment_meta($c->comment_ID,'rb_stars',true),rb_reviews($id));
    return [$stars ? round(array_sum($stars)/count($stars),1) : 0,count($stars)];
}
function rb_date_valid($date){
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$date,wp_timezone());
    return $d && $d->format('Y-m-d')===$date && $date>=current_time('Y-m-d');
}
// Each listing represents one recurring group, with its own capacity each day.
function rb_remaining($id,$date=''){
    $capacity=(int)rb_meta($id,'capacity');
    if(!$date)return $capacity;
    if(!rb_date_valid($date))return 0;
    $days=rb_meta($id,'days') ?: range(1,7);
    if(!in_array((int)wp_date('N',strtotime($date.' 12:00 UTC'),new DateTimeZone('UTC')),$days))return 0;
    $bookings=get_posts(['post_type'=>'rb_request','post_status'=>'private','post_parent'=>$id,'numberposts'=>-1,
        'meta_query'=>[['key'=>'_rb_date','value'=>$date],['key'=>'_rb_status','value'=>['Confirmed','Completed'],'compare'=>'IN']]]);
    foreach($bookings as $b)$capacity-=(int)rb_meta($b->ID,'guests');
    return max(0,$capacity);
}
function rb_activities($filters=[]){
    $posts=get_posts(['post_type'=>'rb_activity','numberposts'=>-1,'orderby'=>'menu_order ID','order'=>'ASC','post_status'=>'publish']);
    $f=array_merge(['feature'=>'','category'=>'','city'=>'','trip_date'=>'','guests'=>1,'budget'=>'','rating'=>'','keywords'=>'','sort'=>''],$filters);
    $posts=array_filter($posts,function($p)use($f){
        $id=$p->ID;
        return (!$f['category'] || rb_meta($id,'category')===$f['category'])
            && (!$f['feature'] || in_array($f['feature'],(array)rb_meta($id,'features'),true))
            && (!$f['city'] || stripos(rb_meta($id,'city'),$f['city'])!==false)
            && rb_remaining($id,$f['trip_date'])>=max(1,(int)$f['guests'])
            && (!$f['budget'] || (float)rb_meta($id,'price')<=(float)$f['budget'])
            && (!$f['rating'] || rb_score($id)[0]>=(float)$f['rating'])
            && (!$f['keywords'] || stripos($p->post_title.' '.$p->post_content.' '.rb_meta($id,'host').' '.rb_meta($id,'category'),$f['keywords'])!==false);
    });
    if($f['sort']==='price')usort($posts,fn($a,$b)=>rb_meta($a->ID,'price')<=>rb_meta($b->ID,'price'));
    if($f['sort']==='rating')usort($posts,fn($a,$b)=>rb_score($b->ID)[0]<=>rb_score($a->ID)[0]);
    return $posts;
}
function rb_can_manage($activity){
    return current_user_can('manage_options') || (rb_is_host() && get_current_user_id()==(int)get_post_field('post_author',$activity));
}
function rb_threads(){
    $args=['post_type'=>'rb_request','post_status'=>'private','numberposts'=>-1,'orderby'=>'modified'];
    if(!current_user_can('manage_options')){
        if(rb_is_host()){
            $args['post_parent__in']=get_posts(['post_type'=>'rb_activity','post_status'=>'any','author'=>get_current_user_id(),'fields'=>'ids','numberposts'=>-1]) ?: [-1];
        }else $args['author']=get_current_user_id();
    }
    return get_posts($args);
}
function rb_review_add($activity,$name,$stars,$body,$demo=false){
    $id=wp_insert_comment(['comment_post_ID'=>$activity,'comment_author'=>$name,'user_id'=>$demo?0:get_current_user_id(),
        'comment_type'=>'comment','comment_content'=>$body,'comment_approved'=>$demo?1:0]);
    if($id)add_comment_meta($id,'rb_stars',$stars);
    return $id;
}
add_filter('comments_open',fn($open,$id)=>get_post_type($id)==='rb_activity'?false:$open,10,2);
add_filter('show_admin_bar',fn($show)=>current_user_can('edit_posts') && $show);
add_action('admin_init',function(){
    if((rb_is_host() || in_array('rb_guest',wp_get_current_user()->roles,true)) && !current_user_can('edit_posts') && !wp_doing_ajax() && ($GLOBALS['pagenow']??'')!=='admin-post.php'){
        wp_safe_redirect(rb_url('account'));exit;
    }
});
require __DIR__.'/actions.php';
require __DIR__.'/admin.php';
add_action('rest_api_init',function(){
    register_rest_route('roambrio/v1','/spots/(?P<id>\d+)',[
        'methods'=>'GET','permission_callback'=>'__return_true',
        'callback'=>function($request){
            $id=absint($request['id']);
            $date=$request->get_param('date');
            if(get_post_type($id)!=='rb_activity'||get_post_status($id)!=='publish'||!is_string($date)||!rb_date_valid($date)){
                return new WP_Error('invalid_date','Check the listing and date.',['status'=>400]);
            }
            $response=new WP_REST_Response(['spots'=>rb_remaining($id,$date)]);
            $response->header('Cache-Control','no-store');
            return $response;
        }
    ]);
});
