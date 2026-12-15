<?php
/*
Plugin Name: Tuckleaf Market
Description: Sustainable packaging supplier marketplace: supplier profiles with checked certificates, packaging listings with volume price tiers, sample requests, bookable packaging services, private messages, moderated reviews and reports.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: tuckleaf
*/
defined('ABSPATH') || exit;

// Packaging categories: key => [label, icon].
const TKL_CATEGORIES=[
    'mailers'=>['Mailers & envelopes','mail'],
    'boxes'=>['Boxes & cartons','package'],
    'fill'=>['Void fill & wrap','layers'],
    'food'=>['Food service','utensils-crossed'],
    'inserts'=>['Inserts & trays','boxes'],
    'jars'=>['Jars, tins & bottles','flask-conical'],
    'pouches'=>['Bags & pouches','shopping-bag'],
    'reuse'=>['Reusable & returnable','repeat'],
];
// Bookable services: key => [label, icon].
const TKL_SERVICES=[
    'design'=>['Packaging design','pen-tool'],
    'prototype'=>['Prototyping','ruler'],
    'audit'=>['Footprint audits','clipboard-check'],
    'switch'=>['Switch-over planning','recycle'],
];
const TKL_MATERIALS=['Kraft paper','Recycled corrugated','Molded fiber','Sugarcane bagasse','Glass','Aluminium','Stainless steel','Plant-based film','Recycled plastic'];
// End of life: key => [label, icon, certificate a supplier must hold to make the claim, or ''].
const TKL_END=[
    'recyclable'=>['Curbside recyclable','recycle',''],
    'industrial'=>['Industrial compostable','factory','BPI Certified Compostable'],
    'home'=>['Home compostable','sprout','TÜV OK compost HOME'],
    'reusable'=>['Reusable or returnable','repeat',''],
];
const TKL_FSC='FSC Chain of Custody';
const TKL_CERTS=[
    'FSC Chain of Custody'=>'Paper and board traced back to responsibly managed forests. Needed to call a listing FSC certified.',
    'BPI Certified Compostable'=>'Biodegradable Products Institute certification to ASTM D6400 or D6868. Needed to claim industrial compostable.',
    'TÜV OK compost HOME'=>'TÜV Austria certification that the item breaks down in a home compost heap. Needed to claim home compostable.',
    'How2Recycle member'=>'Standard on-pack recycling labels for the US and Canada.',
    'Cradle to Cradle Certified'=>'Material health, circularity, clean energy, water and social fairness.',
    'B Corp'=>'Certified B Corporation, assessed on social and environmental performance.',
];
const TKL_TYPES=['Manufacturer','Converter','Distributor','Design studio','Consultant'];
// State => region, for the "ships from" filter.
const TKL_STATES=[
    'AL'=>'South','AK'=>'West','AZ'=>'West','AR'=>'South','CA'=>'West','CO'=>'West','CT'=>'Northeast','DE'=>'South','DC'=>'South','FL'=>'South',
    'GA'=>'South','HI'=>'West','ID'=>'West','IL'=>'Midwest','IN'=>'Midwest','IA'=>'Midwest','KS'=>'Midwest','KY'=>'South','LA'=>'South','ME'=>'Northeast',
    'MD'=>'South','MA'=>'Northeast','MI'=>'Midwest','MN'=>'Midwest','MS'=>'South','MO'=>'Midwest','MT'=>'West','NE'=>'Midwest','NV'=>'West','NH'=>'Northeast',
    'NJ'=>'Northeast','NM'=>'West','NY'=>'Northeast','NC'=>'South','ND'=>'Midwest','OH'=>'Midwest','OK'=>'South','OR'=>'West','PA'=>'Northeast','RI'=>'Northeast',
    'SC'=>'South','SD'=>'Midwest','TN'=>'South','TX'=>'South','UT'=>'West','VT'=>'Northeast','VA'=>'South','WA'=>'West','WV'=>'South','WI'=>'Midwest','WY'=>'West'
];
const TKL_REGIONS=['West','Midwest','South','Northeast'];
// Fulfilment => [label, fixed fee or null when the listing sets the fee].
const TKL_FULFIL=[
    'parcel'=>['Parcel shipping',null],
    'freight'=>['Pallet freight, quoted after confirming',0],
    'pickup'=>['Pick up from the warehouse',0],
];
const TKL_MODES=['video'=>'Video call','onsite'=>'On site'];
const TKL_DAYS=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
const TKL_MAX_LISTINGS=15;
const TKL_MAX_UNITS=200000;
const TKL_BOOK_DAYS=45;   // Services can be booked this far ahead.
const TKL_REPLY=['within an hour','within a few hours','within a day'];
const TKL_PAGES=[
    'shop'=>'Shop sustainable packaging','services'=>'Book a packaging pro','suppliers'=>'Packaging suppliers',
    'prices'=>'Sustainable packaging price guide','compare'=>'Compare packaging suppliers','reviews'=>'Buyer reviews',
    'certifications'=>'Packaging certifications we check','how-it-works'=>'How buying works','sell'=>'Sell on Tuckleaf',
    'saved'=>'Saved packaging','login'=>'Log in','join'=>'Sign up','account'=>'My account'
];

function tkl_register(){
    $caps=array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts',
        'delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts'],'tkl_moderate')
        +['create_posts'=>'do_not_allow'];
    $types=[
        'item'=>['Listings','dashicons-archive'],
        'thread'=>['Orders & messages','dashicons-format-chat'],
        'review'=>['Buyer reviews','dashicons-star-filled'],
        'report'=>['Reports','dashicons-flag']
    ];
    foreach($types as $type=>[$label,$icon]){
        $public=$type==='item';
        register_post_type('tkl_'.$type,[
            'label'=>$label,'public'=>$public,'show_ui'=>true,'show_in_rest'=>false,'show_in_menu'=>'tuckleaf','delete_with_user'=>true,
            'rewrite'=>$public?['slug'=>'packaging','with_front'=>false]:false,'has_archive'=>false,
            'supports'=>in_array($type,['thread','report'],true)?['title']:['title','editor'],
            'capabilities'=>$caps,'map_meta_cap'=>false,'menu_icon'=>$icon
        ]);
    }
    // Supplier profiles live at /supplier/<name>/.
    $GLOBALS['wp_rewrite']->author_base='supplier';
}
add_action('init','tkl_register');

register_activation_hook(__FILE__,function(){
    tkl_register();
    add_role('tkl_buyer','Buyer',['read'=>true]);
    add_role('tkl_supplier','Supplier',['read'=>true]);
    add_role('tkl_moderator','Moderator',['read'=>true,'tkl_moderate'=>true]);
    get_role('administrator')?->add_cap('tkl_moderate');
    foreach(TKL_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,'flush_rewrite_rules');

add_filter('show_admin_bar',fn($show)=>$show && current_user_can('tkl_moderate'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('tkl_moderate') || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(tkl_url('account'));
    exit;
});

function tkl_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null && $v!==[])),$page?get_permalink($page):home_url('/'));
}
function tkl_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function tkl_query_list($key,$allowed){
    $v=$_GET[$key]??[];
    if(is_string($v))$v=[$v];
    if(!is_array($v))return [];
    $v=array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v);
    return array_values(array_filter($allowed,fn($a)=>in_array($a,$v,true)));
}
function tkl_posts($type,$args=[]){
    return get_posts($args+['post_type'=>'tkl_'.$type,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
}
function tkl_meta($post,$key){
    return get_post_meta(is_object($post)?$post->ID:$post,'_tkl_'.$key,true);
}
function tkl_set($post,$key,$value){
    update_post_meta(is_object($post)?$post->ID:$post,'_tkl_'.$key,wp_slash($value));
}
function tkl_umeta($uid,$key){
    return get_user_meta($uid,'tkl_'.$key,true);
}
function tkl_role($role,$uid=0){
    $user=$uid?get_userdata($uid):wp_get_current_user();
    return $user && in_array('tkl_'.$role,(array)$user->roles,true);
}
function tkl_is_supplier($uid=0){ return tkl_role('supplier',$uid); }
function tkl_supplier_items($uid,$status=['publish','pending','draft']){
    return tkl_posts('item',['author'=>$uid,'post_status'=>$status,'order'=>'DESC']);
}
function tkl_live_items(){
    static $items;
    return $items??=tkl_posts('item');
}
function tkl_sample($post){ return (bool)tkl_meta($post,'sample'); }
function tkl_is_service($post){ return tkl_meta($post,'kind')==='service'; }
function tkl_company($uid){
    return tkl_umeta($uid,'company')?:get_the_author_meta('display_name',$uid);
}
function tkl_place($uid){
    $city=tkl_umeta($uid,'city');$state=tkl_umeta($uid,'state');
    return trim($city.($city && $state?', ':'').$state);
}
function tkl_region($uid){ return TKL_STATES[tkl_umeta($uid,'state')]??''; }
function tkl_verified($uid){ return (bool)tkl_umeta($uid,'verified'); }
function tkl_certs($uid){ $c=tkl_umeta($uid,'certs'); return is_array($c)?$c:[]; }

function tkl_media($post){
    $file=tkl_meta($post,'photo');
    if(!$file)return '';
    if(tkl_sample($post))return plugins_url('samples/'.basename($file),__FILE__);
    return $file;
}
function tkl_supplier_photo($uid){
    $photo=tkl_umeta($uid,'photo');
    if($photo && tkl_umeta($uid,'sample'))return plugins_url('samples/'.basename($photo),__FILE__);
    return $photo;
}
function tkl_money($n,$cents=false){
    $n=(float)$n;
    if($cents || ($n<10 && floor($n)!=$n))return '$'.number_format($n,2);
    return '$'.(floor($n)==$n?number_format($n):number_format($n,2));
}
function tkl_num($n){ return number_format((int)$n); }

/* Volume price tiers.
 * A product stores up to four [minimum quantity, unit price] tiers. The first tier's quantity is the minimum order.
 * Ordering more never costs more per unit, so tiers must rise in quantity and fall in price.
 */
function tkl_tiers($p){
    $t=tkl_meta($p,'tiers');
    if(!is_array($t))return [];
    $t=array_values(array_filter($t,fn($r)=>is_array($r) && count($r)===2 && (int)$r[0]>0 && (float)$r[1]>0));
    usort($t,fn($a,$b)=>(int)$a[0]<=>(int)$b[0]);
    return array_map(fn($r)=>[(int)$r[0],(float)$r[1]],$t);
}
function tkl_moq($p){ $t=tkl_tiers($p); return $t?$t[0][0]:0; }
function tkl_unit_price($p,$qty){
    $price=null;
    foreach(tkl_tiers($p) as [$min,$each])if($qty>=$min)$price=$each;
    return $price;
}
function tkl_from($p){
    if(tkl_is_service($p))return (float)tkl_meta($p,'rate');
    $t=tkl_tiers($p);
    return $t?$t[0][1]:0.0;
}
// The comparison basis across the site: the unit price for an order of 1,000, or the minimum order if that is larger.
function tkl_at_1k($p){
    if(tkl_is_service($p))return 0.0;
    return (float)tkl_unit_price($p,max(1000,tkl_moq($p)));
}
function tkl_best($p){ $t=tkl_tiers($p); return $t?end($t)[1]:0.0; }
function tkl_case($p){ return max(1,(int)tkl_meta($p,'case_pack')); }
function tkl_ship_fee($p,$fulfil){
    if(!isset(TKL_FULFIL[$fulfil]))return 0.0;
    return TKL_FULFIL[$fulfil][1]??(float)tkl_meta($p,'ship_fee');
}

function tkl_reviews($id=0){
    static $reviews;
    if(!isset($reviews)){
        $reviews=[0=>[]];
        $ids=wp_list_pluck(tkl_live_items(),'ID');
        foreach(tkl_posts('review',['order'=>'DESC']) as $r){
            if(in_array($r->post_parent,$ids,true))$reviews[0][]=$reviews[$r->post_parent][]=$r;
        }
    }
    return $reviews[$id]??[];
}
function tkl_rating($id){
    $reviews=tkl_reviews($id);
    $count=count($reviews);
    $sum=array_sum(array_map(fn($r)=>(int)tkl_meta($r,'stars'),$reviews));
    // Illustrative aggregates exist only on fictional sample listings and never reach structured data.
    if(tkl_sample($id)){
        $extra=(int)tkl_meta($id,'sample_count');
        $count+=$extra;
        $sum+=$extra*(float)tkl_meta($id,'sample_rating');
    }
    return [$count?number_format($sum/$count,1):'New',$count];
}
function tkl_supplier_rating($uid){
    $count=0;$sum=0;
    foreach(tkl_supplier_items($uid,'publish') as $p){
        [$score,$n]=tkl_rating($p->ID);
        if($n){$count+=$n;$sum+=$n*(float)$score;}
    }
    return [$count?number_format($sum/$count,1):'New',$count];
}
function tkl_favorite($id){
    [$s,$n]=tkl_rating($id);
    return $n>=20 && (float)$s>=4.8;
}
function tkl_jobs($uid){
    // Completed orders and bookings, plus the illustrative count on sample suppliers.
    $done=count(tkl_posts('thread',['post_status'=>'private','fields'=>'ids','meta_query'=>[['key'=>'_tkl_supplier','value'=>$uid],['key'=>'_tkl_state','value'=>'Completed']]]));
    return $done+(int)tkl_umeta($uid,'sample_jobs');
}
function tkl_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function tkl_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input ? $d : null;
}
function tkl_date_label($date){
    $d=tkl_date($date);
    return $d?$d->format('D, M j'):'';
}
function tkl_hour_label($h){
    $h=(int)$h;
    if($h===0 || $h===24)return 'midnight';
    if($h===12)return 'noon';
    return ($h%12).($h<12?' am':' pm');
}
// Ship-by date: the lead time counts working days from tomorrow.
function tkl_ship_by($p){
    $d=tkl_now()->setTime(0,0);
    $left=max(1,(int)tkl_meta($p,'lead'));
    while($left>0){
        $d=$d->modify('+1 day');
        if((int)$d->format('N')<6)$left--;
    }
    return $d->format('Y-m-d');
}

/* Stock, samples and time slots.
 * Units in stock live in post meta and are taken with one conditional UPDATE, so two buyers can never take the last case.
 * A sample request is one option row per listing and buyer, and a service hour is one option row per supplier and hour:
 * add_option fails when the row already exists, so a double booking can't slip through.
 */
function tkl_left($p){ return max(0,(int)get_post_meta(is_object($p)?$p->ID:$p,'_tkl_left',true)); }
function tkl_take_stock($id,$n){
    global $wpdb;
    $done=$wpdb->query($wpdb->prepare("UPDATE {$wpdb->postmeta} SET meta_value=CAST(meta_value AS SIGNED)-%d WHERE post_id=%d AND meta_key='_tkl_left' AND CAST(meta_value AS SIGNED)>=%d",$n,$id,$n));
    wp_cache_delete($id,'post_meta');
    return $done===1;
}
function tkl_give_stock($id,$n){
    global $wpdb;
    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->postmeta} SET meta_value=CAST(meta_value AS SIGNED)+%d WHERE post_id=%d AND meta_key='_tkl_left'",$n,$id));
    wp_cache_delete($id,'post_meta');
}
function tkl_sample_key($id,$uid){ return 'tkl_sample_'.$id.'_'.$uid; }
function tkl_sampled($id,$uid){ return $uid && get_option(tkl_sample_key($id,$uid))!==false; }
function tkl_slot_key($uid,$date,$hour){ return 'tkl_slot_'.$uid.'_'.$date.'_'.(int)$hour; }
function tkl_slot_free($uid,$date,$hour){ return get_option(tkl_slot_key($uid,$date,$hour))===false; }
function tkl_claim($key,$thread_id){
    wp_cache_delete('notoptions','options');
    wp_cache_delete($key,'options');
    return add_option($key,(string)$thread_id,'',false);
}
function tkl_unclaim($key,$thread_id){
    global $wpdb;
    $wpdb->delete($wpdb->options,['option_name'=>$key,'option_value'=>(string)$thread_id]);
    wp_cache_delete($key,'options');
    wp_cache_delete('alloptions','options');
}
function tkl_booking_keys($thread){
    $uid=(int)tkl_meta($thread,'supplier');
    $start=(int)tkl_meta($thread,'hour');
    return array_map(fn($h)=>tkl_slot_key($uid,tkl_meta($thread,'date'),$h),range($start,$start+max(1,(int)tkl_meta($thread,'hours'))-1));
}
function tkl_hold($thread){
    $p=get_post($thread->post_parent);
    if(!$p)return false;
    $kind=tkl_meta($thread,'kind');
    if($kind==='booking'){
        $taken=[];
        foreach(tkl_booking_keys($thread) as $key){
            if(!tkl_claim($key,$thread->ID)){
                foreach($taken as $k)tkl_unclaim($k,$thread->ID);
                return false;
            }
            $taken[]=$key;
        }
        $ok=true;
    }elseif($kind==='sample'){
        $ok=tkl_claim(tkl_sample_key($p->ID,(int)$thread->post_author),$thread->ID);
    }else $ok=tkl_take_stock($p->ID,(int)tkl_meta($thread,'qty'));
    if($ok)tkl_set($thread,'held',1);
    return $ok;
}
function tkl_release($thread){
    if(!$thread || $thread->post_type!=='tkl_thread' || !tkl_meta($thread,'held'))return;
    // Deleting the held flag first means a double submit can't release twice.
    if(!delete_post_meta($thread->ID,'_tkl_held'))return;
    $kind=tkl_meta($thread,'kind');
    if($kind==='booking')foreach(tkl_booking_keys($thread) as $key)tkl_unclaim($key,$thread->ID);
    elseif($kind==='sample')tkl_unclaim(tkl_sample_key($thread->post_parent,(int)$thread->post_author),$thread->ID);
    else tkl_give_stock($thread->post_parent,(int)tkl_meta($thread,'qty'));
}
// Removes a photo a member uploaded. Sample photos live in the plugin and are never touched.
function tkl_delete_upload($url){
    $dir=wp_get_upload_dir();
    if(!$url || !str_starts_with($url,$dir['baseurl'].'/'))return;
    $path=realpath($dir['basedir'].substr($url,strlen($dir['baseurl'])));
    if($path && str_starts_with($path,realpath($dir['basedir'])) && is_file($path))wp_delete_file($path);
}
add_action('delete_user',fn($uid)=>tkl_delete_upload(tkl_umeta($uid,'photo')));
add_action('before_delete_post',function($id){
    $p=get_post($id);
    if(!$p)return;
    if($p->post_type==='tkl_thread' && in_array(tkl_meta($p,'state'),['Requested','Confirmed'],true))tkl_release($p);
    // A deleted listing takes its conversations, reviews, reports and uploaded photo with it.
    if($p->post_type==='tkl_item'){
        foreach(get_posts(['post_parent'=>$p->ID,'post_type'=>['tkl_thread','tkl_review','tkl_report'],'post_status'=>'any','numberposts'=>-1,'fields'=>'ids']) as $child)wp_delete_post($child,true);
        if(!tkl_sample($p))tkl_delete_upload(tkl_meta($p,'photo'));
    }
});
add_action('wp_trash_post',function($id){
    $p=get_post($id);
    if($p && $p->post_type==='tkl_thread' && in_array(tkl_meta($p,'state'),['Requested','Confirmed'],true)){
        tkl_set($id,'state','Cancelled');
        tkl_release($p);
    }
});

// A service runs on the listed weekdays at the listed start hours, booked at least a day ahead.
function tkl_slot_ok($p,$date,$hour){
    $d=tkl_date($date);
    $hour=(int)$hour;
    if(!$d || !in_array($d->format('D'),(array)tkl_meta($p,'days'),true) || !in_array($hour,array_map('intval',(array)tkl_meta($p,'starts')),true))return false;
    $begin=$d->setTime($hour,0);
    $now=tkl_now();
    return $begin>$now->modify('+24 hours') && $begin<=$now->modify('+'.TKL_BOOK_DAYS.' days');
}
function tkl_slot_open($p,$date,$hour){
    if(!tkl_slot_ok($p,$date,$hour))return false;
    $uid=(int)$p->post_author;
    for($h=(int)$hour;$h<(int)$hour+max(1,(int)tkl_meta($p,'length'));$h++)if(!tkl_slot_free($uid,$date,$h))return false;
    return true;
}
// Upcoming dates with each start hour marked open or taken.
function tkl_slots($p,$limit=8){
    $out=[];
    $hours=array_map('intval',(array)tkl_meta($p,'starts'));
    sort($hours);
    $d=tkl_now()->setTime(0,0);
    for($i=1;$i<=TKL_BOOK_DAYS && count($out)<$limit;$i++){
        $day=$d->modify('+'.$i.' days')->format('Y-m-d');
        $row=[];
        foreach($hours as $h)if(tkl_slot_ok($p,$day,$h))$row[$h]=tkl_slot_open($p,$day,$h);
        if(in_array(true,$row,true))$out[$day]=$row;
    }
    return $out;
}
function tkl_next_slot($p){
    foreach(tkl_slots($p,1) as $day=>$row)foreach($row as $h=>$open)if($open)return [$day,$h];
    return null;
}

function tkl_transitions($state,$is_supplier,$kind){
    $noun=['booking'=>'booking','sample'=>'sample','order'=>'order'][$kind]??'order';
    if($is_supplier){
        if($state==='Requested')return ['Confirmed'=>'Confirm '.$noun,'Declined'=>'Decline'];
        if($state==='Confirmed')return $kind==='booking'?['Completed'=>'Mark session done','Cancelled'=>'Cancel booking']:['Shipped'=>'Mark shipped','Cancelled'=>'Cancel '.$noun];
        if($state==='Shipped')return ['Completed'=>'Mark delivered'];
    }else{
        if($state==='Requested' || ($state==='Confirmed' && $kind==='booking'))return ['Cancelled'=>'Cancel '.$noun];
        if($state==='Shipped')return ['Completed'=>'Mark received'];
    }
    return [];
}
function tkl_access($thread,$uid){
    return $uid && $thread && $thread->post_type==='tkl_thread' && $thread->post_status==='private' &&
        in_array($uid,[(int)$thread->post_author,(int)tkl_meta($thread,'supplier')],true);
}
// Unread messages are counted per thread against the last count each participant opened.
function tkl_thread_ids($uid){
    $common=['post_status'=>'private','fields'=>'ids'];
    $ids=array_unique(array_merge(tkl_posts('thread',$common+['author'=>$uid]),tkl_posts('thread',$common+['meta_key'=>'_tkl_supplier','meta_value'=>$uid])));
    rsort($ids);
    return $ids;
}
function tkl_unread($thread_id,$uid){
    $messages=get_post_meta($thread_id,'_tkl_message');
    $seen=(int)get_post_meta($thread_id,'_tkl_seen_'.$uid,true);
    $mine=0;
    foreach(array_slice($messages,$seen) as $m)if((int)$m['uid']!==$uid)$mine++;
    return $mine;
}
function tkl_unread_total($uid){
    static $total=[];
    return $total[$uid]??=array_sum(array_map(fn($id)=>tkl_unread($id,$uid),tkl_thread_ids($uid)));
}
function tkl_notify($uid,$subject,$text,$url){
    $user=get_userdata($uid);
    if(!$user || str_ends_with($user->user_email,'.invalid'))return;
    wp_mail($user->user_email,'[Tuckleaf] '.$subject,$text."\n\n".$url);
}
function tkl_unchecked_suppliers(){
    return array_values(array_filter(get_users(['role'=>'tkl_supplier']),fn($u)=>tkl_certs($u->ID) && !tkl_verified($u->ID)
        && tkl_supplier_items($u->ID,['publish','pending'])));
}
function tkl_moderation_counts(){
    $count=fn($type)=>count(tkl_posts($type,['post_status'=>'pending','fields'=>'ids']));
    return ['item'=>$count('item'),'review'=>$count('review'),'report'=>$count('report'),'supplier'=>count(tkl_unchecked_suppliers())];
}
// The environmental claims a listing makes, each with the certificate behind it.
function tkl_claims($p){
    $uid=(int)$p->post_author;
    $out=[];
    $end=tkl_meta($p,'end');
    if(isset(TKL_END[$end]))$out[]=[TKL_END[$end][0],TKL_END[$end][1],TKL_END[$end][2]];
    if(tkl_meta($p,'fsc'))$out[]=['FSC certified paper','leaf',TKL_FSC];
    if((int)tkl_meta($p,'recycled')>0)$out[]=[(int)tkl_meta($p,'recycled').'% recycled content','recycle',''];
    return array_map(fn($c)=>['label'=>$c[0],'icon'=>$c[1],'cert'=>$c[2],'checked'=>$c[2]===''||tkl_verified($uid)],$out);
}

// Sample listings stay out of the sitemap, and so do member accounts.
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='tkl_item')$args['meta_query']=[['key'=>'_tkl_sample','compare'=>'NOT EXISTS']];
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['saved','login','join','account']));
    return $args;
},10,2);
add_filter('wp_sitemaps_post_types',function($types){
    unset($types['post']);
    return $types;
});

add_action('add_meta_boxes',function(){
    foreach(['item','review','thread','report'] as $type){
        add_meta_box('tkl_details','Tuckleaf details',function($post){
            $keys=match($post->post_type){
                'tkl_item'=>['kind','cat','material','end','fsc','recycled','size','unit','tiers','case_pack','left','lead','fulfil','ship_fee','print','print_fee','sample_price','co2','specs','rate','length','mode','days','starts','includes','meet','photo','reject_reason'],
                'tkl_review'=>['stars','order'],
                'tkl_report'=>['reason','reporter'],
                default=>['state','kind','supplier','qty','unit_price','print_fee','fulfil','fee','date','hour','hours','total','target','tracking','held']
            };
            if($post->post_parent)echo '<p><strong>Listing</strong> <a href="'.esc_url(get_permalink($post->post_parent)).'">'.esc_html(get_the_title($post->post_parent)).'</a></p>';
            foreach($keys as $key){
                $v=$key==='left'?tkl_left($post):tkl_meta($post,$key);
                if($v==='' || $v===[])continue;
                echo '<p><strong>'.esc_html(ucfirst(str_replace('_',' ',$key))).'</strong> ';
                if(in_array($key,['supplier','reporter'],true))$v=tkl_company((int)$v);
                if(in_array($key,['rate','ship_fee','print_fee','unit_price','fee','total','target','sample_price'],true))$v=tkl_money($v,true);
                if($key==='cat')$v=(TKL_CATEGORIES+TKL_SERVICES)[$v][0]??$v;
                if($key==='end')$v=TKL_END[$v][0]??$v;
                if($key==='tiers')$v=implode(', ',array_map(fn($t)=>tkl_num($t[0]).'+ at '.tkl_money($t[1],true),tkl_tiers($post)));
                if(is_array($v))$v=implode(', ',$v);
                if($key==='photo')echo '<a target="_blank" rel="noopener noreferrer" href="'.esc_url(tkl_media($post)).'">Open photo</a>';
                else echo esc_html($v);
                echo '</p>';
            }
            if(tkl_sample($post))echo '<p>Fictional sample content.</p>';
            if(in_array($post->post_type,['tkl_item','tkl_review'],true))echo '<p>Use <a href="'.esc_url(admin_url('admin.php?page=tuckleaf')).'">Tuckleaf → Moderation</a> to approve, or to reject with a reason.</p>';
            foreach(get_post_meta($post->ID,'_tkl_message') as $m)echo '<p>'.esc_html($m['name'].', '.$m['date'].': '.$m['text']).'</p>';
        },'tkl_'.$type,'normal','high');
    }
});

require __DIR__.'/actions.php';
if(is_admin() || (defined('WP_CLI') && WP_CLI) || defined('TKL_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/demo.php';
}
