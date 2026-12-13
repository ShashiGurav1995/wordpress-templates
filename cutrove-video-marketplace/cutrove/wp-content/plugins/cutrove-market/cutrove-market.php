<?php
/*
Plugin Name: Cutrove Market
Description: Editor portfolios, bookings, private conversations and moderated reviews.
Version: 1.0.0
Requires PHP: 8.1
*/
defined('ABSPATH') || exit;

const CV_CATEGORIES = [
    'All editors'=>'layout-grid','YouTube'=>'youtube','Short-form'=>'smartphone',
    'Music videos'=>'music-2','Ads & promos'=>'megaphone','Weddings'=>'heart',
    'Podcasts'=>'mic','Gaming'=>'gamepad-2','Film & TV'=>'clapperboard','Sports'=>'trophy'
];
const CV_PAGES = ['editors'=>'Browse editors','pricing'=>'Video editing prices','reviews'=>'Video editor reviews','how-it-works'=>'Booking a video editor','saved'=>'Saved editors','login'=>'Log in','join'=>'Sign up','account'=>'Your workspace'];
function cv_register(){
    foreach(['editor'=>'Video editors','review'=>'Editor reviews','thread'=>'Conversations'] as $type=>$label){
        $public=$type==='editor';
        register_post_type('cv_'.$type,[
            'label'=>$label,'public'=>$public,'show_ui'=>true,'show_in_rest'=>false,
            'rewrite'=>$public?['slug'=>'editor','with_front'=>false]:false,
            'supports'=>$type==='thread'?[]:['title','editor'],
            'capabilities'=>array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts','delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts'],'manage_options')+['create_posts'=>'do_not_allow'],
            'map_meta_cap'=>false,
            'menu_icon'=>['editor'=>'dashicons-video-alt2','thread'=>'dashicons-format-chat','review'=>'dashicons-star-filled'][$type]
        ]);
    }
}
add_action('init','cv_register');
register_activation_hook(__FILE__,function(){
    cv_register();
    add_role('cv_buyer','Video buyer',['read'=>true]);
    add_role('cv_seller','Video editor',['read'=>true]);
    foreach(CV_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    flush_rewrite_rules();
});
add_filter('show_admin_bar',fn($show)=>current_user_can('manage_options') && $show);
function cv_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep($args),$page?get_permalink($page):home_url('/'));
}
function cv_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function cv_posts($type,$args=[]){
    return get_posts($args+['post_type'=>'cv_'.$type,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
}
function cv_meta($post,$key){
    return get_post_meta(is_object($post)?$post->ID:$post,'_cv_'.$key,true);
}
function cv_set($post,$key,$value){
    update_post_meta(is_object($post)?$post->ID:$post,'_cv_'.$key,wp_slash($value));
}
function cv_profile($uid){
    return cv_posts('editor',['author'=>$uid,'post_status'=>['publish','pending','draft'],'numberposts'=>1])[0]??null;
}
function cv_seller(){
    return in_array('cv_seller',wp_get_current_user()->roles,true);
}
function cv_reviews($id=0){
    static $reviews;
    if(!isset($reviews)){
        $reviews=[0=>[]];
        $ids=wp_list_pluck(cv_posts('editor'),'ID');
        foreach(cv_posts('review',['order'=>'DESC']) as $r){
            if(in_array($r->post_parent,$ids,true)){
                $reviews[0][]=$reviews[$r->post_parent][]=$r;
            }
        }
    }
    return $reviews[$id]??[];
}
function cv_rating($id){
    $reviews=cv_reviews($id);
    $count=count($reviews);
    $sum=array_sum(array_map(fn($r)=>(int)cv_meta($r,'stars'),$reviews));
    // Sample aggregates are illustrative and never used on member profiles.
    if(cv_meta($id,'sample')){
        $extra=(int)cv_meta($id,'sample_count');
        $count+=$extra;
        $sum+=$extra*(float)cv_meta($id,'sample_rating');
    }
    return [$count?number_format($sum/$count,1):'New',$count];
}
function cv_media($post,$field){
    $file=cv_meta($post,$field);
    if(!$file)return '';
    if(cv_meta($post,'sample'))return get_template_directory_uri().'/assets/'.basename($file);
    return $file;
}
function cv_access($thread,$uid){
    return $uid && $thread && $thread->post_type==='cv_thread' && $thread->post_status==='private' &&
        in_array($uid,[(int)$thread->post_author,(int)cv_meta($thread,'seller')],true);
}
function cv_transitions($state,$provider){
    if($provider)return match($state){
        'Requested'=>['Confirmed'=>'Confirm booking','Declined'=>'Decline'],
        'Confirmed'=>['Delivered'=>'Mark delivered'],default=>[]
    };
    return match($state){
        'Requested','Confirmed'=>['Cancelled'=>'Cancel booking'],
        'Delivered'=>['Completed'=>'Accept delivery'],default=>[]
    };
}
add_action('add_meta_boxes',function(){
    foreach(['editor','review','thread'] as $type){
        add_meta_box('cv_details','Cutrove details',function($post){
            $keys=match($post->post_type){
                'cv_editor'=>['category','service','city','price','days','software','photo','cover','video'],
                'cv_review'=>['stars','booking'],
                default=>['state','seller','deadline','price','service']
            };
            if($post->post_parent)echo '<p>Editor · '.esc_html(get_the_title($post->post_parent)).'</p>';
            foreach($keys as $key){
                $v=cv_meta($post,$key);
                if($v==='')continue;
                echo '<p><strong>'.esc_html(ucfirst($key)).'</strong> ';
                if(in_array($key,['cover','photo','video'],true))echo '<a target="_blank" rel="noopener noreferrer" href="'.esc_url(cv_media($post,$key)).'">Preview media</a>';
                else echo esc_html($v);
                echo '</p>';
            }
            if(cv_meta($post,'sample'))echo '<p>Fictional sample</p>';
            if($post->post_type!=='cv_thread')echo '<p>Publish to approve or save as draft to hide.</p>';
            foreach(get_post_meta($post->ID,'_cv_message') as $m)echo '<p>'.esc_html($m['name'].' · '.$m['date'].' — '.$m['text']).'</p>';
        },'cv_'.$type,'normal','high');
    }
});
require __DIR__.'/actions.php';
if(is_admin() || (defined('WP_CLI') && WP_CLI))require __DIR__.'/demo.php';
