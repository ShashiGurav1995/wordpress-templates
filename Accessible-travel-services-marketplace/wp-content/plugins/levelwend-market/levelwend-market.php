<?php
/*
Plugin Name: Levelwend Market
Description: Accessible travel services marketplace: traveller and provider accounts, measured access details, adapted stays, accessible transfers, step-free tours, equipment hire, travel assistants, booking requests and custom offers, private messages, access-accuracy reviews, reports and moderation.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: levelwend
*/
defined('ABSPATH') || exit;

// Category => [label, icon, pricing unit, credential needed on top of insurance ('' for none)].
const LVW_CATS=[
    'stays'=>['Adapted stays','bed-double','night',''],
    'transfers'=>['Accessible transfers','car-front','trip','phv'],
    'tours'=>['Step-free tours','route','person',''],
    'equipment'=>['Equipment hire','accessibility','day',''],
    'assist'=>['Travel assistants','hand-helping','hour','dbs'],
    'activities'=>['Adaptive activities','sailboat','person',''],
    'planning'=>['Trip planning','clipboard-list','plan',''],
];
// Unit => [singular, plural, quantity label, capacity label, highest quantity].
const LVW_UNITS=[
    'night'=>['night','nights','Nights','places to stay',14],
    'trip'=>['trip','trips','','vehicles a day',1],
    'person'=>['person','people','Guests','places per session',12],
    'day'=>['day','days','Days','items to hire',14],
    'hour'=>['hour','hours','Hours','bookings a day',10],
    'plan'=>['plan','plans','','calls a day',1],
];
// Units that hold a place on every date of the booking rather than on the start date only.
const LVW_RANGE_UNITS=['night','day'];
// Access features => [label, icon]. Travellers filter on these and save them in an access profile.
const LVW_FEATURES=[
    'step_free'=>['Step-free route','footprints'],
    'wheelchair'=>['Wheelchair accessible','accessibility'],
    'charging'=>['Wheelchair charging point','battery-charging'],
    'roll_in_shower'=>['Roll-in shower','shower-head'],
    'hoist'=>['Hoist available','move-vertical'],
    'toilet'=>['Accessible toilet','toilet'],
    'changing_places'=>['Changing Places toilet','bath'],
    'bsl'=>['BSL interpreter','hand'],
    'audio'=>['Audio description','audio-lines'],
    'loop'=>['Hearing loop','ear'],
    'quiet'=>['Quiet, sensory-friendly','brain'],
    'dog'=>['Assistance dogs welcome','dog'],
    'parking'=>['Blue Badge parking','square-parking'],
    'easy_read'=>['Easy Read information','book-open-text'],
];
// Credentials a provider can declare => [label, what to enter].
const LVW_CREDS=[
    'insurance'=>['Public liability insurance','Insurer and policy number'],
    'phv'=>['Private hire operator licence','Licensing council and licence number'],
    'dbs'=>['Enhanced DBS check','Certificate number and issue date'],
];
// Destination key => [name, region]. Prices are in pounds sterling.
const LVW_PLACES=[
    'bath'=>['Bath','Somerset'],
    'brighton'=>['Brighton','East Sussex'],
    'cardiff'=>['Cardiff','Wales'],
    'cornwall'=>['Cornwall','South West England'],
    'edinburgh'=>['Edinburgh','Scotland'],
    'lake-district'=>['Lake District','Cumbria'],
    'london'=>['London','England'],
    'york'=>['York','North Yorkshire'],
];
const LVW_DAYS=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
const LVW_MAX_LISTINGS=10;
const LVW_BOOK_DAYS=120;   // Requests can start this many days ahead.
const LVW_REPLY=['within an hour','within a few hours','within a day'];
const LVW_ACCURACY=['yes'=>'Accurate','mostly'=>'Mostly accurate','no'=>'Not accurate'];
const LVW_PAGES=[
    'services'=>'Find accessible travel services','destinations'=>'Accessible travel destinations','providers'=>'Accessible travel providers',
    'prices'=>'Accessible travel prices','compare'=>'Compare accessible travel services','reviews'=>'Traveller reviews',
    'how-booking-works'=>'How booking works','list-your-service'=>'List your accessible travel service',
    'saved'=>'Saved services','login'=>'Log in','join'=>'Sign up','account'=>'My account'
];

function lvw_register(){
    $caps=array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts',
        'delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts'],'lvw_moderate')
        +['create_posts'=>'do_not_allow'];
    $types=[
        'service'=>['Services','dashicons-location-alt'],
        'thread'=>['Bookings & messages','dashicons-format-chat'],
        'review'=>['Reviews','dashicons-star-filled'],
        'report'=>['Reports','dashicons-flag']
    ];
    foreach($types as $type=>[$label,$icon]){
        $public=$type==='service';
        register_post_type('lvw_'.$type,[
            'label'=>$label,'public'=>$public,'show_ui'=>true,'show_in_rest'=>false,'show_in_menu'=>'levelwend','delete_with_user'=>true,
            'rewrite'=>$public?['slug'=>'service','with_front'=>false]:false,'has_archive'=>false,
            'supports'=>in_array($type,['thread','report'],true)?['title']:['title','editor'],
            'capabilities'=>$caps,'map_meta_cap'=>false,'menu_icon'=>$icon
        ]);
    }
    // Provider profiles live at /provider/<name>/. Clear the cached structure in case a URL was built earlier in the request.
    $GLOBALS['wp_rewrite']->author_base='provider';
    $GLOBALS['wp_rewrite']->author_structure=null;
}
add_action('init','lvw_register');

register_activation_hook(__FILE__,function(){
    lvw_register();
    add_role('lvw_traveller','Traveller',['read'=>true]);
    add_role('lvw_provider','Provider',['read'=>true]);
    add_role('lvw_moderator','Moderator',['read'=>true,'lvw_moderate'=>true]);
    get_role('administrator')?->add_cap('lvw_moderate');
    foreach(LVW_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,'flush_rewrite_rules');

add_filter('show_admin_bar',fn($show)=>$show && current_user_can('lvw_moderate'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('lvw_moderate') || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(lvw_url('account'));
    exit;
});

function lvw_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null && $v!==[] && $v!==0)),$page?get_permalink($page):home_url('/'));
}
function lvw_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function lvw_query_list($key,$allowed){
    $v=$_GET[$key]??[];
    if(is_string($v))$v=explode(',',$v);
    if(!is_array($v))return [];
    $v=array_map(fn($x)=>is_string($x)?sanitize_key(wp_unslash($x)):'',$v);
    return array_values(array_filter($allowed,fn($a)=>in_array($a,$v,true)));
}
function lvw_posts($type,$args=[]){
    return get_posts($args+['post_type'=>'lvw_'.$type,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
}
function lvw_meta($post,$key){
    return get_post_meta(is_object($post)?$post->ID:$post,'_lvw_'.$key,true);
}
function lvw_set($post,$key,$value){
    update_post_meta(is_object($post)?$post->ID:$post,'_lvw_'.$key,wp_slash($value));
}
function lvw_umeta($uid,$key){
    return get_user_meta($uid,'lvw_'.$key,true);
}
function lvw_role($role,$uid=0){
    $user=$uid?get_userdata($uid):wp_get_current_user();
    return $user && in_array('lvw_'.$role,(array)$user->roles,true);
}
function lvw_is_provider($uid=0){ return lvw_role('provider',$uid); }
function lvw_provider_services($uid,$status=['publish','pending','draft']){
    return lvw_posts('service',['author'=>$uid,'post_status'=>$status,'order'=>'DESC']);
}
function lvw_live(){
    static $items;
    return $items??=lvw_posts('service');
}
function lvw_sample($post){ return (bool)lvw_meta($post,'sample'); }
function lvw_cat($p){ return LVW_CATS[lvw_meta($p,'cat')]??LVW_CATS['tours']; }
function lvw_unit($p){ return lvw_cat($p)[2]; }
function lvw_unit_word($unit,$n=1){ return LVW_UNITS[$unit][$n===1?0:1]; }
function lvw_place($p){ return LVW_PLACES[lvw_meta($p,'place')][0]??''; }
function lvw_business($uid){
    return lvw_umeta($uid,'business')?:get_the_author_meta('display_name',$uid);
}
function lvw_features($p){
    return array_values(array_intersect(array_keys(LVW_FEATURES),(array)lvw_meta($p,'features')));
}
// Minimum and maximum quantity a traveller can request for a service.
function lvw_qty_range($p){
    $unit=lvw_unit($p);
    $max=LVW_UNITS[$unit][4];
    if($unit==='person')$max=max(1,min((int)lvw_meta($p,'max')?:$max,(int)lvw_meta($p,'cap')));
    $min=in_array($unit,['night','hour'],true)?max(1,(int)lvw_meta($p,'min')):1;
    return [$min,max($min,$max)];
}
function lvw_media($post){
    $file=lvw_meta($post,'photo');
    if(!$file)return '';
    if(lvw_sample($post))return plugins_url('samples/'.basename($file),__FILE__);
    return $file;
}
function lvw_provider_photo($uid){
    $photo=lvw_umeta($uid,'photo');
    if($photo && lvw_umeta($uid,'sample'))return plugins_url('samples/'.basename($photo),__FILE__);
    return $photo;
}
function lvw_money($n){
    $n=(float)$n;
    return '£'.(floor($n)==$n?number_format($n):number_format($n,2));
}
function lvw_reviews($id=0){
    static $reviews;
    if(!isset($reviews)){
        $reviews=[0=>[]];
        $ids=wp_list_pluck(lvw_live(),'ID');
        foreach(lvw_posts('review',['order'=>'DESC']) as $r){
            if(in_array($r->post_parent,$ids,true))$reviews[0][]=$reviews[$r->post_parent][]=$r;
        }
    }
    return $reviews[$id]??[];
}
function lvw_rating($id){
    $reviews=lvw_reviews($id);
    $count=count($reviews);
    $sum=array_sum(array_map(fn($r)=>(int)lvw_meta($r,'stars'),$reviews));
    // Illustrative aggregates exist only on fictional sample services and never reach structured data.
    if($id && lvw_sample($id)){
        $extra=(int)lvw_meta($id,'sample_count');
        $count+=$extra;
        $sum+=$extra*(float)lvw_meta($id,'sample_rating');
    }
    return [$count?number_format($sum/$count,1):'New',$count];
}
// Share of reviewers who said the access details were accurate: [percent, answers].
function lvw_accuracy($id){
    $rows=lvw_reviews($id);
    $n=0;$yes=0.0;
    foreach($rows as $r){
        $a=lvw_meta($r,'accuracy');
        if(!isset(LVW_ACCURACY[$a]))continue;
        $n++;
        $yes+=$a==='yes'?1:($a==='mostly'?.5:0);
    }
    if($id && lvw_sample($id)){
        $extra=(int)lvw_meta($id,'sample_count');
        $n+=$extra;
        $yes+=$extra*(float)lvw_meta($id,'sample_accurate')/100;
    }
    return $n?[(int)round($yes/$n*100),$n]:[0,0];
}
function lvw_provider_rating($uid){
    $count=0;$sum=0;
    foreach(lvw_provider_services($uid,'publish') as $p){
        [$score,$n]=lvw_rating($p->ID);
        if($n){$count+=$n;$sum+=$n*(float)$score;}
    }
    return [$count?number_format($sum/$count,1):'New',$count];
}
function lvw_verified($uid){ return (bool)lvw_umeta($uid,'verified'); }
// A provider can list in a category once they've declared insurance and any credential the category needs.
function lvw_can_list($uid,$cat){
    $creds=(array)lvw_umeta($uid,'creds');
    $need=LVW_CATS[$cat][3]??'';
    return !empty($creds['insurance']) && (!$need || !empty($creds[$need]));
}
// Does a service suit an access profile: every needed feature, and a doorway at least as wide as the chair.
function lvw_fits($p,$needs,$width=0){
    if(array_diff($needs,lvw_features($p)))return false;
    $door=(int)lvw_meta($p,'door_cm');
    return !$width || !$door || $door>=$width;
}

function lvw_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function lvw_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input ? $d : null;
}
function lvw_date_label($date,$year=false){
    $d=lvw_date($date);
    return $d?$d->format($year?'D j M Y':'D j M'):'';
}
function lvw_hour_label($h){
    return sprintf('%02d:00',(int)$h);
}

/* Capacity.
 * Each service has a number of places per day (rooms, vehicles, seats, chairs, guides). Places taken on a
 * date live in one option row, raised with a single conditional UPDATE so two travellers can never take
 * the last place. Stays and hire hold a place on every date they cover; everything else on its start date.
 */
function lvw_cap_key($id,$date){ return 'lvw_cap_'.$id.'_'.$date; }
function lvw_taken($id,$date){ return (int)get_option(lvw_cap_key($id,$date),0); }
function lvw_free($p,$date){ return max(0,(int)lvw_meta($p,'cap')-lvw_taken($p->ID,$date)); }
function lvw_take($p,$date,$n){
    global $wpdb;
    $key=lvw_cap_key($p->ID,$date);
    add_option($key,0,'',false);
    $done=$wpdb->query($wpdb->prepare("UPDATE {$wpdb->options} SET option_value=CAST(option_value AS UNSIGNED)+%d WHERE option_name=%s AND CAST(option_value AS UNSIGNED)+%d<=%d",$n,$key,$n,(int)lvw_meta($p,'cap')));
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    wp_cache_delete('alloptions','options');
    return $done===1;
}
function lvw_give($id,$date,$n){
    global $wpdb;
    $key=lvw_cap_key($id,$date);
    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->options} SET option_value=GREATEST(0,CAST(option_value AS SIGNED)-%d) WHERE option_name=%s",$n,$key));
    wp_cache_delete($key,'options');
}
// Dates and places a request would hold: [Y-m-d => places].
function lvw_span($p,$date,$qty){
    $d=lvw_date($date);
    if(!$d)return [];
    $unit=lvw_unit($p);
    if(in_array($unit,LVW_RANGE_UNITS,true)){
        $out=[];
        for($i=0;$i<$qty;$i++)$out[$d->modify('+'.$i.' days')->format('Y-m-d')]=1;
        return $out;
    }
    return [$date=>$unit==='person'?$qty:1];
}
function lvw_day_open($p,$date){
    $d=lvw_date($date);
    if(!$d || !in_array($d->format('D'),(array)lvw_meta($p,'days'),true))return false;
    $today=lvw_now()->setTime(0,0);
    return $d>$today && $d<=$today->modify('+'.LVW_BOOK_DAYS.' days');
}
// Why a request can't go ahead, or '' when every date is open and has room.
function lvw_check($p,$date,$qty){
    [$min,$max]=lvw_qty_range($p);
    $unit=lvw_unit($p);
    if($qty<$min || $qty>$max)return $min===$max?'':($unit==='person'?'Choose between '.$min.' and '.$max.' guests.':'Choose between '.$min.' and '.$max.' '.lvw_unit_word($unit,2).'.');
    $span=lvw_span($p,$date,$qty);
    if(!$span)return 'Choose a date.';
    foreach($span as $day=>$n){
        if(!lvw_day_open($p,$day))return in_array($unit,LVW_RANGE_UNITS,true)
            ?'Every date of your '.($unit==='night'?'stay':'hire').' needs to be one the provider has open. '.lvw_date_label($day).' isn’t.'
            :'Choose one of the open dates shown in the calendar.';
        $free=lvw_free($p,$day);
        if($free<$n)return $free?'Only '.$free.' '.($unit==='person'?'place'.($free>1?'s are':' is'):'left').' available on '.lvw_date_label($day).'.':lvw_date_label($day).' is fully booked. Pick another date.';
    }
    return '';
}
// Next open dates with places left, for calendars and session chips: [Y-m-d => free places, or -1 when closed].
function lvw_calendar($p,$days=21){
    $out=[];
    $d=lvw_now()->setTime(0,0);
    for($i=1;$i<=$days;$i++){
        $day=$d->modify('+'.$i.' days')->format('Y-m-d');
        $out[$day]=lvw_day_open($p,$day)?lvw_free($p,$day):-1;
    }
    return $out;
}
function lvw_next_open($p){
    foreach(lvw_calendar($p,60) as $day=>$free)if($free>0)return $day;
    return '';
}
function lvw_total($p,$qty){
    $price=(float)lvw_meta($p,'price');
    return round(in_array(lvw_unit($p),['trip','plan'],true)?$price:$price*$qty,2);
}
function lvw_hold($thread){
    $p=get_post($thread->post_parent);
    if(!$p)return false;
    $span=lvw_span($p,lvw_meta($thread,'date'),(int)lvw_meta($thread,'qty'));
    $taken=[];
    foreach($span as $day=>$n){
        if(!lvw_take($p,$day,$n)){
            foreach($taken as $d=>$m)lvw_give($p->ID,$d,$m);
            return false;
        }
        $taken[$day]=$n;
    }
    lvw_set($thread,'held',$taken);
    return true;
}
function lvw_release($thread){
    if(!$thread || $thread->post_type!=='lvw_thread')return;
    $held=lvw_meta($thread,'held');
    // Deleting the hold first means a double submit can't give the places back twice.
    if(!$held || !delete_post_meta($thread->ID,'_lvw_held'))return;
    foreach((array)$held as $day=>$n)lvw_give($thread->post_parent,$day,(int)$n);
}
// Removes a photo a member uploaded. Sample photos live in the plugin and are never touched.
function lvw_delete_upload($url){
    $dir=wp_get_upload_dir();
    if(!$url || !str_starts_with($url,$dir['baseurl'].'/'))return;
    $path=realpath($dir['basedir'].substr($url,strlen($dir['baseurl'])));
    if($path && str_starts_with($path,realpath($dir['basedir'])) && is_file($path))wp_delete_file($path);
}
add_action('delete_user',fn($uid)=>lvw_delete_upload(lvw_umeta($uid,'photo')));
add_action('before_delete_post',function($id){
    $p=get_post($id);
    if(!$p)return;
    if($p->post_type==='lvw_thread')lvw_release($p);
    // A deleted service takes its conversations, reviews, reports, held dates and uploaded photo with it.
    if($p->post_type==='lvw_service'){
        global $wpdb;
        foreach(get_posts(['post_parent'=>$p->ID,'post_type'=>['lvw_thread','lvw_review','lvw_report'],'post_status'=>'any','numberposts'=>-1,'fields'=>'ids']) as $child)wp_delete_post($child,true);
        $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",$wpdb->esc_like('lvw_cap_'.$p->ID.'_').'%'));
        if(!lvw_sample($p))lvw_delete_upload(lvw_meta($p,'photo'));
    }
});
add_action('wp_trash_post',function($id){
    $p=get_post($id);
    if($p && $p->post_type==='lvw_thread' && in_array(lvw_meta($p,'state'),['Requested','Confirmed'],true)){
        lvw_set($id,'state','Cancelled');
        lvw_release($p);
    }
});

function lvw_transitions($thread,$is_provider){
    $state=lvw_meta($thread,'state');
    $started=($d=lvw_date(lvw_meta($thread,'date'))) && $d<=lvw_now()->setTime(0,0);
    if($is_provider){
        if($state==='Requested')return ['Confirmed'=>'Confirm booking','Declined'=>'Decline'];
        if($state==='Confirmed')return ($started?['Completed'=>'Mark as completed']:[])+['Cancelled'=>'Cancel booking'];
        return [];
    }
    if($state==='Requested' || ($state==='Confirmed' && !$started))return ['Cancelled'=>'Cancel booking'];
    return [];
}
function lvw_access($thread,$uid){
    return $uid && $thread && $thread->post_type==='lvw_thread' && $thread->post_status==='private' &&
        in_array($uid,[(int)$thread->post_author,(int)lvw_meta($thread,'provider')],true);
}
// Unread messages are counted per thread against the last count each participant opened.
function lvw_thread_ids($uid){
    $common=['post_status'=>'private','fields'=>'ids'];
    $ids=array_unique(array_merge(lvw_posts('thread',$common+['author'=>$uid]),lvw_posts('thread',$common+['meta_key'=>'_lvw_provider','meta_value'=>$uid])));
    rsort($ids);
    return $ids;
}
function lvw_unread($thread_id,$uid){
    $messages=get_post_meta($thread_id,'_lvw_message');
    $seen=(int)get_post_meta($thread_id,'_lvw_seen_'.$uid,true);
    $n=0;
    foreach(array_slice($messages,$seen) as $m)if((int)$m['uid']!==$uid)$n++;
    return $n;
}
function lvw_unread_total($uid){
    static $total=[];
    return $total[$uid]??=array_sum(array_map(fn($id)=>lvw_unread($id,$uid),lvw_thread_ids($uid)));
}
function lvw_notify($uid,$subject,$text,$url){
    $user=get_userdata($uid);
    if(!$user || str_ends_with($user->user_email,'.invalid'))return;
    wp_mail($user->user_email,'[Levelwend] '.$subject,$text."\n\n".$url);
}
function lvw_unchecked_providers(){
    return array_values(array_filter(get_users(['role'=>'lvw_provider']),fn($u)=>lvw_umeta($u->ID,'creds') && !lvw_verified($u->ID)
        && lvw_provider_services($u->ID,['publish','pending'])));
}
function lvw_moderation_counts(){
    $count=fn($type)=>count(lvw_posts($type,['post_status'=>'pending','fields'=>'ids']));
    return ['service'=>$count('service'),'review'=>$count('review'),'report'=>$count('report'),'provider'=>count(lvw_unchecked_providers())];
}

// Sample services stay out of the sitemap, and so do member accounts and private pages.
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='lvw_service')$args['meta_query']=[['key'=>'_lvw_sample','compare'=>'NOT EXISTS']];
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['saved','login','join','account']));
    return $args;
},10,2);
add_filter('wp_sitemaps_post_types',function($types){
    unset($types['post']);
    return $types;
});

add_action('add_meta_boxes',function(){
    foreach(['service','review','thread','report'] as $type){
        add_meta_box('lvw_details','Levelwend details',function($post){
            $keys=match($post->post_type){
                'lvw_service'=>['cat','place','price','cap','days','start','duration','min','max','features','door_cm','steps','bed_cm','chair_kg','terrain','statement','limits','includes','meeting','access_checked','reject_reason'],
                'lvw_review'=>['stars','accuracy','booking'],
                'lvw_report'=>['reason','reporter'],
                default=>['state','kind','provider','date','time','qty','total','offer','held']
            };
            if($post->post_parent)echo '<p><strong>Service</strong> <a href="'.esc_url(get_permalink($post->post_parent)).'">'.esc_html(get_the_title($post->post_parent)).'</a></p>';
            foreach($keys as $key){
                $v=lvw_meta($post,$key);
                if($v==='' || $v===[])continue;
                if(in_array($key,['provider','reporter'],true))$v=lvw_business((int)$v);
                if(in_array($key,['price','total'],true))$v=lvw_money($v);
                if($key==='cat')$v=LVW_CATS[$v][0]??$v;
                if($key==='place')$v=LVW_PLACES[$v][0]??$v;
                if($key==='start')$v=lvw_hour_label($v);
                if($key==='features')$v=array_map(fn($f)=>LVW_FEATURES[$f][0]??$f,(array)$v);
                if($key==='offer' && is_array($v))$v=lvw_date_label($v['date']??'').', quantity '.(int)($v['qty']??1).', '.lvw_money($v['total']??0);
                if($key==='held' && is_array($v))$v=array_map(fn($d,$n)=>$d.' ('.$n.')',array_keys($v),$v);
                if(is_array($v))$v=implode(', ',$v);
                echo '<p><strong>'.esc_html(ucfirst(str_replace('_',' ',$key))).'</strong> '.esc_html($v).'</p>';
            }
            if(lvw_sample($post))echo '<p>Fictional sample content.</p>';
            if(in_array($post->post_type,['lvw_service','lvw_review'],true))echo '<p>Use <a href="'.esc_url(admin_url('admin.php?page=levelwend')).'">Levelwend → Moderation</a> to approve, or to return it with a reason.</p>';
            foreach(get_post_meta($post->ID,'_lvw_message') as $m)echo '<p>'.esc_html($m['name'].', '.$m['date'].': '.$m['text']).'</p>';
        },'lvw_'.$type,'normal','high');
    }
});

require __DIR__.'/actions.php';
if(is_admin() || (defined('WP_CLI') && WP_CLI) || defined('LVW_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/demo.php';
}
