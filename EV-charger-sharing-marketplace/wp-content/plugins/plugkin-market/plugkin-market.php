<?php
/*
Plugin Name: Wattperch Market
Description: Neighbor-to-neighbor EV charger sharing: host listings, hourly bookings, private messages, moderated reviews and reports.
Version: 2.0.0
Requires PHP: 8.1
Text Domain: plugkin
*/
defined('ABSPATH') || exit;

const PKN_CONNECTORS=[
    'J1772'=>'J1772',
    'NACS'=>'NACS (Tesla)',
    'CCS1'=>'CCS1',
    'CHAdeMO'=>'CHAdeMO'
];
const PKN_LEVELS=['Level 2','DC fast'];
const PKN_ACCESS=['Driveway','Garage','Curbside','Private lot'];
const PKN_AMENITIES=[
    'Covered'=>'umbrella','Lit at night'=>'lightbulb','Cable provided'=>'cable','Solar powered'=>'sun',
    'Step-free'=>'accessibility','Wi-Fi'=>'wifi','Café nearby'=>'coffee'
];
const PKN_POLICIES=[
    'Flexible'=>'Cancel up to 1 hour before the session.',
    'Moderate'=>'Cancel up to 24 hours before the session.'
];
const PKN_DAYS=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
// Approximate neighborhood centers. Listing pins are offset so a home is never pinpointed.
const PKN_AREAS=[
    'Pearl District'=>[45.5290,-122.6820],'Alberta Arts'=>[45.5590,-122.6450],'Sellwood'=>[45.4650,-122.6530],
    'Hawthorne'=>[45.5120,-122.6300],'St. Johns'=>[45.5900,-122.7540],'Mississippi'=>[45.5500,-122.6760],
    'Laurelhurst'=>[45.5280,-122.6230],'Division'=>[45.5045,-122.6400],'Kenton'=>[45.5830,-122.6870],
    'Hollywood'=>[45.5350,-122.6200],'Mt. Tabor'=>[45.5120,-122.5940],'Goose Hollow'=>[45.5180,-122.6930]
];
const PKN_CITY='Portland, OR';
const PKN_MAX_HOURS=8;
const PKN_HORIZON=60;
const PKN_PAGES=[
    'chargers'=>'Find a charger','pricing'=>'EV charging prices','compare'=>'Compare charger types',
    'reviews'=>'Charger reviews','how-it-works'=>'How booking works','host'=>'Share your charger',
    'saved'=>'Saved chargers','login'=>'Log in','join'=>'Sign up','account'=>'My account'
];

function pkn_register(){
    $caps=array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts',
        'delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts'],'pkn_moderate')
        +['create_posts'=>'do_not_allow'];
    $types=[
        'charger'=>['Chargers','dashicons-car'],
        'thread'=>['Conversations','dashicons-format-chat'],
        'review'=>['Charger reviews','dashicons-star-filled'],
        'report'=>['Reports','dashicons-flag']
    ];
    foreach($types as $type=>[$label,$icon]){
        $public=$type==='charger';
        register_post_type('pkn_'.$type,[
            'label'=>$label,'public'=>$public,'show_ui'=>true,'show_in_rest'=>false,'show_in_menu'=>'plugkin',
            'rewrite'=>$public?['slug'=>'charger','with_front'=>false]:false,'has_archive'=>false,
            'supports'=>in_array($type,['thread','report'],true)?['title']:['title','editor'],
            'capabilities'=>$caps,'map_meta_cap'=>false,'menu_icon'=>$icon
        ]);
    }
    // Host profiles live at /host/<name>/.
    $GLOBALS['wp_rewrite']->author_base='host';
}
add_action('init','pkn_register');

register_activation_hook(__FILE__,function(){
    pkn_register();
    add_role('pkn_driver','Driver',['read'=>true]);
    add_role('pkn_host','Host',['read'=>true]);
    add_role('pkn_moderator','Moderator',['read'=>true,'pkn_moderate'=>true]);
    get_role('administrator')?->add_cap('pkn_moderate');
    foreach(PKN_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,'flush_rewrite_rules');

add_filter('show_admin_bar',fn($show)=>$show && current_user_can('pkn_moderate'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('pkn_moderate') || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(pkn_url('account'));
    exit;
});

function pkn_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null && $v!==[])),$page?get_permalink($page):home_url('/'));
}
function pkn_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function pkn_query_list($key,$allowed){
    $v=$_GET[$key]??[];
    if(is_string($v))$v=[$v];
    if(!is_array($v))return [];
    $v=array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v);
    return array_values(array_filter($allowed,fn($a)=>in_array($a,$v,true)));
}
function pkn_posts($type,$args=[]){
    return get_posts($args+['post_type'=>'pkn_'.$type,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
}
function pkn_meta($post,$key){
    return get_post_meta(is_object($post)?$post->ID:$post,'_pkn_'.$key,true);
}
function pkn_set($post,$key,$value){
    update_post_meta(is_object($post)?$post->ID:$post,'_pkn_'.$key,wp_slash($value));
}
function pkn_role($role,$uid=0){
    $user=$uid?get_userdata($uid):wp_get_current_user();
    return $user && in_array('pkn_'.$role,(array)$user->roles,true);
}
function pkn_is_host($uid=0){ return pkn_role('host',$uid); }
function pkn_host_chargers($uid,$status=['publish','pending','draft']){
    return pkn_posts('charger',['author'=>$uid,'post_status'=>$status,'order'=>'DESC']);
}
function pkn_sample($post){ return (bool)pkn_meta($post,'sample'); }

function pkn_media($post){
    $file=pkn_meta($post,'photo');
    if(!$file)return '';
    if(pkn_sample($post)){
        $name=basename($file);
        $illustrations=['charger0.webp'=>'portland-0.webp','charger2.webp'=>'portland-2.webp',
            'charger7.webp'=>'portland-7.webp','charger9.webp'=>'portland-9.webp'];
        return plugins_url('samples/'.($illustrations[$name]??$name),__FILE__);
    }
    return $file;
}
function pkn_host_photo($uid){
    $photo=get_user_meta($uid,'pkn_photo',true);
    if($photo && get_user_meta($uid,'pkn_sample',true))return '';
    return $photo;
}
function pkn_money($n){
    $n=(float)$n;
    return '$'.(floor($n)==$n?number_format($n):number_format($n,2));
}
function pkn_reviews($id=0){
    static $reviews;
    if(!isset($reviews)){
        $reviews=[0=>[]];
        $ids=wp_list_pluck(pkn_posts('charger'),'ID');
        foreach(pkn_posts('review',['order'=>'DESC']) as $r){
            if(in_array($r->post_parent,$ids,true))$reviews[0][]=$reviews[$r->post_parent][]=$r;
        }
    }
    return $reviews[$id]??[];
}
function pkn_rating($id){
    $reviews=pkn_reviews($id);
    $count=count($reviews);
    $sum=array_sum(array_map(fn($r)=>(int)pkn_meta($r,'stars'),$reviews));
    // Illustrative aggregates exist only on fictional sample listings and never reach structured data.
    if(pkn_sample($id)){
        $extra=(int)pkn_meta($id,'sample_count');
        $count+=$extra;
        $sum+=$extra*(float)pkn_meta($id,'sample_rating');
    }
    return [$count?number_format($sum/$count,2):'New',$count];
}
function pkn_host_rating($uid){
    $count=0;$sum=0;
    foreach(pkn_host_chargers($uid,'publish') as $c){
        [$score,$n]=pkn_rating($c->ID);
        if($n){$count+=$n;$sum+=$n*(float)$score;}
    }
    return [$count?number_format($sum/$count,2):'New',$count];
}
function pkn_access($thread,$uid){
    return $uid && $thread && $thread->post_type==='pkn_thread' && $thread->post_status==='private' &&
        in_array($uid,[(int)$thread->post_author,(int)pkn_meta($thread,'host')],true);
}
function pkn_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function pkn_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input ? $d : null;
}
function pkn_hour_label($h){
    $h=(int)$h;
    if($h===0 || $h===24)return 'midnight';
    if($h===12)return 'noon';
    return ($h%12).($h<12?' am':' pm');
}
function pkn_slot($id,$date,$hour){
    return 'pkn_slot_'.$id.'_'.$date.'_'.sprintf('%02d',$hour);
}
// A session is one or more whole hours inside the listing's daily window.
function pkn_session_ok($p,$date,$start,$hours){
    $d=pkn_date($date);
    $start=(int)$start;$hours=(int)$hours;
    if(!$d || $hours<1 || $hours>PKN_MAX_HOURS || $start<0 || $start>23)return false;
    $open=(int)pkn_meta($p,'open');$close=(int)pkn_meta($p,'close');
    if($start<$open || $start+$hours>$close)return false;
    if(!in_array($d->format('D'),(array)pkn_meta($p,'days'),true))return false;
    $begin=$d->setTime($start,0);
    $now=pkn_now();
    return $begin>$now && $begin<=$now->modify('+'.PKN_HORIZON.' days');
}
function pkn_available($p,$date,$start,$hours){
    if(!pkn_session_ok($p,$date,$start,$hours))return false;
    for($h=(int)$start;$h<(int)$start+(int)$hours;$h++){
        if(get_option(pkn_slot($p->ID,$date,$h)))return false;
    }
    return true;
}
// Free start hours for one date, used by the listing calendar.
function pkn_open_hours($p,$date,$duration=1){
    $free=[];
    for($h=(int)pkn_meta($p,'open');$h<(int)pkn_meta($p,'close');$h++){
        if(pkn_available($p,$date,$h,$duration))$free[]=$h;
    }
    return $free;
}
// Only publish free start hours. Booking still rechecks and reserves each hour on submission.
add_action('rest_api_init',function(){
    register_rest_route('wattperch/v1','/chargers/(?P<id>[0-9]+)/starts',[
        'methods'=>WP_REST_Server::READABLE,
        'permission_callback'=>'__return_true',
        'args'=>[
            'date'=>['required'=>true,'type'=>'string','validate_callback'=>fn($value)=>(bool)pkn_date($value)],
            'hours'=>['required'=>true,'type'=>'integer','minimum'=>1,'maximum'=>PKN_MAX_HOURS]
        ],
        'callback'=>function($request){
            $charger=get_post((int)$request['id']);
            if(!$charger || $charger->post_type!=='pkn_charger' || $charger->post_status!=='publish'){
                return new WP_Error('unavailable','Charger unavailable.',['status'=>404]);
            }
            $starts=pkn_open_hours($charger,$request['date'],(int)$request['hours']);
            return new WP_REST_Response($starts,200,['Cache-Control'=>'no-store']);
        }
    ]);
});
function pkn_release($thread){
    if(!$thread || $thread->post_type!=='pkn_thread')return;
    $date=pkn_meta($thread,'date');
    $start=(int)pkn_meta($thread,'start');
    for($h=$start;$date && $h<$start+(int)pkn_meta($thread,'hours');$h++){
        $key=pkn_slot($thread->post_parent,$date,$h);
        if((int)get_option($key)===$thread->ID)delete_option($key);
    }
}
add_action('before_delete_post',fn($id)=>pkn_release(get_post($id)));
add_action('wp_trash_post',function($id){
    $p=get_post($id);
    if($p && $p->post_type==='pkn_thread' && pkn_meta($p,'state')==='Confirmed'){
        pkn_set($id,'state','Cancelled');
        pkn_release($p);
    }
});
function pkn_session_label($thread){
    $d=pkn_date(pkn_meta($thread,'date'));
    if(!$d)return '';
    $start=(int)pkn_meta($thread,'start');
    return $d->format('D, M j').', '.pkn_hour_label($start).' to '.pkn_hour_label($start+(int)pkn_meta($thread,'hours'));
}
function pkn_session_end($thread){
    $d=pkn_date(pkn_meta($thread,'date'));
    return $d?$d->setTime((int)pkn_meta($thread,'start'),0)->modify('+'.(int)pkn_meta($thread,'hours').' hours'):null;
}
function pkn_transitions($state,$is_host,$thread){
    if($is_host){
        if($state==='Requested')return ['Confirmed'=>'Confirm booking','Declined'=>'Decline'];
        if($state==='Confirmed'){
            $end=pkn_session_end($thread);
            return ($end && $end<=pkn_now()?['Completed'=>'Mark session complete']:[])+['Cancelled'=>'Cancel booking'];
        }
    }elseif(in_array($state,['Requested','Confirmed'],true))return ['Cancelled'=>'Cancel booking'];
    return [];
}
// Unread messages are counted per thread against the last count each participant opened.
function pkn_thread_ids($uid){
    $common=['post_status'=>'private','fields'=>'ids'];
    $ids=array_unique(array_merge(pkn_posts('thread',$common+['author'=>$uid]),pkn_posts('thread',$common+['meta_key'=>'_pkn_host','meta_value'=>$uid])));
    rsort($ids);
    return $ids;
}
function pkn_unread($thread_id,$uid){
    $messages=get_post_meta($thread_id,'_pkn_message');
    $seen=(int)get_post_meta($thread_id,'_pkn_seen_'.$uid,true);
    $mine=0;
    foreach(array_slice($messages,$seen) as $m)if((int)$m['uid']!==$uid)$mine++;
    return $mine;
}
function pkn_unread_total($uid){
    static $total=[];
    return $total[$uid]??=array_sum(array_map(fn($id)=>pkn_unread($id,$uid),pkn_thread_ids($uid)));
}
function pkn_notify($uid,$subject,$text,$url){
    $user=get_userdata($uid);
    if(!$user || str_ends_with($user->user_email,'.invalid'))return;
    wp_mail($user->user_email,'[Wattperch] '.$subject,$text."\n\n".$url);
}
function pkn_moderation_counts(){
    $count=fn($type)=>count(pkn_posts($type,['post_status'=>'pending','fields'=>'ids']));
    return ['charger'=>$count('charger'),'review'=>$count('review'),'report'=>$count('report')];
}

// Sample listings stay out of the sitemap, and so do member accounts.
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='pkn_charger')$args['meta_query']=[['key'=>'_pkn_sample','compare'=>'NOT EXISTS']];
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['saved','login','join','account']));
    return $args;
},10,2);
add_filter('wp_sitemaps_post_types',function($types){
    unset($types['post']);
    return $types;
});

add_action('add_meta_boxes',function(){
    foreach(['charger','review','thread','report'] as $type){
        add_meta_box('pkn_details','Wattperch details',function($post){
            $keys=match($post->post_type){
                'pkn_charger'=>['area','access','level','kw','connectors','rate','open','close','days','amenities','instant','policy','address','arrival','photo','reject_reason'],
                'pkn_review'=>['stars','booking'],
                'pkn_report'=>['reason','reporter'],
                default=>['state','host','connector','vehicle','date','start','hours','total']
            };
            if($post->post_parent)echo '<p><strong>Charger</strong> <a href="'.esc_url(get_permalink($post->post_parent)).'">'.esc_html(get_the_title($post->post_parent)).'</a></p>';
            foreach($keys as $key){
                $v=pkn_meta($post,$key);
                if($v==='' || $v===[])continue;
                echo '<p><strong>'.esc_html(ucfirst(str_replace('_',' ',$key))).'</strong> ';
                if(in_array($key,['host','reporter'],true))$v=get_the_author_meta('display_name',(int)$v);
                if($key==='rate' || $key==='total')$v=pkn_money($v);
                if(in_array($key,['open','close','start'],true))$v=pkn_hour_label($v);
                if($key==='instant')$v='Instant booking';
                if(is_array($v))$v=implode(', ',$v);
                if($key==='photo')echo '<a target="_blank" rel="noopener noreferrer" href="'.esc_url(pkn_media($post)).'">Open photo</a>';
                else echo esc_html($v);
                echo '</p>';
            }
            if(pkn_sample($post))echo '<p>Fictional sample content.</p>';
            if(in_array($post->post_type,['pkn_charger','pkn_review'],true))echo '<p>Use <a href="'.esc_url(admin_url('admin.php?page=plugkin')).'">Wattperch → Moderation</a> to approve or reject with a reason.</p>';
            foreach(get_post_meta($post->ID,'_pkn_message') as $m)echo '<p>'.esc_html($m['name'].', '.$m['date'].': '.$m['text']).'</p>';
        },'pkn_'.$type,'normal','high');
    }
});

require __DIR__.'/actions.php';
if(is_admin() || (defined('WP_CLI') && WP_CLI)){
    require __DIR__.'/admin.php';
    require __DIR__.'/demo.php';
}
