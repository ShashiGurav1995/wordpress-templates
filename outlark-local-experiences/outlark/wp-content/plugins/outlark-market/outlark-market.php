<?php
/**
 * Plugin Name: Outlark Market
 * Description: Local activities, guest and host accounts, enquiries, group bookings, private threads and moderated reviews for Outlark.
 * Version: 1.0.0
 * Requires PHP: 8.0
 */
defined('ABSPATH') || exit;
define('OL_MARKET', plugin_dir_url(__FILE__));

function ol_categories() {
    return ['Food & drink'=>'utensils-crossed','Outdoors'=>'mountain','Arts & culture'=>'landmark','Water sports'=>'waves','Workshops'=>'palette','Nightlife'=>'moon','Tours'=>'map'];
}
function ol_register(){
    register_post_type('ol_activity', [
        'labels'=>['name'=>'Experiences','singular_name'=>'Activity','add_new_item'=>'Add activity','edit_item'=>'Review activity'],
        'public'=>true, 'rewrite'=>['slug'=>'experience','with_front'=>false],
        'supports'=>['title','editor','thumbnail','comments','author'], 'menu_icon'=>'dashicons-store'
    ]);
    register_post_type('ol_request',['label'=>'Booking requests','public'=>false,'show_ui'=>false,'supports'=>['title','author']]);
}
add_action('init','ol_register');
function ol_activate(){
    add_role('ol_guest','Guest',['read'=>true]);
    add_role('ol_host','Experience host',['read'=>true]);
    ol_register();
    foreach(['pricing'=>'Experience pricing','reviews'=>'Experience reviews','booking'=>'How to book local experiences','account'=>'My account','activities'=>'Experience directory','saved'=>'Saved activities'] as $key=>$title){
        if(!get_post(get_option('ol_'.$key.'_page',-1))){
            $id=wp_insert_post(['post_title'=>$title,'post_name'=>'outlark-'.$key,'post_type'=>'page','post_status'=>'publish']);
            if($id) update_option('ol_'.$key.'_page',$id);
        }
    }
    flush_rewrite_rules();
}
register_activation_hook(__FILE__,'ol_activate');
function ol_url($key='activities',$args=[]){
    return add_query_arg(array_map('rawurlencode',$args), get_permalink(get_option('ol_'.$key.'_page')) ?: home_url('/'));
}
function ol_meta($id,$key){return get_post_meta($id,'_ol_'.$key,true);}
function ol_set($id,$key,$value){update_post_meta($id,'_ol_'.$key,wp_slash($value));}
function ol_is_host(){return in_array('ol_host',wp_get_current_user()->roles,true);}
function ol_photo($id){
    return get_the_post_thumbnail_url($id,'large') ?: OL_MARKET.'photos/'.(absint(ol_meta($id,'photo')) ?: 11).'.jpg';
}
function ol_reviews($id=0){
    $args=['post_type'=>'ol_activity','post_status'=>'publish','status'=>'approve','type'=>'comment'];
    if($id) $args['post_id']=$id;
    return array_filter(get_comments($args),fn($c)=>get_comment_meta($c->comment_ID,'ol_stars',true));
}
function ol_score($id){
    $stars=array_map(fn($c)=>(int)get_comment_meta($c->comment_ID,'ol_stars',true),ol_reviews($id));
    return [$stars ? round(array_sum($stars)/count($stars),1) : 0,count($stars)];
}
function ol_date_valid($date){
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$date,wp_timezone());
    return $d && $d->format('Y-m-d')===$date && $date>=current_time('Y-m-d');
}
// Each listing represents one recurring group, with its own capacity each day.
function ol_remaining($id,$date=''){
    $capacity=(int)ol_meta($id,'capacity');
    if(!$date)return $capacity;
    if(!ol_date_valid($date))return 0;
    $days=ol_meta($id,'days') ?: range(1,7);
    if(!in_array((int)wp_date('N',strtotime($date.' 12:00 UTC'),new DateTimeZone('UTC')),$days))return 0;
    $bookings=get_posts(['post_type'=>'ol_request','post_status'=>'private','post_parent'=>$id,'numberposts'=>-1,
        'meta_query'=>[['key'=>'_ol_date','value'=>$date],['key'=>'_ol_status','value'=>['Confirmed','Completed'],'compare'=>'IN']]]);
    foreach($bookings as $b)$capacity-=(int)ol_meta($b->ID,'guests');
    return max(0,$capacity);
}
function ol_activities($filters=[]){
    $posts=get_posts(['post_type'=>'ol_activity','numberposts'=>-1,'orderby'=>'menu_order ID','order'=>'ASC','post_status'=>'publish']);
    $f=array_merge(['category'=>'','city'=>'','trip_date'=>'','guests'=>1,'budget'=>'','rating'=>'','keywords'=>'','sort'=>''],$filters);
    $posts=array_filter($posts,function($p)use($f){
        $id=$p->ID;
        return (!$f['category'] || ol_meta($id,'category')===$f['category'])
            && (!$f['city'] || stripos(ol_meta($id,'city'),$f['city'])!==false)
            && ol_remaining($id,$f['trip_date'])>=max(1,(int)$f['guests'])
            && (!$f['budget'] || (float)ol_meta($id,'price')<=(float)$f['budget'])
            && (!$f['rating'] || ol_score($id)[0]>=(float)$f['rating'])
            && (!$f['keywords'] || stripos($p->post_title.' '.$p->post_content.' '.ol_meta($id,'host').' '.ol_meta($id,'category'),$f['keywords'])!==false);
    });
    if($f['sort']==='price')usort($posts,fn($a,$b)=>ol_meta($a->ID,'price')<=>ol_meta($b->ID,'price'));
    if($f['sort']==='rating')usort($posts,fn($a,$b)=>ol_score($b->ID)[0]<=>ol_score($a->ID)[0]);
    return $posts;
}
function ol_can_manage($activity){
    return current_user_can('manage_options') || (ol_is_host() && get_current_user_id()==(int)get_post_field('post_author',$activity));
}
function ol_threads(){
    $args=['post_type'=>'ol_request','post_status'=>'private','numberposts'=>-1,'orderby'=>'modified'];
    if(!current_user_can('manage_options')){
        if(ol_is_host()){
            $args['post_parent__in']=get_posts(['post_type'=>'ol_activity','post_status'=>'any','author'=>get_current_user_id(),'fields'=>'ids','numberposts'=>-1]) ?: [-1];
        }else $args['author']=get_current_user_id();
    }
    return get_posts($args);
}
function ol_review_add($activity,$name,$stars,$body,$demo=false){
    $id=wp_insert_comment(['comment_post_ID'=>$activity,'comment_author'=>$name,'user_id'=>$demo?0:get_current_user_id(),
        'comment_type'=>'comment','comment_content'=>$body,'comment_approved'=>$demo?1:0]);
    if($id)add_comment_meta($id,'ol_stars',$stars);
    return $id;
}
add_filter('comments_open',fn($open,$id)=>get_post_type($id)==='ol_activity'?false:$open,10,2);
add_filter('show_admin_bar',fn($show)=>current_user_can('edit_posts') && $show);
add_action('admin_init',function(){
    if(!current_user_can('edit_posts') && !wp_doing_ajax() && ($GLOBALS['pagenow']??'')!=='admin-post.php'){
        wp_safe_redirect(ol_url('account'));exit;
    }
});
require __DIR__.'/actions.php';
require __DIR__.'/admin.php';
add_action('rest_api_init',function(){
    register_rest_route('outlark/v1','/spots/(?P<id>\d+)',[
        'methods'=>'GET','permission_callback'=>'__return_true',
        'callback'=>function($request){
            $id=absint($request['id']);
            $date=$request->get_param('date');
            if(get_post_type($id)!=='ol_activity'||get_post_status($id)!=='publish'||!is_string($date)||!ol_date_valid($date)){
                return new WP_Error('invalid_date','Check the listing and date.',['status'=>400]);
            }
            $response=new WP_REST_Response(['spots'=>ol_remaining($id,$date)]);
            $response->header('Cache-Control','no-store');
            return $response;
        }
    ]);
});
