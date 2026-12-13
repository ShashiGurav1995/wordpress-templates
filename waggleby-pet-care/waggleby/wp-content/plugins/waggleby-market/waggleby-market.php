<?php
/*
Plugin Name: Waggleby Market
Description: Pet care listings, bookings, private conversations and moderated reviews.
Version: 1.0.0
Requires PHP: 8.1
*/
defined('ABSPATH') || exit;

const WGB_SERVICES=[
    'Dog walking'=>'walk','House sitting'=>'night','Drop-in visits'=>'visit','Boarding'=>'night','Day care'=>'day'
];
const WGB_DESCRIPTIONS=[
    'Dog walking'=>'A 30-minute walk near your home.',
    'House sitting'=>'Overnight care at your home.',
    'Drop-in visits'=>'A 30-minute check-in at your home.',
    'Boarding'=>'An overnight stay at the sitter’s home.',
    'Day care'=>'Daytime care at the sitter’s home.'
];
const WGB_DAYS=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
const WGB_AREAS=['Zilker','Hyde Park','East Austin','South Congress','Mueller','Clarksville','Allandale','Downtown','Travis Heights','Bouldin Creek','Rosedale','North Loop'];
const WGB_PAGES=['sitters'=>'Find a sitter','pricing'=>'Pet care pricing','reviews'=>'Pet sitter reviews','how-it-works'=>'Booking pet care','saved'=>'Saved sitters','login'=>'Log in','join'=>'Sign up','account'=>'My account'];
function wgb_register(){
    foreach(['sitter'=>'Pet sitters','review'=>'Care reviews','thread'=>'Conversations'] as $type=>$label){
        $public=$type==='sitter';
        register_post_type('wgb_'.$type,[
            'label'=>$label,'public'=>$public,'show_ui'=>true,'show_in_rest'=>false,
            'rewrite'=>$public?['slug'=>'sitter','with_front'=>false]:false,
            'supports'=>$type==='thread'?[]:['title','editor'],
            'capabilities'=>array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts','delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts'],'manage_options')+['create_posts'=>'do_not_allow'],
            'map_meta_cap'=>false,
            'menu_icon'=>['sitter'=>'dashicons-heart','thread'=>'dashicons-format-chat','review'=>'dashicons-star-filled'][$type]
        ]);
    }
}
add_action('init','wgb_register');
register_activation_hook(__FILE__,function(){
    wgb_register();
    add_role('wgb_buyer','Pet owner',['read'=>true]);
    add_role('wgb_seller','Pet sitter',['read'=>true]);
    foreach(WGB_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    flush_rewrite_rules();
});
add_filter('show_admin_bar',fn($show)=>current_user_can('manage_options') && $show);
function wgb_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep($args),$page?get_permalink($page):home_url('/'));
}
function wgb_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function wgb_posts($type,$args=[]){
    return get_posts($args+['post_type'=>'wgb_'.$type,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
}
function wgb_meta($post,$key){
    return get_post_meta(is_object($post)?$post->ID:$post,'_wgb_'.$key,true);
}
function wgb_set($post,$key,$value){
    update_post_meta(is_object($post)?$post->ID:$post,'_wgb_'.$key,wp_slash($value));
}
function wgb_profile($uid){
    return wgb_posts('sitter',['author'=>$uid,'post_status'=>['publish','pending','draft'],'numberposts'=>1])[0]??null;
}
function wgb_seller(){
    return in_array('wgb_seller',wp_get_current_user()->roles,true);
}
function wgb_reviews($id=0){
    static $reviews;
    if(!isset($reviews)){
        $reviews=[0=>[]];
        $ids=wp_list_pluck(wgb_posts('sitter'),'ID');
        foreach(wgb_posts('review',['order'=>'DESC']) as $r){
            if(in_array($r->post_parent,$ids,true)){
                $reviews[0][]=$reviews[$r->post_parent][]=$r;
            }
        }
    }
    return $reviews[$id]??[];
}
function wgb_rating($id){
    $reviews=wgb_reviews($id);
    $count=count($reviews);
    $sum=array_sum(array_map(fn($r)=>(int)wgb_meta($r,'stars'),$reviews));
    // Sample aggregates are illustrative and never used on member profiles.
    if(wgb_meta($id,'sample')){
        $extra=(int)wgb_meta($id,'sample_count');
        $count+=$extra;
        $sum+=$extra*(float)wgb_meta($id,'sample_rating');
    }
    return [$count?number_format($sum/$count,1):'New',$count];
}
function wgb_media($post,$field){
    $file=wgb_meta($post,$field);
    if(!$file)return '';
    if(wgb_meta($post,'sample'))return get_template_directory_uri().'/assets/'.basename($file);
    return $file;
}
function wgb_access($thread,$uid){
    return $uid && $thread && $thread->post_type==='wgb_thread' && $thread->post_status==='private' &&
        in_array($uid,[(int)$thread->post_author,(int)wgb_meta($thread,'seller')],true);
}
function wgb_rates($p,$pet=''){
    $rates=(array)wgb_meta($p,'rates');
    if($pet==='Cat')unset($rates['Dog walking']);
    asort($rates,SORT_NUMERIC);
    return $rates;
}
function wgb_date($input){
    if(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input ? $d : null;
}
// Each date is a service start. Two overnight dates represent two nights.
function wgb_dates($first,$last=''){
    $a=wgb_date($first);
    $b=wgb_date($last?:$first);
    if(!$a || !$b || $b<$a || $a->diff($b)->days>=31)return [];
    $dates=[];
    for($d=$a;$d<=$b;$d=$d->modify('+1 day'))$dates[$d->format('Y-m-d')]=$d->format('D');
    return $dates;
}
function wgb_slot($id,$date){
    return 'wgb_reserved_'.$id.'_'.$date;
}
function wgb_available($p,$dates){
    if(!$dates || array_key_first($dates)<current_time('Y-m-d'))return false;
    $days=wgb_meta($p,'days');
    foreach($dates as $date=>$day){
        if(!in_array($day,(array)$days,true) || get_option(wgb_slot($p->ID,$date)))return false;
    }
    return true;
}
function wgb_release($thread){
    if(!$thread || $thread->post_type!=='wgb_thread')return;
    foreach(wgb_meta($thread,'dates')?:[] as $date=>$day){
        $key=wgb_slot($thread->post_parent,$date);
        if((int)get_option($key)===$thread->ID)delete_option($key);
    }
}
add_action('before_delete_post',fn($id)=>wgb_release(get_post($id)));
add_action('wp_trash_post',function($id){
    $p=get_post($id);
    if($p && $p->post_type==='wgb_thread' && wgb_meta($p,'state')==='Confirmed'){
        wgb_set($id,'state','Cancelled');
        wgb_release($p);
    }
});
function wgb_period($thread){
    $dates=wgb_meta($thread,'dates');
    if(!$dates)return '';
    $first=wgb_date(array_key_first($dates));
    $last=wgb_date(array_key_last($dates));
    return $first->format('M j, Y').(count($dates)>1?' – '.$last->format('M j, Y'):'');
}
function wgb_transitions($state,$provider,$thread){
    if($provider){
        if($state==='Requested')return ['Confirmed'=>'Confirm booking','Declined'=>'Decline'];
        if($state==='Confirmed'){
            $last=array_key_last(wgb_meta($thread,'dates'));
            if(WGB_SERVICES[wgb_meta($thread,'service')]==='night')$last=wgb_date($last)->modify('+1 day')->format('Y-m-d');
            return ($last<=current_time('Y-m-d')?['Completed'=>'Mark complete']:[])+['Cancelled'=>'Cancel booking'];
        }
    }elseif(in_array($state,['Requested','Confirmed'],true))return ['Cancelled'=>'Cancel booking'];
    return [];
}
add_action('add_meta_boxes',function(){
    foreach(['sitter','review','thread'] as $type){
        add_meta_box('wgb_details','Waggleby details',function($post){
            $keys=match($post->post_type){
                'wgb_sitter'=>['area','experience','pets','rates','days','photo'],
                'wgb_review'=>['stars','booking'],
                default=>['state','seller','service','pet','dates','total']
            };
            if($post->post_parent)echo '<p>Sitter · '.esc_html(get_the_title($post->post_parent)).'</p>';
            foreach($keys as $key){
                $v=wgb_meta($post,$key);
                if($v==='')continue;
                echo '<p><strong>'.esc_html(ucfirst($key)).'</strong> ';
                if($key==='dates')$v=wgb_period($post);
                if($key==='rates')$v=implode(' · ',array_map(fn($service,$price)=>$service.' $'.$price,array_keys($v),$v));
                if(is_array($v))$v=implode(', ',$v);
                if($key==='photo')echo '<a target="_blank" rel="noopener noreferrer" href="'.esc_url(wgb_media($post,$key)).'">Preview media</a>';
                else echo esc_html($v);
                echo '</p>';
            }
            if(wgb_meta($post,'sample'))echo '<p>Fictional sample</p>';
            if($post->post_type!=='wgb_thread')echo '<p>Publish to approve or save as draft to hide.</p>';
            foreach(get_post_meta($post->ID,'_wgb_message') as $m)echo '<p>'.esc_html($m['name'].' · '.$m['date'].' — '.$m['text']).'</p>';
        },'wgb_'.$type,'normal','high');
    }
});
require __DIR__.'/actions.php';
if(is_admin() || (defined('WP_CLI') && WP_CLI))require __DIR__.'/demo.php';
