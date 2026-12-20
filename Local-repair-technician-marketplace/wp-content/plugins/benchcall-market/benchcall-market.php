<?php
/*
Plugin Name: Benchcall Market
Description: Local repair technician marketplace: technician profiles, repair listings, time-window bookings, custom quotes, private messages, repair confirmation, moderated reviews and reports.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: benchcall
*/
defined('ABSPATH') || exit;

const BCL_CITY='Austin, TX';
const BCL_CATEGORIES=[
    'Phones & tablets'=>'smartphone','Laptops & computers'=>'laptop','Home appliances'=>'washing-machine','TV & audio'=>'headphones',
    'Game consoles'=>'gamepad-2','Bikes & e-bikes'=>'bike','Watches & cameras'=>'watch','Coffee machines'=>'coffee'
];
// How the repair happens. The first two need the customer's address, shared only after the booking is confirmed.
const BCL_MODES=['At your place'=>'house','Pickup & return'=>'truck','Drop-off at the bench'=>'store','Video diagnosis'=>'video'];
const BCL_ADDRESS_MODES=['At your place','Pickup & return'];
const BCL_INCLUDES=[
    'Free diagnosis'=>'search-check','Parts included'=>'package','Same-day fix'=>'timer',
    'Data-safe handling'=>'shield','OEM-grade parts'=>'badge-check','Old parts recycled'=>'recycle'
];
// Each technician takes one job per time window. [start hour, label]
const BCL_WINDOWS=['Morning'=>[8,'Morning, 8 am–12 pm'],'Afternoon'=>[12,'Afternoon, 12–4 pm'],'Evening'=>[16,'Evening, 4–8 pm']];
const BCL_POLICIES=[
    'Flexible'=>'Free to cancel up to 2 hours before the time window.',
    'Moderate'=>'Free to cancel up to 24 hours before the time window.',
    'Firm'=>'Free to cancel up to 48 hours before the time window.'
];
const BCL_POLICY_HOURS=['Flexible'=>2,'Moderate'=>24,'Firm'=>48];
const BCL_WARRANTIES=[30,90,180,365];
const BCL_DAYS=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
const BCL_AREAS=['Downtown','East Austin','South Congress','Hyde Park','Mueller','Zilker','North Loop','Clarksville','Bouldin Creek','Crestview','Windsor Park','Travis Heights'];
const BCL_MULTI_FROM=3;
const BCL_MAX_ITEMS=10;
const BCL_HORIZON=60;
const BCL_MAX_SERVICES=6;
const BCL_SAME_DAY_GAP=2; // hours between booking and the start of a same-day window
const BCL_PAGES=[
    'repairs'=>'Find a repair technician','pricing'=>'Repair prices in Austin','compare'=>'Local repair vs mail-in vs DIY',
    'reviews'=>'Customer reviews','how-it-works'=>'How Benchcall works','fix-with-us'=>'Fix with Benchcall',
    'saved'=>'Saved repairs','login'=>'Log in','join'=>'Sign up','account'=>'My account'
];
const BCL_REPORT_REASONS=['The listing or technician isn’t as described','Safety concern','Pricing or payment problem','Spam or fake listing','Something else'];

function bcl_register(){
    $caps=array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts',
        'delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts'],'bcl_moderate')
        +['create_posts'=>'do_not_allow'];
    $types=[
        'service'=>['Repair listings','dashicons-admin-tools'],
        'job'=>['Jobs & messages','dashicons-format-chat'],
        'review'=>['Customer reviews','dashicons-star-filled'],
        'report'=>['Reports','dashicons-flag']
    ];
    foreach($types as $type=>[$label,$icon]){
        $public=$type==='service';
        register_post_type('bcl_'.$type,[
            'label'=>$label,'public'=>$public,'show_ui'=>true,'show_in_rest'=>false,'show_in_menu'=>'benchcall',
            'rewrite'=>$public?['slug'=>'repair','with_front'=>false]:false,'has_archive'=>false,'query_var'=>$public?'bcl_service':false,
            'supports'=>in_array($type,['job','report'],true)?['title']:['title','editor'],
            'capabilities'=>$caps,'map_meta_cap'=>false,'menu_icon'=>$icon,'delete_with_user'=>true
        ]);
    }
    // Technician profiles live at /tech/<name>/.
    $GLOBALS['wp_rewrite']->author_base='tech';
}
add_action('init','bcl_register');

register_activation_hook(__FILE__,function(){
    bcl_register();
    add_role('bcl_customer','Customer',['read'=>true]);
    add_role('bcl_tech','Technician',['read'=>true]);
    add_role('bcl_moderator','Moderator',['read'=>true,'bcl_moderate'=>true]);
    get_role('administrator')?->add_cap('bcl_moderate');
    foreach(BCL_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,'flush_rewrite_rules');

add_filter('show_admin_bar',fn($show)=>$show && current_user_can('bcl_moderate'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('bcl_moderate') || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(bcl_url('account'));
    exit;
});

function bcl_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null && $v!==[] && $v!==0)),$page?get_permalink($page):home_url('/'));
}
function bcl_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function bcl_query_list($key,$allowed){
    $v=$_GET[$key]??[];
    if(is_string($v))$v=[$v];
    if(!is_array($v))return [];
    $v=array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v);
    return array_values(array_filter($allowed,fn($a)=>in_array($a,$v,true)));
}
function bcl_posts($type,$args=[]){
    return get_posts($args+['post_type'=>'bcl_'.$type,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
}
function bcl_meta($post,$key){
    return get_post_meta(is_object($post)?$post->ID:$post,'_bcl_'.$key,true);
}
function bcl_set($post,$key,$value){
    update_post_meta(is_object($post)?$post->ID:$post,'_bcl_'.$key,wp_slash($value));
}
function bcl_role($role,$uid=0){
    $user=$uid?get_userdata($uid):wp_get_current_user();
    return $user && in_array('bcl_'.$role,(array)$user->roles,true);
}
function bcl_is_tech($uid=0){ return bcl_role('tech',$uid); }
function bcl_tech_services($uid,$status=['publish','pending','draft']){
    return bcl_posts('service',['author'=>$uid,'post_status'=>$status,'order'=>'DESC']);
}
function bcl_sample($post){ return (bool)bcl_meta($post,'sample'); }
function bcl_tech_sample($uid){ return (bool)get_user_meta($uid,'bcl_sample',true); }

function bcl_media($post){
    $file=bcl_meta($post,'photo');
    if(!$file)return '';
    if(bcl_sample($post))return plugins_url('samples/'.basename($file),__FILE__);
    return $file;
}
function bcl_tech_photo($uid){
    return bcl_tech_sample($uid)?'':get_user_meta($uid,'bcl_photo',true);
}
function bcl_money($n){
    $n=(float)$n;
    return '$'.(floor($n)==$n?number_format($n):number_format($n,2));
}
function bcl_needs_address($mode){ return in_array($mode,BCL_ADDRESS_MODES,true); }
// One price per device, a lower multi-device price from BCL_MULTI_FROM devices, plus a callout fee when the technician travels.
function bcl_quote($svc,$items,$mode=''){
    $items=max(1,(int)$items);
    $multi=(float)bcl_meta($svc,'multi_price');
    $use_multi=$multi && $items>=BCL_MULTI_FROM;
    $each=$use_multi?$multi:(float)bcl_meta($svc,'price');
    $callout=bcl_needs_address($mode)?(float)bcl_meta($svc,'callout'):0;
    return ['items'=>$items,'each'=>$each,'sub'=>round($each*$items,2),'callout'=>$callout,'total'=>round($each*$items+$callout,2),'multi'=>$use_multi];
}
function bcl_reviews($id=0){
    static $reviews;
    if(!isset($reviews)){
        $reviews=[0=>[]];
        $ids=wp_list_pluck(bcl_posts('service'),'ID');
        foreach(bcl_posts('review',['order'=>'DESC']) as $r){
            if(in_array($r->post_parent,$ids,true))$reviews[0][]=$reviews[$r->post_parent][]=$r;
        }
    }
    return $reviews[$id]??[];
}
function bcl_rating($id){
    $reviews=bcl_reviews($id);
    $count=count($reviews);
    $sum=array_sum(array_map(fn($r)=>(int)bcl_meta($r,'stars'),$reviews));
    // Illustrative aggregates exist only on fictional sample listings and never reach structured data.
    if(bcl_sample($id)){
        $extra=(int)bcl_meta($id,'sample_count');
        $count+=$extra;
        $sum+=$extra*(float)bcl_meta($id,'sample_rating');
    }
    return [$count?number_format($sum/$count,2):'New',$count];
}
function bcl_tech_rating($uid){
    $count=0;$sum=0;
    foreach(bcl_tech_services($uid,'publish') as $s){
        [$score,$n]=bcl_rating($s->ID);
        if($n){$count+=$n;$sum+=$n*(float)$score;}
    }
    return [$count?number_format($sum/$count,2):'New',$count];
}
// Jobs a technician has completed, plus the illustrative count on sample technicians.
function bcl_tech_jobs($uid){
    static $cache=[];
    return $cache[$uid]??=count(bcl_posts('job',['post_status'=>'private','fields'=>'ids','meta_query'=>[['key'=>'_bcl_tech','value'=>$uid],['key'=>'_bcl_state','value'=>'Completed']]]))
        +(int)get_user_meta($uid,'bcl_sample_jobs',true);
}
// Top Bench: a checked certificate, at least 20 reviews and a 4.9 average. Like an all-star host badge, it is earned, never bought.
function bcl_top_bench($uid){
    [$score,$count]=bcl_tech_rating($uid);
    return get_user_meta($uid,'bcl_verified',true) && $count>=20 && (float)$score>=4.9;
}
function bcl_access($job,$uid){
    return $uid && $job && $job->post_type==='bcl_job' && $job->post_status==='private' &&
        in_array($uid,[(int)$job->post_author,(int)bcl_meta($job,'tech')],true);
}
function bcl_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function bcl_today(){ return bcl_now()->setTime(0,0); }
function bcl_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input ? $d : null;
}
function bcl_window_start($date,$window){
    $d=bcl_date($date);
    return $d && isset(BCL_WINDOWS[$window])?$d->setTime(BCL_WINDOWS[$window][0],0):null;
}
function bcl_slot($tech,$date,$window){
    return 'bcl_slot_'.(int)$tech.'_'.$date.'_'.strtolower($window);
}
// A listing can be booked on its open days and windows, after its notice period, inside the booking horizon.
// With no notice period, same-day windows stay open until BCL_SAME_DAY_GAP hours before they start.
function bcl_bookable($svc,$date,$window){
    $d=bcl_date($date);
    if(!$d || !isset(BCL_WINDOWS[$window]))return false;
    if(!in_array($window,(array)bcl_meta($svc,'windows'),true))return false;
    if(!in_array($d->format('D'),(array)bcl_meta($svc,'days'),true))return false;
    if($d<bcl_today()->modify('+'.max(0,(int)bcl_meta($svc,'lead')).' days') || $d>bcl_today()->modify('+'.BCL_HORIZON.' days'))return false;
    return bcl_window_start($date,$window)>bcl_now()->modify('+'.BCL_SAME_DAY_GAP.' hours');
}
function bcl_available($svc,$date,$window){
    return bcl_bookable($svc,$date,$window) && !get_option(bcl_slot(get_post_field('post_author',$svc),$date,$window));
}
// Every taken or blocked window for one technician, in a single query.
function bcl_taken($tech){
    global $wpdb;
    static $cache=[];
    return $cache[$tech]??=array_flip($wpdb->get_col($wpdb->prepare("SELECT option_name FROM $wpdb->options WHERE option_name LIKE %s",$wpdb->esc_like('bcl_slot_'.(int)$tech.'_').'%')));
}
// Open windows per date for the booking calendar: ['Y-m-d'=>['Morning','Evening']].
function bcl_open_map($svc,$days=BCL_HORIZON){
    $tech=(int)get_post_field('post_author',$svc);
    $taken=bcl_taken($tech);
    $map=[];
    for($i=0;$i<=$days;$i++){
        $date=bcl_today()->modify("+$i days")->format('Y-m-d');
        $open=array_values(array_filter(array_keys(BCL_WINDOWS),fn($w)=>bcl_bookable($svc,$date,$w) && !isset($taken[bcl_slot($tech,$date,$w)])));
        if($open)$map[$date]=$open;
    }
    return $map;
}
function bcl_free_windows($svc,$date){
    return array_values(array_filter(array_keys(BCL_WINDOWS),fn($w)=>bcl_available($svc,$date,$w)));
}
function bcl_release($job){
    if(!$job || $job->post_type!=='bcl_job')return;
    $date=bcl_meta($job,'date');
    $key=bcl_slot(bcl_meta($job,'tech'),$date,bcl_meta($job,'window'));
    if($date && (int)get_option($key)===$job->ID)delete_option($key);
}
// Deleting a listing takes its jobs, reviews, reports and uploaded photo with it.
function bcl_upload_path($url){
    $up=wp_get_upload_dir();
    if(!$url || !str_starts_with($url,$up['baseurl'].'/'))return '';
    $path=realpath($up['basedir'].substr($url,strlen($up['baseurl'])));
    return $path && str_starts_with($path,realpath($up['basedir']))?$path:'';
}
add_action('before_delete_post',function($id){
    $p=get_post($id);
    if(!$p)return;
    if($p->post_type==='bcl_job')bcl_release($p);
    if($p->post_type!=='bcl_service')return;
    foreach(['job','review','report'] as $type){
        foreach(bcl_posts($type,['post_status'=>'any','post_parent'=>$id,'fields'=>'ids']) as $child)wp_delete_post($child,true);
    }
    if(!bcl_sample($p) && ($path=bcl_upload_path(bcl_meta($p,'photo'))))wp_delete_file($path);
});
add_action('delete_user',function($uid){
    if($path=bcl_upload_path(get_user_meta($uid,'bcl_photo',true)))wp_delete_file($path);
    foreach(bcl_posts('job',['post_status'=>'any','meta_key'=>'_bcl_tech','meta_value'=>$uid,'fields'=>'ids']) as $j)wp_delete_post($j,true);
});
add_action('wp_trash_post',function($id){
    $p=get_post($id);
    if($p && $p->post_type==='bcl_job' && bcl_meta($p,'state')==='Confirmed'){
        bcl_set($id,'state','Cancelled');
        bcl_release($p);
    }
});
function bcl_window_label($window){
    return BCL_WINDOWS[$window][1]??$window;
}
function bcl_job_label($job){
    $d=bcl_date(bcl_meta($job,'date'));
    if(!$d)return '';
    $items=(int)bcl_meta($job,'items');
    return $d->format('D, M j').', '.strtolower((string)bcl_meta($job,'window')).', '.$items.' device'.($items===1?'':'s');
}
function bcl_started($job){
    $start=bcl_window_start(bcl_meta($job,'date'),bcl_meta($job,'window'));
    return $start && $start<=bcl_now();
}
function bcl_transitions($state,$is_tech,$job){
    if($is_tech){
        if($state==='Requested')return ['Confirmed'=>'Accept job','Declined'=>'Decline'];
        if($state==='Offered')return ['Enquiry'=>'Withdraw quote'];
        if($state==='Confirmed')return (bcl_started($job)?['Repaired'=>'Mark repaired']:[])+['Cancelled'=>'Cancel job'];
        return [];
    }
    if($state==='Offered')return ['Confirmed'=>'Accept quote and book','Enquiry'=>'Decline quote'];
    if(in_array($state,['Requested','Confirmed'],true))return ['Cancelled'=>'Cancel booking'];
    if($state==='Repaired')return ['Completed'=>'Confirm it works','Confirmed'=>'It’s still faulty'];
    return [];
}
function bcl_late_cancel($job){
    $start=bcl_window_start(bcl_meta($job,'date'),bcl_meta($job,'window'));
    $svc=get_post($job->post_parent);
    if(!$start || !$svc)return false;
    return $start<bcl_now()->modify('+'.(BCL_POLICY_HOURS[bcl_meta($svc,'policy')]??2).' hours');
}
function bcl_warranty_until($job){
    $done=bcl_date((string)bcl_meta($job,'completed_on'));
    $days=(int)bcl_meta($job,'warranty');
    return $done && $days?$done->modify("+$days days"):null;
}
// Unread messages are counted per job against the last count each participant opened.
function bcl_job_ids($uid){
    $common=['post_status'=>'private','fields'=>'ids'];
    $ids=array_unique(array_merge(bcl_posts('job',$common+['author'=>$uid]),bcl_posts('job',$common+['meta_key'=>'_bcl_tech','meta_value'=>$uid])));
    rsort($ids);
    return $ids;
}
function bcl_unread($job_id,$uid){
    $messages=get_post_meta($job_id,'_bcl_message');
    $seen=(int)get_post_meta($job_id,'_bcl_seen_'.$uid,true);
    $n=0;
    foreach(array_slice($messages,$seen) as $m)if((int)$m['uid']!==$uid)$n++;
    return $n;
}
function bcl_unread_total($uid){
    static $total=[];
    return $total[$uid]??=array_sum(array_map(fn($id)=>bcl_unread($id,$uid),bcl_job_ids($uid)));
}
function bcl_notify($uid,$subject,$text,$url){
    $user=get_userdata($uid);
    if(!$user || str_ends_with($user->user_email,'.invalid'))return;
    wp_mail($user->user_email,'[Benchcall] '.$subject,$text."\n\n".$url);
}
function bcl_moderation_counts(){
    $count=fn($type)=>count(bcl_posts($type,['post_status'=>'pending','fields'=>'ids']));
    return ['service'=>$count('service'),'review'=>$count('review'),'report'=>$count('report')];
}
function bcl_median($values){
    if(!$values)return 0;
    sort($values);
    $n=count($values);
    return $n%2?$values[intdiv($n,2)]:($values[$n/2-1]+$values[$n/2])/2;
}
// Listed prices per category, for the price index and each listing's price check.
function bcl_category_prices(){
    static $by;
    if(isset($by))return $by;
    $by=[];
    foreach(bcl_posts('service') as $s)$by[bcl_meta($s,'category')][]=(float)bcl_meta($s,'price');
    return $by;
}

// Sample listings stay out of the sitemap, and so do member accounts and private pages.
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='bcl_service')$args['meta_query']=[['key'=>'_bcl_sample','compare'=>'NOT EXISTS']];
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['saved','login','join','account']));
    return $args;
},10,2);
add_filter('wp_sitemaps_post_types',function($types){
    unset($types['post']);
    return $types;
});

add_action('add_meta_boxes',function(){
    foreach(['service','review','job','report'] as $type){
        add_meta_box('bcl_details','Benchcall details',function($post){
            $keys=match($post->post_type){
                'bcl_service'=>['category','fixes','price','multi_price','callout','max_items','hours','warranty','lead','modes','windows','days','areas','includes','instant','policy','photo','reject_reason'],
                'bcl_review'=>['stars','job'],
                'bcl_report'=>['reason','reporter'],
                default=>['state','tech','date','window','mode','items','device','issue','total','warranty','completed_on','address']
            };
            if($post->post_parent)echo '<p><strong>Listing</strong> <a href="'.esc_url(get_permalink($post->post_parent)).'">'.esc_html(get_the_title($post->post_parent)).'</a></p>';
            foreach($keys as $key){
                $v=bcl_meta($post,$key);
                if($v==='' || $v===[] || $v===0)continue;
                echo '<p><strong>'.esc_html(ucfirst(str_replace('_',' ',$key))).'</strong> ';
                if(in_array($key,['tech','reporter'],true))$v=get_the_author_meta('display_name',(int)$v);
                if(in_array($key,['price','multi_price','callout','total'],true))$v=bcl_money($v);
                if($key==='instant')$v='Instant booking';
                if($key==='warranty')$v=$v.' days';
                if(is_array($v))$v=implode(', ',$v);
                if($key==='photo')echo '<a target="_blank" rel="noopener noreferrer" href="'.esc_url(bcl_media($post)).'">Open photo</a>';
                else echo nl2br(esc_html($v));
                echo '</p>';
            }
            if(bcl_sample($post))echo '<p>Fictional sample content.</p>';
            if(in_array($post->post_type,['bcl_service','bcl_review'],true))echo '<p>Use <a href="'.esc_url(admin_url('admin.php?page=benchcall')).'">Benchcall → Moderation</a> to approve, or to reject with a reason.</p>';
            foreach(get_post_meta($post->ID,'_bcl_message') as $m)echo '<p>'.esc_html($m['name'].', '.$m['date'].': '.$m['text']).'</p>';
        },'bcl_'.$type,'normal','high');
    }
});

require __DIR__.'/actions.php';
if(is_admin() || (defined('WP_CLI') && WP_CLI)){
    require __DIR__.'/admin.php';
    require __DIR__.'/demo.php';
}
