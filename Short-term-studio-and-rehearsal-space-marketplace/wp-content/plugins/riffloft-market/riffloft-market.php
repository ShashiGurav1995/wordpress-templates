<?php
/**
 * Plugin Name: Riffloft Market
 * Description: Studio listings, host profiles, private conversations, hourly booking requests and moderated ratings.
 * Version: 1.0.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;

const RL_TYPES = ['Recording','Rehearsal','Photography','Dance','Podcast','Video'];
const RL_FEATURES = ['Wi-Fi','Air conditioning','Natural light','Soundproofing','Wheelchair access','Parking','Piano','Drum kit','Lighting kit','Mirrors','Microphones','Speakers'];

function rl_register() {
    register_post_type('rl_space', [
        'labels'=>['name'=>'Spaces','singular_name'=>'Space','edit_item'=>'Review space','all_items'=>'All spaces'],
        'public'=>true,'rewrite'=>['slug'=>'studio'],'menu_icon'=>'dashicons-format-audio',
        'supports'=>['title','editor','author','thumbnail','comments'],
        'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true
    ]);
    register_post_type('rl_thread',['public'=>false,'rewrite'=>false,'query_var'=>false,'label'=>'Conversations','can_export'=>false]);
}
add_action('init','rl_register');
register_activation_hook(__FILE__,function(){
    add_role('rl_guest','Creator',['read'=>true]);
    add_role('rl_host','Studio host',['read'=>true]);
    rl_register();
    flush_rewrite_rules(false);
});
add_filter('show_admin_bar',fn($show)=>get_stylesheet()==='riffloft'?false:$show);
add_filter('comments_open',fn($open,$id)=>get_post_type($id)==='rl_space' ? false : $open,10,2);
add_filter('ping_open',fn($open,$id)=>get_post_type($id)==='rl_space' ? false : $open,10,2);

function rl_host() {
    return in_array('rl_host',wp_get_current_user()->roles,true) || current_user_can('manage_options');
}
function rl_url($params=[]) {
    return add_query_arg($params,home_url('/'));
}
function rl_field($name,$default='') {
    $value=$_POST[$name] ?? $_GET[$name] ?? $default;
    return is_scalar($value) ? sanitize_text_field(wp_unslash((string)$value)) : $default;
}
function rl_data($id) {
    return (array)get_post_meta($id,'_rl_data',true) + [
        'area'=>'','city'=>'','type'=>'','rate'=>0,'guests'=>1,'features'=>[],'gear'=>'','open'=>8,'close'=>22,'image'=>''
    ];
}
function rl_image($id) {
    return get_the_post_thumbnail_url($id,'large') ?: plugins_url('images/'.intval(rl_data($id)['image']).'.jpg',__FILE__);
}
function rl_spaces($host=0,$private=false) {
    $args=['post_type'=>'rl_space','post_status'=>$private?['pending','publish','draft']:'publish','numberposts'=>-1,
           'orderby'=>['menu_order'=>'ASC','date'=>'DESC','ID'=>'DESC']];
    if($host) $args['author']=$host;
    return get_posts($args);
}
function rl_score($id) {
    $ratings=[];
    foreach(get_comments(['post_id'=>$id,'status'=>'approve','type'=>'comment']) as $c) {
        $stars=(int)get_comment_meta($c->comment_ID,'stars',true);
        if($stars) $ratings[]=$stars;
    }
    $data=rl_data($id);
    $count=count($ratings)+($data['samples']??0);
    return [$count ? round((array_sum($ratings)+($data['points']??0))/$count,2) : 0,$count];
}
function rl_threads($user=0,$space=0) {
    $args=['post_type'=>'rl_thread','numberposts'=>-1,'post_status'=>'private','orderby'=>'modified'];
    if($space) $args['post_parent']=$space;
    if($user) $args['meta_query']=['relation'=>'OR',['key'=>'_guest','value'=>$user],['key'=>'_host','value'=>$user]];
    return get_posts($args);
}
function rl_party($thread,$side) {
    return (int)get_post_meta($thread,'_'.$side,true);
}
function rl_reservation($id) {
    return get_post_meta($id,'_reservation',true) ?: [];
}
function rl_day($date) {
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$date,wp_timezone());
    return $d && $d->format('Y-m-d')===$date ? $d : false;
}
function rl_open($space,$date,$hour,$duration,$except=0) {
    $data=rl_data($space);
    $day=rl_day($date);
    if(!$day || $hour<$data['open'] || $hour+$duration>$data['close'] || $day->setTime($hour,0)<=current_datetime()) return false;
    foreach(rl_threads(0,$space) as $thread){
        if($thread->ID===$except) continue;
        $r=rl_reservation($thread->ID);
        if(($r['state']??'')==='Confirmed' && $r['date']===$date && $hour<$r['hour']+$r['duration'] && $hour+$duration>$r['hour']) return false;
    }
    return true;
}
function rl_available($id,$day) {
    $data=rl_data($id);
    for($h=$data['open'];$h<$data['close'];$h++) if(rl_open($id,$day,$h,1)) return true;
    return false;
}
require_once __DIR__.'/actions.php';
require_once __DIR__.'/moderation.php';