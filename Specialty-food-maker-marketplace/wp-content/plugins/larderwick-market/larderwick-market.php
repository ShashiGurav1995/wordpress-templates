<?php
/*
Plugin Name: Larderwick Market
Description: Hudson Valley specialty food maker marketplace: maker profiles, small-batch listings, pickup orders, tasting bookings, wholesale cases for verified shops, private messages, moderated reviews and reports.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: larderwick
*/
defined('ABSPATH') || exit;

// Category key => [label, icon, licence the maker must hold or '' for any licence].
const LWK_CATEGORIES=[
    'cheese'=>['Cheese & dairy','milk','Licensed dairy plant'],
    'cured'=>['Charcuterie','beef','USDA-inspected facility'],
    'preserves'=>['Jams & preserves','sprout',''],
    'heat'=>['Hot sauce & ferments','flame','Article 20-C licensed kitchen'],
    'sweet'=>['Honey & maple','sparkles',''],
    'bakery'=>['Bread & bakes','wheat',''],
    'chocolate'=>['Chocolate & sweets','candy',''],
    'pantry'=>['Pickles & pantry','package','Article 20-C licensed kitchen'],
];
const LWK_LICENCES=[
    'Home processor (NY cottage food)'=>'Registered home processor. Jams, baked goods and candy only.',
    'Article 20-C licensed kitchen'=>'NY Agriculture & Markets food processing licence.',
    'Licensed dairy plant'=>'NY dairy licence for cheese, butter and yogurt.',
    'USDA-inspected facility'=>'Federal inspection for cured and cooked meats.',
];
// Towns with approximate centers, used for distance-free filtering and the maker map strip.
const LWK_TOWNS=['Beacon','Catskill','Cold Spring','Hudson','Kingston','Millbrook','New Paltz','Poughkeepsie','Red Hook','Rhinebeck','Saugerties','Woodstock'];
const LWK_REGION='Hudson Valley, NY';
const LWK_DIETARY=['Vegan','Gluten-free','Dairy-free','Nut-free','Organic ingredients'];
const LWK_FULFIL=[
    'pickup'=>['Pickup at the kitchen',0],
    'delivery'=>['Local delivery',6],
    'ship'=>['Ships within New York',12],
];
const LWK_DAYS=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
const LWK_MAX_LISTINGS=12;
const LWK_ORDER_DAYS=21;   // Pickup and delivery dates can be chosen this far ahead.
const LWK_BOOK_DAYS=60;    // Tasting dates can be booked this far ahead.
const LWK_REPLY=['within an hour','within a few hours','within a day'];
const LWK_PAGES=[
    'shop'=>'Shop small-batch food','tastings'=>'Book a tasting or class','makers'=>'Meet the makers',
    'prices'=>'Specialty food price guide','compare'=>'Compare makers and prices','reviews'=>'Buyer reviews',
    'how-it-works'=>'How ordering works','sell'=>'Sell on Larderwick','wholesale'=>'Wholesale for shops',
    'saved'=>'Saved food','login'=>'Log in','join'=>'Sign up','account'=>'My account'
];

function lwk_register(){
    $caps=array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts',
        'delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts'],'lwk_moderate')
        +['create_posts'=>'do_not_allow'];
    $types=[
        'item'=>['Listings','dashicons-carrot'],
        'thread'=>['Orders & messages','dashicons-format-chat'],
        'review'=>['Buyer reviews','dashicons-star-filled'],
        'report'=>['Reports','dashicons-flag']
    ];
    foreach($types as $type=>[$label,$icon]){
        $public=$type==='item';
        register_post_type('lwk_'.$type,[
            'label'=>$label,'public'=>$public,'show_ui'=>true,'show_in_rest'=>false,'show_in_menu'=>'larderwick','delete_with_user'=>true,
            'rewrite'=>$public?['slug'=>'food','with_front'=>false]:false,'has_archive'=>false,
            'supports'=>in_array($type,['thread','report'],true)?['title']:['title','editor'],
            'capabilities'=>$caps,'map_meta_cap'=>false,'menu_icon'=>$icon
        ]);
    }
    // Maker profiles live at /maker/<name>/.
    $GLOBALS['wp_rewrite']->author_base='maker';
}
add_action('init','lwk_register');

register_activation_hook(__FILE__,function(){
    lwk_register();
    add_role('lwk_buyer','Buyer',['read'=>true]);
    add_role('lwk_maker','Maker',['read'=>true]);
    add_role('lwk_moderator','Moderator',['read'=>true,'lwk_moderate'=>true]);
    get_role('administrator')?->add_cap('lwk_moderate');
    foreach(LWK_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,'flush_rewrite_rules');

add_filter('show_admin_bar',fn($show)=>$show && current_user_can('lwk_moderate'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('lwk_moderate') || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(lwk_url('account'));
    exit;
});

function lwk_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null && $v!==[])),$page?get_permalink($page):home_url('/'));
}
function lwk_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function lwk_query_list($key,$allowed){
    $v=$_GET[$key]??[];
    if(is_string($v))$v=[$v];
    if(!is_array($v))return [];
    $v=array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v);
    return array_values(array_filter($allowed,fn($a)=>in_array($a,$v,true)));
}
function lwk_posts($type,$args=[]){
    return get_posts($args+['post_type'=>'lwk_'.$type,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
}
function lwk_meta($post,$key){
    return get_post_meta(is_object($post)?$post->ID:$post,'_lwk_'.$key,true);
}
function lwk_set($post,$key,$value){
    update_post_meta(is_object($post)?$post->ID:$post,'_lwk_'.$key,wp_slash($value));
}
function lwk_umeta($uid,$key){
    return get_user_meta($uid,'lwk_'.$key,true);
}
function lwk_role($role,$uid=0){
    $user=$uid?get_userdata($uid):wp_get_current_user();
    return $user && in_array('lwk_'.$role,(array)$user->roles,true);
}
function lwk_is_maker($uid=0){ return lwk_role('maker',$uid); }
function lwk_is_shop($uid=0){
    $uid=$uid?:get_current_user_id();
    return $uid && lwk_umeta($uid,'shop_status')==='verified';
}
function lwk_maker_items($uid,$status=['publish','pending','draft']){
    return lwk_posts('item',['author'=>$uid,'post_status'=>$status,'order'=>'DESC']);
}
function lwk_live_items(){
    static $items;
    return $items??=lwk_posts('item');
}
function lwk_sample($post){ return (bool)lwk_meta($post,'sample'); }
function lwk_is_tasting($post){ return lwk_meta($post,'kind')==='tasting'; }
function lwk_kitchen($uid){
    return lwk_umeta($uid,'kitchen')?:get_the_author_meta('display_name',$uid);
}

function lwk_media($post){
    $file=lwk_meta($post,'photo');
    if(!$file)return '';
    if(lwk_sample($post))return plugins_url('samples/'.basename($file),__FILE__);
    return $file;
}
function lwk_maker_photo($uid){
    $photo=lwk_umeta($uid,'photo');
    if($photo && lwk_umeta($uid,'sample'))return plugins_url('samples/'.basename($photo),__FILE__);
    return $photo;
}
function lwk_money($n){
    $n=(float)$n;
    return '$'.(floor($n)==$n?number_format($n):number_format($n,2));
}
// Price per ounce drives the comparison pages, so it is only defined for sized products.
function lwk_per_oz($p){
    $oz=(float)lwk_meta($p,'oz');
    return !lwk_is_tasting($p) && $oz>0 ? (float)lwk_meta($p,'price')/$oz : 0.0;
}
function lwk_reviews($id=0){
    static $reviews;
    if(!isset($reviews)){
        $reviews=[0=>[]];
        $ids=wp_list_pluck(lwk_live_items(),'ID');
        foreach(lwk_posts('review',['order'=>'DESC']) as $r){
            if(in_array($r->post_parent,$ids,true))$reviews[0][]=$reviews[$r->post_parent][]=$r;
        }
    }
    return $reviews[$id]??[];
}
function lwk_rating($id){
    $reviews=lwk_reviews($id);
    $count=count($reviews);
    $sum=array_sum(array_map(fn($r)=>(int)lwk_meta($r,'stars'),$reviews));
    // Illustrative aggregates exist only on fictional sample listings and never reach structured data.
    if(lwk_sample($id)){
        $extra=(int)lwk_meta($id,'sample_count');
        $count+=$extra;
        $sum+=$extra*(float)lwk_meta($id,'sample_rating');
    }
    return [$count?number_format($sum/$count,1):'New',$count];
}
function lwk_maker_rating($uid){
    $count=0;$sum=0;
    foreach(lwk_maker_items($uid,'publish') as $p){
        [$score,$n]=lwk_rating($p->ID);
        if($n){$count+=$n;$sum+=$n*(float)$score;}
    }
    return [$count?number_format($sum/$count,1):'New',$count];
}
function lwk_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function lwk_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input ? $d : null;
}
function lwk_hour_label($h){
    $h=(int)$h;
    if($h===0 || $h===24)return 'midnight';
    if($h===12)return 'noon';
    return ($h%12).($h<12?' am':' pm');
}

/* Stock and seats.
 * A product's remaining jars live in post meta and are taken with a single conditional UPDATE,
 * so two buyers can never take the last jar. Tasting seats use one option row per session date.
 */
function lwk_left($p){ return max(0,(int)get_post_meta(is_object($p)?$p->ID:$p,'_lwk_left',true)); }
function lwk_take_stock($id,$n){
    global $wpdb;
    $done=$wpdb->query($wpdb->prepare("UPDATE {$wpdb->postmeta} SET meta_value=CAST(meta_value AS SIGNED)-%d WHERE post_id=%d AND meta_key='_lwk_left' AND CAST(meta_value AS SIGNED)>=%d",$n,$id,$n));
    wp_cache_delete($id,'post_meta');
    return $done===1;
}
function lwk_give_stock($id,$n){
    global $wpdb;
    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->postmeta} SET meta_value=CAST(meta_value AS SIGNED)+%d WHERE post_id=%d AND meta_key='_lwk_left'",$n,$id));
    wp_cache_delete($id,'post_meta');
}
function lwk_seat_key($id,$date){ return 'lwk_seats_'.$id.'_'.$date; }
function lwk_seats_taken($id,$date){ return (int)get_option(lwk_seat_key($id,$date),0); }
function lwk_take_seats($p,$date,$n){
    global $wpdb;
    $key=lwk_seat_key($p->ID,$date);
    add_option($key,0,'',false);
    $done=$wpdb->query($wpdb->prepare("UPDATE {$wpdb->options} SET option_value=CAST(option_value AS UNSIGNED)+%d WHERE option_name=%s AND CAST(option_value AS UNSIGNED)+%d<=%d",$n,$key,$n,(int)lwk_meta($p,'seats')));
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    return $done===1;
}
function lwk_give_seats($id,$date,$n){
    global $wpdb;
    $key=lwk_seat_key($id,$date);
    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->options} SET option_value=GREATEST(0,CAST(option_value AS SIGNED)-%d) WHERE option_name=%s",$n,$key));
    wp_cache_delete($key,'options');
}
// Units held by an order: wholesale orders hold whole cases.
function lwk_units($thread){
    return (int)lwk_meta($thread,'qty')*((int)lwk_meta($thread,'case_qty')?:1);
}
function lwk_hold($thread){
    $p=get_post($thread->post_parent);
    if(!$p)return false;
    $ok=lwk_meta($thread,'kind')==='booking'
        ? lwk_take_seats($p,lwk_meta($thread,'date'),(int)lwk_meta($thread,'qty'))
        : lwk_take_stock($p->ID,lwk_units($thread));
    if($ok){
        lwk_set($thread,'held',1);
        if(lwk_meta($thread,'kind')!=='booking')lwk_set($thread,'batch',lwk_meta($p,'batch'));
    }
    return $ok;
}
function lwk_release($thread){
    if(!$thread || $thread->post_type!=='lwk_thread' || !lwk_meta($thread,'held'))return;
    // Deleting the held flag first means a double submit can't return stock twice.
    if(!delete_post_meta($thread->ID,'_lwk_held'))return;
    if(lwk_meta($thread,'kind')==='booking')lwk_give_seats($thread->post_parent,lwk_meta($thread,'date'),(int)lwk_meta($thread,'qty'));
    // Jars held from an earlier batch don't go back into a new one.
    elseif(lwk_meta($thread,'batch')===lwk_meta($thread->post_parent,'batch'))lwk_give_stock($thread->post_parent,lwk_units($thread));
}
// Removes a photo a member uploaded. Sample photos live in the plugin and are never touched.
function lwk_delete_upload($url){
    $dir=wp_get_upload_dir();
    if(!$url || !str_starts_with($url,$dir['baseurl'].'/'))return;
    $path=realpath($dir['basedir'].substr($url,strlen($dir['baseurl'])));
    if($path && str_starts_with($path,realpath($dir['basedir'])) && is_file($path))wp_delete_file($path);
}
add_action('delete_user',fn($uid)=>lwk_delete_upload(lwk_umeta($uid,'photo')));
add_action('before_delete_post',function($id){
    $p=get_post($id);
    if(!$p)return;
    if($p->post_type==='lwk_thread' && in_array(lwk_meta($p,'state'),['Requested','Confirmed'],true))lwk_release($p);
    // A deleted listing takes its conversations, reviews, reports and uploaded photo with it.
    if($p->post_type==='lwk_item'){
        foreach(get_posts(['post_parent'=>$p->ID,'post_type'=>['lwk_thread','lwk_review','lwk_report'],'post_status'=>'any','numberposts'=>-1,'fields'=>'ids']) as $child)wp_delete_post($child,true);
        if(!lwk_sample($p))lwk_delete_upload(lwk_meta($p,'photo'));
    }
});
add_action('wp_trash_post',function($id){
    $p=get_post($id);
    if($p && $p->post_type==='lwk_thread' && in_array(lwk_meta($p,'state'),['Requested','Confirmed'],true)){
        lwk_set($id,'state','Cancelled');
        lwk_release($p);
    }
});

// A tasting runs on the listed weekdays at its start hour.
function lwk_session_ok($p,$date){
    $d=lwk_date($date);
    if(!$d || !in_array($d->format('D'),(array)lwk_meta($p,'days'),true))return false;
    $begin=$d->setTime((int)lwk_meta($p,'start'),0);
    $now=lwk_now();
    return $begin>$now->modify('+12 hours') && $begin<=$now->modify('+'.LWK_BOOK_DAYS.' days');
}
function lwk_sessions($p,$limit=8){
    $out=[];
    $d=lwk_now()->setTime(0,0);
    for($i=0;$i<=LWK_BOOK_DAYS && count($out)<$limit;$i++){
        $day=$d->modify('+'.$i.' days')->format('Y-m-d');
        if(lwk_session_ok($p,$day))$out[$day]=max(0,(int)lwk_meta($p,'seats')-lwk_seats_taken($p->ID,$day));
    }
    return $out;
}
// Pickup and delivery happen on the maker's pickup days.
function lwk_handover_ok($p,$date){
    $d=lwk_date($date);
    $days=lwk_umeta((int)$p->post_author,'days');
    if(!is_array($days) || !$days)$days=LWK_DAYS;
    if(!$d || !in_array($d->format('D'),$days,true))return false;
    $today=lwk_now()->setTime(0,0);
    return $d>$today && $d<=$today->modify('+'.LWK_ORDER_DAYS.' days');
}
function lwk_handover_dates($p,$limit=10){
    $out=[];
    $d=lwk_now()->setTime(0,0);
    for($i=1;$i<=LWK_ORDER_DAYS && count($out)<$limit;$i++){
        $day=$d->modify('+'.$i.' days')->format('Y-m-d');
        if(lwk_handover_ok($p,$day))$out[]=$day;
    }
    return $out;
}
function lwk_date_label($date){
    $d=lwk_date($date);
    return $d?$d->format('D, M j'):'';
}

function lwk_transitions($state,$is_maker,$kind){
    $done=$kind==='booking'?'Mark attended':'Mark handed over';
    if($is_maker){
        if($state==='Requested')return ['Confirmed'=>'Confirm '.($kind==='booking'?'booking':'order'),'Declined'=>'Decline'];
        if($state==='Confirmed')return ['Completed'=>$done,'Cancelled'=>'Cancel '.($kind==='booking'?'booking':'order')];
    }elseif($state==='Requested' || ($state==='Confirmed' && $kind==='booking'))return ['Cancelled'=>'Cancel '.($kind==='booking'?'booking':'order')];
    return [];
}
function lwk_access($thread,$uid){
    return $uid && $thread && $thread->post_type==='lwk_thread' && $thread->post_status==='private' &&
        in_array($uid,[(int)$thread->post_author,(int)lwk_meta($thread,'maker')],true);
}
// Unread messages are counted per thread against the last count each participant opened.
function lwk_thread_ids($uid){
    $common=['post_status'=>'private','fields'=>'ids'];
    $ids=array_unique(array_merge(lwk_posts('thread',$common+['author'=>$uid]),lwk_posts('thread',$common+['meta_key'=>'_lwk_maker','meta_value'=>$uid])));
    rsort($ids);
    return $ids;
}
function lwk_unread($thread_id,$uid){
    $messages=get_post_meta($thread_id,'_lwk_message');
    $seen=(int)get_post_meta($thread_id,'_lwk_seen_'.$uid,true);
    $mine=0;
    foreach(array_slice($messages,$seen) as $m)if((int)$m['uid']!==$uid)$mine++;
    return $mine;
}
function lwk_unread_total($uid){
    static $total=[];
    return $total[$uid]??=array_sum(array_map(fn($id)=>lwk_unread($id,$uid),lwk_thread_ids($uid)));
}
function lwk_notify($uid,$subject,$text,$url){
    $user=get_userdata($uid);
    if(!$user || str_ends_with($user->user_email,'.invalid'))return;
    wp_mail($user->user_email,'[Larderwick] '.$subject,$text."\n\n".$url);
}
function lwk_pending_shops(){
    return get_users(['meta_key'=>'lwk_shop_status','meta_value'=>'pending','fields'=>'all']);
}
function lwk_unchecked_makers(){
    return array_values(array_filter(get_users(['role'=>'lwk_maker']),fn($u)=>lwk_umeta($u->ID,'licence') && !lwk_umeta($u->ID,'verified')
        && lwk_maker_items($u->ID,['publish','pending'])));
}
function lwk_moderation_counts(){
    $count=fn($type)=>count(lwk_posts($type,['post_status'=>'pending','fields'=>'ids']));
    return ['item'=>$count('item'),'review'=>$count('review'),'report'=>$count('report'),'shop'=>count(lwk_pending_shops()),'maker'=>count(lwk_unchecked_makers())];
}

// Sample listings stay out of the sitemap, and so do member accounts.
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='lwk_item')$args['meta_query']=[['key'=>'_lwk_sample','compare'=>'NOT EXISTS']];
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['saved','login','join','account']));
    return $args;
},10,2);
add_filter('wp_sitemaps_post_types',function($types){
    unset($types['post']);
    return $types;
});

add_action('add_meta_boxes',function(){
    foreach(['item','review','thread','report'] as $type){
        add_meta_box('lwk_details','Larderwick details',function($post){
            $keys=match($post->post_type){
                'lwk_item'=>['kind','cat','unit','oz','price','batch','made','batch_size','left','wholesale','case_qty','fulfil','dietary','ingredients','allergens','keeps','seats','days','start','duration','includes','town','address','photo','reject_reason'],
                'lwk_review'=>['stars','order'],
                'lwk_report'=>['reason','reporter'],
                default=>['state','kind','maker','qty','case_qty','fulfil','date','unit_price','fee','total','held']
            };
            if($post->post_parent)echo '<p><strong>Listing</strong> <a href="'.esc_url(get_permalink($post->post_parent)).'">'.esc_html(get_the_title($post->post_parent)).'</a></p>';
            foreach($keys as $key){
                $v=$key==='left'?lwk_left($post):lwk_meta($post,$key);
                if($v==='' || $v===[])continue;
                echo '<p><strong>'.esc_html(ucfirst(str_replace('_',' ',$key))).'</strong> ';
                if(in_array($key,['maker','reporter'],true))$v=lwk_kitchen((int)$v);
                if(in_array($key,['price','wholesale','unit_price','fee','total'],true))$v=lwk_money($v);
                if($key==='cat')$v=LWK_CATEGORIES[$v][0]??$v;
                if($key==='start')$v=lwk_hour_label($v);
                if($key==='fulfil' && !is_array($v))$v=LWK_FULFIL[$v][0]??$v;
                if(is_array($v))$v=implode(', ',$v);
                if($key==='photo')echo '<a target="_blank" rel="noopener noreferrer" href="'.esc_url(lwk_media($post)).'">Open photo</a>';
                else echo esc_html($v);
                echo '</p>';
            }
            if(lwk_sample($post))echo '<p>Fictional sample content.</p>';
            if(in_array($post->post_type,['lwk_item','lwk_review'],true))echo '<p>Use <a href="'.esc_url(admin_url('admin.php?page=larderwick')).'">Larderwick → Moderation</a> to approve, or to reject with a reason.</p>';
            foreach(get_post_meta($post->ID,'_lwk_message') as $m)echo '<p>'.esc_html($m['name'].', '.$m['date'].': '.$m['text']).'</p>';
        },'lwk_'.$type,'normal','high');
    }
});

require __DIR__.'/actions.php';
if(is_admin() || (defined('WP_CLI') && WP_CLI) || defined('LWK_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/demo.php';
}
